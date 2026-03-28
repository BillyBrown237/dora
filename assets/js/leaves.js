/* leaves.js — Gestion des congés */
(function () {
    'use strict';

    function $(id) { return document.getElementById(id); }

    function esc(v) {
        if (v == null) return '';
        return String(v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function show(el) { el.style.display = ''; }
    function hide(el) { el.style.display = 'none'; }

    /* ── Données initiales ──────────────────────────────────── */
    var data  = window.LEAVES_DATA;
    var list  = data.leaves;  /* tableau des congés */
    var isHR  = data.isHR;
    var myId  = data.myId;

    /* ── Références DOM ─────────────────────────────────────── */
    var tbody      = $('leaves-tbody');
    var leaveModal = $('leave-modal');

    /* ── Labels et badges ───────────────────────────────────── */
    function statusLabel(s) {
        return { Pending: 'En attente', Approved: 'Approuvé', Denied: 'Refusé' }[s] || s;
    }

    function statusBadge(s) {
        var map = { Pending: 'badge-orange', Approved: 'badge-green', Denied: 'badge-red' };
        return 'badge ' + (map[s] || '');
    }

    /* ── Filtrage ───────────────────────────────────────────── */
    function getFiltered() {
        var stat = $('leave-filter-status').value;
        var type = $('leave-filter-type').value;

        return list.filter(function (l) {
            return (!stat || l.statut === stat)
                && (!type || String(l.type_conge_id) === String(type));
        });
    }

    /* ── Rendu du tableau ───────────────────────────────────── */
    function render() {
        var rows = getFiltered();
        /* colspan dépend du rôle (RH voit la colonne Employé) */
        var colspan = isHR ? 8 : 7;

        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="' + colspan + '" class="text-center text-muted py-4">Aucun congé.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(function (l) {
            var employeeCell = isHR
                ? '<td>' + esc(l.employe_nom) + '</td>'
                : '';

            /* Boutons selon le rôle et le statut */
            var actionBtns = '';
            if (isHR && l.statut === 'Pending') {
                actionBtns += '<button class="btn btn-sm btn-green"   data-action="approve" data-id="' + l.id + '">✓</button>';
                actionBtns += '<button class="btn btn-sm btn-danger"  data-action="deny"    data-id="' + l.id + '">✗</button>';
            }
            if (l.statut === 'Pending') {
                actionBtns += '<button class="btn btn-sm btn-secondary" data-action="cancel" data-id="' + l.id + '">Annuler</button>';
            }

            return '<tr>'
                + employeeCell
                + '<td>' + esc(l.type_nom) + '</td>'
                + '<td>' + esc(l.date_debut) + '</td>'
                + '<td>' + esc(l.date_fin) + '</td>'
                + '<td>' + esc(l.duree) + ' j</td>'
                + '<td>' + esc(l.raison || '—') + '</td>'
                + '<td><span class="' + statusBadge(l.statut) + '">' + statusLabel(l.statut) + '</span></td>'
                + '<td class="actions">' + actionBtns + '</td>'
                + '</tr>';
        }).join('');
    }

    /* ── Actions CRUD ───────────────────────────────────────── */
    function openCreate() {
        $('leave-form').reset();
        /* Pour un employé standard, l'employe_id est forcé côté serveur */
        show(leaveModal);
    }

    async function saveLeave(evt) {
        evt.preventDefault();

        var body = {
            type_conge_id: $('leave-type_conge_id').value,
            date_debut:    $('leave-date_debut').value,
            date_fin:      $('leave-date_fin').value,
            raison:        $('leave-raison').value,
        };

        /* Pour les RH, l'employé est sélectionnable */
        if (isHR) {
            body.employe_id = $('leave-employe_id').value;
        }

        var res = await fetch(BASE_URL + '/leaves', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body:    JSON.stringify(body),
        });
        var data = await res.json();

        if (data.success) {
            /* Rechargement pour récupérer les noms (employe_nom, type_nom) */
            location.reload();
        }
    }

    async function approveLeave(id) {
        var res  = await fetch(BASE_URL + '/leaves/' + id + '/approve', {
            method:  'POST',
            headers: { 'Accept': 'application/json' },
        });
        var data = await res.json();
        if (data.success) {
            var l = list.find(function (l) { return l.id === id; });
            if (l) l.statut = 'Approved';
            render();
        }
    }

    async function denyLeave(id) {
        var res  = await fetch(BASE_URL + '/leaves/' + id + '/deny', {
            method:  'POST',
            headers: { 'Accept': 'application/json' },
        });
        var data = await res.json();
        if (data.success) {
            var l = list.find(function (l) { return l.id === id; });
            if (l) l.statut = 'Denied';
            render();
        }
    }

    async function cancelLeave(id) {
        if (!confirm('Annuler cette demande ?')) return;
        await fetch(BASE_URL + '/leaves/' + id + '/delete', {
            method:  'POST',
            headers: { 'Accept': 'application/json' },
        });
        list = list.filter(function (l) { return l.id !== id; });
        render();
    }

    /* ── Initialisation ─────────────────────────────────────── */
    function init() {
        render();

        $('leave-filter-status').addEventListener('change', render);
        $('leave-filter-type').addEventListener('change', render);

        $('btn-add-leave').addEventListener('click', openCreate);

        $('leave-form').addEventListener('submit', saveLeave);
        $('leave-modal-close').addEventListener('click',  function () { hide(leaveModal); });
        $('leave-modal-cancel').addEventListener('click', function () { hide(leaveModal); });
        leaveModal.addEventListener('click', function (e) {
            if (e.target === leaveModal) hide(leaveModal);
        });

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-action]');
            if (!btn) return;
            var id     = parseInt(btn.dataset.id, 10);
            var action = btn.dataset.action;
            if (action === 'approve') approveLeave(id);
            if (action === 'deny')    denyLeave(id);
            if (action === 'cancel')  cancelLeave(id);
        });
    }

    document.addEventListener('DOMContentLoaded', init);
})();

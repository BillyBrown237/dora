/* attendance.js — Gestion des présences */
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
    var list = window.ATTENDANCE_DATA.attendances;

    /* ── État courant ───────────────────────────────────────── */
    var editId = null;

    /* ── Références DOM ─────────────────────────────────────── */
    var tbody    = $('attendance-tbody');
    var attModal = $('att-modal');

    /* ── Calcul de la durée de présence ─────────────────────── */
    function duration(a) {
        if (!a.heure_entree || !a.heure_sortie) return '—';
        var parts1 = a.heure_entree.split(':').map(Number);
        var parts2 = a.heure_sortie.split(':').map(Number);
        var diff   = (parts2[0] * 60 + parts2[1]) - (parts1[0] * 60 + parts1[1]);
        if (diff <= 0) return '—';
        return Math.floor(diff / 60) + 'h' + String(diff % 60).padStart(2, '0');
    }

    /* Classe CSS selon le statut de présence */
    function statusBadge(s) {
        var map = { Present: 'badge-green', Absent: 'badge-red', Holiday: 'badge-blue' };
        return 'badge ' + (map[s] || '');
    }

    /* ── Filtrage ───────────────────────────────────────────── */
    function getFiltered() {
        var s    = $('att-search').value.toLowerCase();
        var from = $('att-filter-from').value;
        var to   = $('att-filter-to').value;
        var stat = $('att-filter-status').value;

        return list.filter(function (a) {
            return a.employe_nom.toLowerCase().includes(s)
                && (!from || a.date >= from)
                && (!to   || a.date <= to)
                && (!stat || a.statut === stat);
        });
    }

    /* ── Rendu du tableau ───────────────────────────────────── */
    function render() {
        var rows = getFiltered();

        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Aucune présence.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(function (a) {
            var entree  = (a.statut !== 'Absent' && a.heure_entree) ? a.heure_entree.slice(0, 5) : '—';
            var sortie  = (a.statut !== 'Absent' && a.heure_sortie) ? a.heure_sortie.slice(0, 5) : '—';

            return '<tr>'
                + '<td>' + esc(a.employe_nom) + '</td>'
                + '<td>' + esc(a.date) + '</td>'
                + '<td>' + entree + '</td>'
                + '<td>' + sortie + '</td>'
                + '<td>' + (a.statut === 'Absent' ? '—' : duration(a)) + '</td>'
                + '<td><span class="' + statusBadge(a.statut) + '">' + esc(a.statut) + '</span></td>'
                + '<td>' + esc(a.notes || '—') + '</td>'
                + '<td class="actions">'
                +   '<button class="btn btn-sm btn-secondary" data-action="edit"   data-id="' + a.id + '">Modifier</button>'
                +   '<button class="btn btn-sm btn-danger"    data-action="delete" data-id="' + a.id + '">✕</button>'
                + '</td>'
                + '</tr>';
        }).join('');
    }

    /* ── Formulaire : lecture / remplissage ─────────────────── */
    function readForm() {
        return {
            employe_id:   $('att-employe_id').value,
            date:         $('att-date').value,
            statut:       $('att-statut').value,
            heure_entree: $('att-heure_entree').value,
            heure_sortie: $('att-heure_sortie').value,
            notes:        $('att-notes').value,
        };
    }

    function fillForm(a) {
        $('att-employe_id').value   = a.employe_id   || '';
        $('att-date').value         = a.date         || '';
        $('att-statut').value       = a.statut       || 'Present';
        $('att-heure_entree').value = a.heure_entree ? a.heure_entree.slice(0, 5) : '';
        $('att-heure_sortie').value = a.heure_sortie ? a.heure_sortie.slice(0, 5) : '';
        $('att-notes').value        = a.notes        || '';
    }

    /* ── Actions CRUD ───────────────────────────────────────── */
    function openCreate() {
        editId = null;
        $('att-form').reset();
        /* Pré-remplir la date d'aujourd'hui */
        $('att-date').value   = new Date().toISOString().slice(0, 10);
        $('att-statut').value = 'Present';
        $('att-modal-title').textContent = 'Enregistrer présence';
        show(attModal);
    }

    function openEdit(id) {
        var a = list.find(function (a) { return a.id === id; });
        if (!a) return;
        editId = id;
        fillForm(a);
        $('att-modal-title').textContent = 'Modifier présence';
        show(attModal);
    }

    async function saveAttendance(evt) {
        evt.preventDefault();

        var url = editId
            ? BASE_URL + '/attendance/' + editId + '/update'
            : BASE_URL + '/attendance';

        var res  = await fetch(url, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body:    JSON.stringify(readForm()),
        });
        var data = await res.json();

        if (data.success) {
            /* Rechargement de la page pour récupérer le nom de l'employé */
            location.reload();
        }
    }

    async function deleteAttendance(id) {
        if (!confirm('Supprimer cette présence ?')) return;
        await fetch(BASE_URL + '/attendance/' + id + '/delete', {
            method:  'POST',
            headers: { 'Accept': 'application/json' },
        });
        list = list.filter(function (a) { return a.id !== id; });
        render();
    }

    /* ── Initialisation ─────────────────────────────────────── */
    function init() {
        render();

        $('att-search').addEventListener('input', render);
        $('att-filter-from').addEventListener('change', render);
        $('att-filter-to').addEventListener('change', render);
        $('att-filter-status').addEventListener('change', render);

        $('btn-add-attendance').addEventListener('click', openCreate);

        $('att-form').addEventListener('submit', saveAttendance);
        $('att-modal-close').addEventListener('click',  function () { hide(attModal); });
        $('att-modal-cancel').addEventListener('click', function () { hide(attModal); });
        attModal.addEventListener('click', function (e) {
            if (e.target === attModal) hide(attModal);
        });

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-action]');
            if (!btn) return;
            var id     = parseInt(btn.dataset.id, 10);
            var action = btn.dataset.action;
            if (action === 'edit')   openEdit(id);
            if (action === 'delete') deleteAttendance(id);
        });
    }

    document.addEventListener('DOMContentLoaded', init);
})();

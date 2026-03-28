/* departments.js — Gestion des départements */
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
    var data   = window.DEPARTMENTS_DATA;
    var depts  = data.depts;   /* tableau des départements */
    var counts = data.counts;  /* { "1": 5, "3": 2, … } — nb d'employés par dept */

    /* ── État courant ───────────────────────────────────────── */
    var editId = null;

    /* ── Références DOM ─────────────────────────────────────── */
    var tbody     = $('depts-tbody');
    var deptModal = $('dept-modal');

    /* ── Rendu du tableau ───────────────────────────────────── */
    function render() {
        if (!depts.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Aucun département.</td></tr>';
            return;
        }

        tbody.innerHTML = depts.map(function (d) {
            var effectif = counts[d.id] || 0;
            var createdAt = d.created_at ? d.created_at.slice(0, 10) : '—';

            return '<tr>'
                + '<td>' + esc(d.nom) + '</td>'
                + '<td>' + esc(d.responsable_nom || '—') + '</td>'
                + '<td>' + effectif + '</td>'
                + '<td>' + esc(d.email || '—') + '</td>'
                + '<td>' + createdAt + '</td>'
                + '<td class="actions">'
                +   '<button class="btn btn-sm btn-secondary" data-action="edit"   data-id="' + d.id + '">Modifier</button>'
                +   '<button class="btn btn-sm btn-danger"    data-action="delete" data-id="' + d.id + '">✕</button>'
                + '</td>'
                + '</tr>';
        }).join('');
    }

    /* ── Formulaire : lecture / remplissage ─────────────────── */
    function readForm() {
        return {
            nom:            $('dept-nom').value,
            responsable_id: $('dept-responsable_id').value,
            email:          $('dept-email').value,
            description:    $('dept-description').value,
        };
    }

    function fillForm(d) {
        $('dept-nom').value            = d.nom             || '';
        $('dept-responsable_id').value = d.responsable_id  || '';
        $('dept-email').value          = d.email           || '';
        $('dept-description').value    = d.description     || '';
    }

    /* ── Actions CRUD ───────────────────────────────────────── */
    function openCreate() {
        editId = null;
        $('dept-form').reset();
        $('dept-modal-title').textContent = 'Ajouter un département';
        show(deptModal);
    }

    function openEdit(id) {
        var d = depts.find(function (d) { return d.id === id; });
        if (!d) return;
        editId = id;
        fillForm(d);
        $('dept-modal-title').textContent = 'Modifier le département';
        show(deptModal);
    }

    async function saveDept(evt) {
        evt.preventDefault();

        var url = editId
            ? BASE_URL + '/departments/' + editId + '/update'
            : BASE_URL + '/departments';

        var res  = await fetch(url, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body:    JSON.stringify(readForm()),
        });
        var data = await res.json();

        if (data.success) {
            if (editId) {
                var i = depts.findIndex(function (d) { return d.id === editId; });
                if (i !== -1) depts[i] = data.department;
            } else {
                depts.push(data.department);
            }
            hide(deptModal);
            render();
        }
    }

    async function deleteDept(id) {
        if (!confirm('Supprimer ce département ?')) return;
        await fetch(BASE_URL + '/departments/' + id + '/delete', {
            method:  'POST',
            headers: { 'Accept': 'application/json' },
        });
        depts = depts.filter(function (d) { return d.id !== id; });
        render();
    }

    /* ── Initialisation ─────────────────────────────────────── */
    function init() {
        render();

        $('btn-add-dept').addEventListener('click', openCreate);

        $('dept-form').addEventListener('submit', saveDept);
        $('dept-modal-close').addEventListener('click',  function () { hide(deptModal); });
        $('dept-modal-cancel').addEventListener('click', function () { hide(deptModal); });
        deptModal.addEventListener('click', function (e) {
            if (e.target === deptModal) hide(deptModal);
        });

        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-action]');
            if (!btn) return;
            var id     = parseInt(btn.dataset.id, 10);
            var action = btn.dataset.action;
            if (action === 'edit')   openEdit(id);
            if (action === 'delete') deleteDept(id);
        });
    }

    document.addEventListener('DOMContentLoaded', init);
})();

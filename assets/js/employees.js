/* employees.js — Gestion des employés */
(function () {
    'use strict';

    /* ── Raccourcis ─────────────────────────────────────────── */
    function $(id) { return document.getElementById(id); }

    /* Échappe les caractères HTML pour éviter les injections XSS */
    function esc(v) {
        if (v == null) return '';
        return String(v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function roleLabel(r) {
        return { admin: 'Admin', hr: 'RH', employee: 'Employé' }[r] || '';
    }

    /* Afficher / masquer un élément */
    function show(el) { el.style.display = ''; }
    function hide(el) { el.style.display = 'none'; }

    /* ── Données initiales (injectées par PHP) ──────────────── */
    var data    = window.EMPLOYEES_DATA;
    var list    = data.employees;   /* tableau des employés */
    var isAdmin = data.isAdmin;

    /* ── État courant ───────────────────────────────────────── */
    var editId         = null;   /* null = création, int = modification */
    var pinTargetId    = null;
    var accessTargetId = null;

    /* ── Références DOM ─────────────────────────────────────── */
    var tbody       = $('employees-tbody');
    var formModal   = $('form-modal');
    var pinModal    = $('pin-modal');
    var accessModal = $('access-modal'); /* null si l'utilisateur n'est pas admin */

    /* ── Filtrage ───────────────────────────────────────────── */
    function getFiltered() {
        var s    = $('emp-search').value.toLowerCase();
        var dept = $('emp-filter-dept').value;
        var stat = $('emp-filter-status').value;

        return list.filter(function (e) {
            var name = (e.nom + ' ' + (e.prenom || '')).toLowerCase();
            return name.includes(s)
                && (!dept || e.departement_nom === dept)
                && (!stat || e.statut === stat);
        });
    }

    /* ── Rendu du tableau ───────────────────────────────────── */
    function render() {
        var rows = getFiltered();

        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">Aucun employé trouvé.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map(function (e) {
            var statusBadge = e.statut === 'Active'
                ? '<span class="badge badge-green">Actif</span>'
                : '<span class="badge badge-red">Inactif</span>';

            var roleBadge = e.role
                ? '<span class="badge badge-role">' + esc(roleLabel(e.role)) + '</span>'
                : '<span class="text-muted text-sm">—</span>';

            var accessBtn = isAdmin
                ? '<button class="btn btn-sm btn-secondary" data-action="access" data-id="' + e.id + '">Accès</button>'
                : '';

            return '<tr>'
                + '<td>' + esc(e.nom + ' ' + (e.prenom || '')) + '</td>'
                + '<td>' + esc(e.email || '—') + '</td>'
                + '<td>' + esc(e.departement_nom || '—') + '</td>'
                + '<td>' + esc(e.poste_nom || '—') + '</td>'
                + '<td>' + esc(e.type_contrat || '—') + '</td>'
                + '<td>' + statusBadge + '</td>'
                + '<td>' + roleBadge + '</td>'
                + '<td class="actions">'
                +   '<button class="btn btn-sm btn-secondary" data-action="edit"   data-id="' + e.id + '">Modifier</button>'
                +   '<button class="btn btn-sm btn-secondary" data-action="pin"    data-id="' + e.id + '">PIN</button>'
                +   accessBtn
                +   '<button class="btn btn-sm btn-danger"    data-action="delete" data-id="' + e.id + '">✕</button>'
                + '</td>'
                + '</tr>';
        }).join('');
    }

    /* ── Formulaire employé : lecture / remplissage ─────────── */
    function readForm() {
        return {
            nom:              $('emp-nom').value,
            prenom:           $('emp-prenom').value,
            email:            $('emp-email').value,
            telephone:        $('emp-telephone').value,
            departement_id:   $('emp-departement_id').value,
            poste_id:         $('emp-poste_id').value,
            type_contrat:     $('emp-type_contrat').value,
            date_embauche:    $('emp-date_embauche').value,
            date_fin_contrat: $('emp-date_fin_contrat').value,
            salaire:          $('emp-salaire').value,
            statut:           $('emp-statut').value,
            adresse:          $('emp-adresse').value,
        };
    }

    function fillForm(e) {
        $('emp-nom').value              = e.nom             || '';
        $('emp-prenom').value           = e.prenom          || '';
        $('emp-email').value            = e.email           || '';
        $('emp-telephone').value        = e.telephone       || '';
        $('emp-departement_id').value   = e.departement_id  || '';
        $('emp-poste_id').value         = e.poste_id        || '';
        $('emp-type_contrat').value     = e.type_contrat    || '';
        $('emp-date_embauche').value    = e.date_embauche   || '';
        $('emp-date_fin_contrat').value = e.date_fin_contrat || '';
        $('emp-salaire').value          = e.salaire         || '';
        $('emp-statut').value           = e.statut          || 'Active';
        $('emp-adresse').value          = e.adresse         || '';
    }

    /* ── Actions CRUD employé ───────────────────────────────── */
    function openCreate() {
        editId = null;
        $('employee-form').reset();
        $('emp-statut').value = 'Active';
        hide($('emp-error'));
        $('form-modal-title').textContent = 'Ajouter un employé';
        show(formModal);
    }

    function openEdit(id) {
        var e = list.find(function (e) { return e.id === id; });
        if (!e) return;
        editId = id;
        fillForm(e);
        hide($('emp-error'));
        $('form-modal-title').textContent = "Modifier l'employé";
        show(formModal);
    }

    async function saveEmployee(evt) {
        evt.preventDefault();
        var btn = $('emp-save-btn');
        btn.disabled    = true;
        btn.textContent = 'Enregistrement…';

        var url = editId
            ? BASE_URL + '/employees/' + editId + '/update'
            : BASE_URL + '/employees';

        var res  = await fetch(url, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body:    JSON.stringify(readForm()),
        });
        var data = await res.json();

        if (data.success) {
            if (editId) {
                var i = list.findIndex(function (e) { return e.id === editId; });
                if (i !== -1) list[i] = data.employee;
            } else {
                list.push(data.employee);
            }
            hide(formModal);
            render();
        } else {
            var err = $('emp-error');
            err.textContent = data.error || 'Erreur inconnue.';
            show(err);
        }

        btn.disabled    = false;
        btn.textContent = 'Enregistrer';
    }

    async function deleteEmployee(id) {
        if (!confirm('Supprimer cet employé ?')) return;
        await fetch(BASE_URL + '/employees/' + id + '/delete', {
            method:  'POST',
            headers: { 'Accept': 'application/json' },
        });
        list = list.filter(function (e) { return e.id !== id; });
        render();
    }

    /* ── Actions PIN ────────────────────────────────────────── */
    function openPin(id) {
        var e = list.find(function (e) { return e.id === id; });
        if (!e) return;
        pinTargetId = id;
        $('pin-target-name').textContent = e.nom + ' ' + (e.prenom || '');
        $('pin-form').reset();
        show(pinModal);
    }

    async function savePin(evt) {
        evt.preventDefault();
        await fetch(BASE_URL + '/employees/' + pinTargetId + '/pin', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ pin: $('pin-value').value }),
        });
        hide(pinModal);
    }

    /* ── Actions Accès (admin seulement) ────────────────────── */
    function openAccess(id) {
        if (!accessModal) return;
        var e = list.find(function (e) { return e.id === id; });
        if (!e) return;
        accessTargetId = id;
        $('access-target-name').textContent = e.nom + ' ' + (e.prenom || '');
        $('access-role').value     = e.role || '';
        $('access-password').value = '';
        show(accessModal);
    }

    async function saveAccess(evt) {
        evt.preventDefault();
        var res  = await fetch(BASE_URL + '/employees/' + accessTargetId + '/access', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({
                role:     $('access-role').value,
                password: $('access-password').value,
            }),
        });
        var data = await res.json();
        if (data.success) {
            var e = list.find(function (e) { return e.id === accessTargetId; });
            if (e) e.role = data.role;
            render();
        }
        hide(accessModal);
    }

    /* ── Initialisation ─────────────────────────────────────── */
    function init() {
        render();

        /* Filtres */
        $('emp-search').addEventListener('input', render);
        $('emp-filter-dept').addEventListener('change', render);
        $('emp-filter-status').addEventListener('change', render);

        /* Bouton ajouter */
        $('btn-add-employee').addEventListener('click', openCreate);

        /* Modal ajouter/modifier */
        $('employee-form').addEventListener('submit', saveEmployee);
        $('form-modal-close').addEventListener('click',  function () { hide(formModal); });
        $('form-modal-cancel').addEventListener('click', function () { hide(formModal); });
        formModal.addEventListener('click', function (e) {
            if (e.target === formModal) hide(formModal);
        });

        /* Modal PIN */
        $('pin-form').addEventListener('submit', savePin);
        $('pin-modal-close').addEventListener('click',  function () { hide(pinModal); });
        $('pin-modal-cancel').addEventListener('click', function () { hide(pinModal); });
        pinModal.addEventListener('click', function (e) {
            if (e.target === pinModal) hide(pinModal);
        });

        /* Modal accès (admin uniquement) */
        if (accessModal) {
            $('access-form').addEventListener('submit', saveAccess);
            $('access-modal-close').addEventListener('click',  function () { hide(accessModal); });
            $('access-modal-cancel').addEventListener('click', function () { hide(accessModal); });
            accessModal.addEventListener('click', function (e) {
                if (e.target === accessModal) hide(accessModal);
            });
        }

        /* Délégation d'événements sur les boutons du tableau */
        tbody.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-action]');
            if (!btn) return;
            var id     = parseInt(btn.dataset.id, 10);
            var action = btn.dataset.action;
            if (action === 'edit')   openEdit(id);
            if (action === 'pin')    openPin(id);
            if (action === 'access') openAccess(id);
            if (action === 'delete') deleteEmployee(id);
        });
    }

    document.addEventListener('DOMContentLoaded', init);
})();

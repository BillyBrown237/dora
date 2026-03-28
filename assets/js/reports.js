/* reports.js — Rapports de présence */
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

    /* ── Données ────────────────────────────────────────────── */
    var rows    = [];   /* rempli après un appel à load() */
    var loaded  = false;

    /* ── Calculs de statistiques ────────────────────────────── */
    function sum(key) {
        return rows.reduce(function (total, r) {
            return total + parseInt(r[key] || 0, 10);
        }, 0);
    }

    function globalRate() {
        var p = sum('presences'), a = sum('absences');
        return (p + a) > 0 ? ((p / (p + a)) * 100).toFixed(1) : 0;
    }

    function rowRate(r) {
        var p = parseInt(r.presences || 0, 10);
        var a = parseInt(r.absences  || 0, 10);
        return (p + a) > 0 ? ((p / (p + a)) * 100).toFixed(1) : 0;
    }

    /* ── Rendu ──────────────────────────────────────────────── */
    function render() {
        var statsEl     = $('rpt-stats');
        var tableWrap   = $('rpt-table-wrap');
        var emptyMsg    = $('rpt-empty');
        var tbody       = $('rpt-tbody');

        if (!loaded) return;

        if (!rows.length) {
            hide(statsEl);
            hide(tableWrap);
            show(emptyMsg);
            return;
        }

        hide(emptyMsg);
        show(statsEl);
        show(tableWrap);

        /* Mise à jour des statistiques globales */
        $('rpt-stat-employes').textContent  = rows.length;
        $('rpt-stat-presences').textContent = sum('presences');
        $('rpt-stat-absences').textContent  = sum('absences');
        $('rpt-stat-rate').textContent      = globalRate() + '%';

        /* Tableau détaillé */
        tbody.innerHTML = rows.map(function (r) {
            return '<tr>'
                + '<td>' + esc(r.nom_complet) + '</td>'
                + '<td>' + esc(r.departement || '—') + '</td>'
                + '<td>' + r.presences + '</td>'
                + '<td>' + r.absences + '</td>'
                + '<td>' + r.heures + 'h</td>'
                + '<td>' + rowRate(r) + '%</td>'
                + '</tr>';
        }).join('');
    }

    /* ── Chargement des données via API ─────────────────────── */
    async function load() {
        var params = new URLSearchParams({
            departement: $('rpt-departement').value,
            date_debut:  $('rpt-date_debut').value,
            date_fin:    $('rpt-date_fin').value,
        });

        var res = await fetch(BASE_URL + '/reports/data?' + params, {
            headers: { 'Accept': 'application/json' },
        });
        rows   = await res.json();
        loaded = true;
        render();
    }

    /* ── Initialisation ─────────────────────────────────────── */
    function init() {
        /* Pré-remplir les dates sur le mois en cours */
        var now  = new Date();
        var y    = now.getFullYear();
        var m    = String(now.getMonth() + 1).padStart(2, '0');
        var last = new Date(y, now.getMonth() + 1, 0).getDate();

        $('rpt-date_debut').value = y + '-' + m + '-01';
        $('rpt-date_fin').value   = y + '-' + m + '-' + last;

        $('btn-generate').addEventListener('click', load);
        $('btn-print').addEventListener('click', function () { window.print(); });
    }

    document.addEventListener('DOMContentLoaded', init);
})();

<?php $pageTitle = 'Rapports — Dora RH'; ?>

<div class="page-header">
    <h1>Rapports de présence</h1>
    <button id="btn-print" class="btn btn-secondary">🖨 Imprimer</button>
</div>

<div class="filters">
    <select id="rpt-departement" class="input">
        <option value="">Tous les départements</option>
        <?php foreach ($departments as $d): ?>
        <option value="<?= htmlspecialchars($d['nom']) ?>"><?= htmlspecialchars($d['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="date" id="rpt-date_debut" class="input">
    <input type="date" id="rpt-date_fin"   class="input">
    <button id="btn-generate" class="btn btn-primary">Générer</button>
</div>

<div id="rpt-stats" class="stats-grid" style="display:none">
    <div class="stat-card">
        <div class="stat-value" id="rpt-stat-employes">0</div>
        <div class="stat-label">Employés</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-value" id="rpt-stat-presences">0</div>
        <div class="stat-label">Présences</div>
    </div>
    <div class="stat-card stat-red">
        <div class="stat-value" id="rpt-stat-absences">0</div>
        <div class="stat-label">Absences</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" id="rpt-stat-rate">0%</div>
        <div class="stat-label">Taux de présence</div>
    </div>
</div>

<div id="rpt-table-wrap" class="table-wrap" style="display:none">
    <table class="table">
        <thead>
            <tr><th>Employé</th><th>Département</th><th>Présences</th><th>Absences</th><th>Heures</th><th>Taux</th></tr>
        </thead>
        <tbody id="rpt-tbody"></tbody>
    </table>
</div>

<p id="rpt-empty" class="text-center text-muted py-8" style="display:none">Aucune donnée pour cette période.</p>

<script src="<?= BASE_URL ?>/assets/js/reports.js"></script>

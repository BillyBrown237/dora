<?php
$pageTitle = 'Tableau de bord — Dora RH';
use App\Middleware\Auth;
?>
<div class="page-header">
    <h1>Tableau de bord</h1>
    <span class="page-date"><?= date('l d F Y') ?></span>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-value"><?= $stats['total_employes'] ?></div>
        <div class="stat-label">Total employés</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-value"><?= $stats['employes_actifs'] ?></div>
        <div class="stat-label">Employés actifs</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['total_departements'] ?></div>
        <div class="stat-label">Départements</div>
    </div>
    <div class="stat-card stat-orange">
        <div class="stat-value"><?= $stats['conges_attente'] ?></div>
        <div class="stat-label">Congés en attente</div>
    </div>
    <div class="stat-card stat-red">
        <div class="stat-value"><?= $stats['absents_aujourdhui'] ?></div>
        <div class="stat-label">Absents aujourd'hui</div>
    </div>
</div>

<?php if (Auth::isHR() && !empty($pendingLeaves)): ?>
<div class="card mt-6">
    <div class="card-header">
        <h2>Demandes de congés en attente</h2>
        <a href="<?= BASE_URL ?>/leaves" class="btn btn-sm btn-primary">Tout voir</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Employé</th><th>Type</th><th>Du</th><th>Au</th><th>Durée</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pendingLeaves as $l): ?>
            <tr>
                <td><?= htmlspecialchars($l['employe_nom']) ?></td>
                <td><span class="badge badge-orange"><?= htmlspecialchars($l['type_nom']) ?></span></td>
                <td><?= $l['date_debut'] ?></td>
                <td><?= $l['date_fin'] ?></td>
                <td><?= $l['duree'] ?> j</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

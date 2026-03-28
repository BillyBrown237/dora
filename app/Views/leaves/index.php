<?php
$pageTitle = 'Congés — Dora RH';
use App\Middleware\Auth;
?>

<div class="page-header">
    <h1>Congés</h1>
    <button id="btn-add-leave" class="btn btn-primary">+ Demande</button>
</div>

<div class="filters">
    <select id="leave-filter-status" class="input">
        <option value="">Tous les statuts</option>
        <option value="Pending">En attente</option>
        <option value="Approved">Approuvé</option>
        <option value="Denied">Refusé</option>
    </select>
    <select id="leave-filter-type" class="input">
        <option value="">Tous les types</option>
        <?php foreach ($types as $t): ?>
        <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['libelle']) ?></option>
        <?php endforeach; ?>
    </select>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <?php if ($isHR): ?><th>Employé</th><?php endif; ?>
                <th>Type</th><th>Du</th><th>Au</th><th>Durée</th>
                <th>Raison</th><th>Statut</th><th>Actions</th>
            </tr>
        </thead>
        <tbody id="leaves-tbody"></tbody>
    </table>
</div>

<!-- Modal : Demande de congé -->
<div id="leave-modal" class="modal-backdrop" style="display:none">
    <div class="modal modal-sm">
        <div class="modal-header">
            <h2>Demande de congé</h2>
            <button id="leave-modal-close" class="modal-close">✕</button>
        </div>
        <form id="leave-form" class="modal-body">
            <?php if ($isHR): ?>
            <div class="form-group">
                <label for="leave-employe_id">Employé *</label>
                <select id="leave-employe_id" class="input" required>
                    <option value="">— Sélectionner —</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nom'] . ' ' . ($e['prenom'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="leave-type_conge_id">Type de congé *</label>
                <select id="leave-type_conge_id" class="input" required>
                    <option value="">— Sélectionner —</option>
                    <?php foreach ($types as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="leave-date_debut">Date de début *</label>
                    <input type="date" id="leave-date_debut" class="input" required>
                </div>
                <div class="form-group">
                    <label for="leave-date_fin">Date de fin *</label>
                    <input type="date" id="leave-date_fin" class="input" required>
                </div>
            </div>
            <div class="form-group">
                <label for="leave-raison">Raison</label>
                <textarea id="leave-raison" class="input" rows="3"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" id="leave-modal-cancel" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-primary">Soumettre</button>
            </div>
        </form>
    </div>
</div>

<?php $J = JSON_HEX_TAG | JSON_HEX_AMP; ?>
<script>
window.LEAVES_DATA = {
    leaves: <?= json_encode($leaves, $J) ?>,
    isHR:   <?= $isHR ? 'true' : 'false' ?>,
    myId:   <?= Auth::id() ?>
};
</script>
<script src="<?= BASE_URL ?>/assets/js/leaves.js"></script>

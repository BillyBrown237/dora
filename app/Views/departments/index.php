<?php $pageTitle = 'Départements — Dora RH'; ?>

<div class="page-header">
    <h1>Départements</h1>
    <button id="btn-add-dept" class="btn btn-primary">+ Ajouter</button>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr><th>Nom</th><th>Responsable</th><th>Effectif</th><th>Email</th><th>Créé le</th><th>Actions</th></tr>
        </thead>
        <tbody id="depts-tbody"></tbody>
    </table>
</div>

<!-- Modal : Ajouter / Modifier -->
<div id="dept-modal" class="modal-backdrop" style="display:none">
    <div class="modal modal-sm">
        <div class="modal-header">
            <h2 id="dept-modal-title">Ajouter un département</h2>
            <button id="dept-modal-close" class="modal-close">✕</button>
        </div>
        <form id="dept-form" class="modal-body">
            <div class="form-group">
                <label for="dept-nom">Nom *</label>
                <input type="text" id="dept-nom" class="input" required>
            </div>
            <div class="form-group">
                <label for="dept-responsable_id">Responsable</label>
                <select id="dept-responsable_id" class="input">
                    <option value="">— Aucun —</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nom'] . ' ' . ($e['prenom'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="dept-email">Email</label>
                <input type="email" id="dept-email" class="input">
            </div>
            <div class="form-group">
                <label for="dept-description">Description</label>
                <textarea id="dept-description" class="input" rows="3"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" id="dept-modal-cancel" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php $J = JSON_HEX_TAG | JSON_HEX_AMP; ?>
<script>
window.DEPARTMENTS_DATA = {
    depts:  <?= json_encode($departments, $J) ?>,
    counts: <?= json_encode($counts,      $J) ?>
};
</script>
<script src="<?= BASE_URL ?>/assets/js/departments.js"></script>

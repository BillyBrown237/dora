<?php $pageTitle = 'Présences — Dora RH'; ?>

<div class="page-header">
    <h1>Gestion des Présences</h1>
    <button id="btn-add-attendance" class="btn btn-primary">+ Enregistrer</button>
</div>

<div class="filters">
    <input type="text"  id="att-search"      placeholder="Rechercher par employé…" class="input">
    <input type="date"  id="att-filter-from" class="input">
    <input type="date"  id="att-filter-to"   class="input">
    <select id="att-filter-status" class="input">
        <option value="">Tous les statuts</option>
        <option value="Present">Présent</option>
        <option value="Absent">Absent</option>
        <option value="Holiday">Férié</option>
    </select>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr><th>Employé</th><th>Date</th><th>Entrée</th><th>Sortie</th><th>Durée</th><th>Statut</th><th>Notes</th><th>Actions</th></tr>
        </thead>
        <tbody id="attendance-tbody"></tbody>
    </table>
</div>

<!-- Modal : Enregistrer / Modifier -->
<div id="att-modal" class="modal-backdrop" style="display:none">
    <div class="modal modal-sm">
        <div class="modal-header">
            <h2 id="att-modal-title">Enregistrer présence</h2>
            <button id="att-modal-close" class="modal-close">✕</button>
        </div>
        <form id="att-form" class="modal-body">
            <div class="form-group">
                <label for="att-employe_id">Employé *</label>
                <select id="att-employe_id" class="input" required>
                    <option value="">— Sélectionner —</option>
                    <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nom'] . ' ' . ($e['prenom'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label for="att-date">Date *</label>
                    <input type="date" id="att-date" class="input" required>
                </div>
                <div class="form-group">
                    <label for="att-statut">Statut</label>
                    <select id="att-statut" class="input">
                        <option value="Present">Présent</option>
                        <option value="Absent">Absent</option>
                        <option value="Holiday">Férié</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="att-heure_entree">Heure entrée</label>
                    <input type="time" id="att-heure_entree" class="input">
                </div>
                <div class="form-group">
                    <label for="att-heure_sortie">Heure sortie</label>
                    <input type="time" id="att-heure_sortie" class="input">
                </div>
            </div>
            <div class="form-group">
                <label for="att-notes">Notes</label>
                <textarea id="att-notes" class="input" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" id="att-modal-cancel" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php $J = JSON_HEX_TAG | JSON_HEX_AMP; ?>
<script>
window.ATTENDANCE_DATA = {
    attendances: <?= json_encode($attendances, $J) ?>
};
</script>
<script src="<?= BASE_URL ?>/assets/js/attendance.js"></script>

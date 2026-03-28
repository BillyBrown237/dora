<?php
$pageTitle = 'Employés — Dora RH';
use App\Middleware\Auth;
?>

<div class="page-header">
    <h1>Employés</h1>
    <button id="btn-add-employee" class="btn btn-primary">+ Ajouter</button>
</div>

<div class="filters">
    <input type="text" id="emp-search" placeholder="Rechercher par nom…" class="input">
    <select id="emp-filter-dept" class="input">
        <option value="">Tous les départements</option>
        <?php foreach ($departments as $d): ?>
        <option value="<?= htmlspecialchars($d['nom']) ?>"><?= htmlspecialchars($d['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <select id="emp-filter-status" class="input">
        <option value="">Tous les statuts</option>
        <option value="Active">Actif</option>
        <option value="Inactive">Inactif</option>
    </select>
</div>

<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th><th>Email</th><th>Département</th>
                <th>Poste</th><th>Contrat</th><th>Statut</th><th>Accès</th><th>Actions</th>
            </tr>
        </thead>
        <tbody id="employees-tbody"></tbody>
    </table>
</div>

<!-- Modal : Ajouter / Modifier -->
<div id="form-modal" class="modal-backdrop" style="display:none">
    <div class="modal">
        <div class="modal-header">
            <h2 id="form-modal-title">Ajouter un employé</h2>
            <button id="form-modal-close" class="modal-close">✕</button>
        </div>
        <form id="employee-form" class="modal-body">
            <div class="form-grid">
                <div class="form-group">
                    <label for="emp-nom">Nom *</label>
                    <input type="text" id="emp-nom" class="input" required>
                </div>
                <div class="form-group">
                    <label for="emp-prenom">Prénom</label>
                    <input type="text" id="emp-prenom" class="input">
                </div>
                <div class="form-group">
                    <label for="emp-email">Email *</label>
                    <input type="email" id="emp-email" class="input" required>
                </div>
                <div class="form-group">
                    <label for="emp-telephone">Téléphone</label>
                    <input type="tel" id="emp-telephone" class="input">
                </div>
                <div class="form-group">
                    <label for="emp-departement_id">Département</label>
                    <select id="emp-departement_id" class="input">
                        <option value="">— Aucun —</option>
                        <?php foreach ($departments as $d): ?>
                        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="emp-poste_id">Poste</label>
                    <select id="emp-poste_id" class="input">
                        <option value="">— Aucun —</option>
                        <?php foreach ($postes as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['libelle']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="emp-type_contrat">Type de contrat</label>
                    <select id="emp-type_contrat" class="input">
                        <option value="">— Aucun —</option>
                        <option>CDI</option><option>CDD</option>
                        <option>Stage</option><option>Alternance</option><option>Freelance</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="emp-date_embauche">Date d'embauche</label>
                    <input type="date" id="emp-date_embauche" class="input">
                </div>
                <div class="form-group">
                    <label for="emp-date_fin_contrat">Fin de contrat</label>
                    <input type="date" id="emp-date_fin_contrat" class="input">
                </div>
                <div class="form-group">
                    <label for="emp-salaire">Salaire (XAF)</label>
                    <input type="number" id="emp-salaire" class="input" step="0.01">
                </div>
                <div class="form-group">
                    <label for="emp-statut">Statut</label>
                    <select id="emp-statut" class="input">
                        <option value="Active">Actif</option>
                        <option value="Inactive">Inactif</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="emp-adresse">Adresse</label>
                <textarea id="emp-adresse" class="input" rows="2"></textarea>
            </div>
            <div id="emp-error" class="alert alert-error mt-2" style="display:none"></div>
            <div class="modal-footer">
                <button type="button" id="form-modal-cancel" class="btn btn-secondary">Annuler</button>
                <button type="submit" id="emp-save-btn" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal : PIN kiosk -->
<div id="pin-modal" class="modal-backdrop" style="display:none">
    <div class="modal modal-sm">
        <div class="modal-header">
            <h2>Code PIN kiosk</h2>
            <button id="pin-modal-close" class="modal-close">✕</button>
        </div>
        <form id="pin-form" class="modal-body">
            <p class="text-muted">Employé : <strong id="pin-target-name"></strong></p>
            <div class="form-group">
                <label for="pin-value">Nouveau PIN (min. 4 chiffres)</label>
                <input type="password" id="pin-value" class="input" minlength="4" required>
            </div>
            <div class="modal-footer">
                <button type="button" id="pin-modal-cancel" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php if (Auth::isAdmin()): ?>
<!-- Modal : Accès application -->
<div id="access-modal" class="modal-backdrop" style="display:none">
    <div class="modal modal-sm">
        <div class="modal-header">
            <h2>Accès application</h2>
            <button id="access-modal-close" class="modal-close">✕</button>
        </div>
        <form id="access-form" class="modal-body">
            <p class="text-muted">Employé : <strong id="access-target-name"></strong></p>
            <div class="form-group">
                <label for="access-role">Rôle</label>
                <select id="access-role" class="input">
                    <option value="">Aucun accès</option>
                    <option value="employee">Employé</option>
                    <option value="hr">RH</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label for="access-password">Mot de passe (vide = inchangé)</label>
                <input type="password" id="access-password" class="input">
            </div>
            <div class="modal-footer">
                <button type="button" id="access-modal-cancel" class="btn btn-secondary">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php $J = JSON_HEX_TAG | JSON_HEX_AMP; ?>
<script>
window.EMPLOYEES_DATA = {
    employees: <?= json_encode($employees, $J) ?>,
    isAdmin:   <?= Auth::isAdmin() ? 'true' : 'false' ?>
};
</script>
<script src="<?= BASE_URL ?>/assets/js/employees.js"></script>

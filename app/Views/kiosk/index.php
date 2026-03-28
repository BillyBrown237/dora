<?php $pageTitle = 'Pointage — Dora RH'; ?>
<div class="auth-wrap">
    <div class="auth-left">
        <div class="auth-brand">◆ Dora RH</div>
        <h2>Pointage</h2>
        <p>Enregistrez votre entrée ou sortie</p>
        <p class="kiosk-hint">1er passage = entrée<br>2e passage = sortie</p>
    </div>
    <div class="auth-right">
        <h3>KIOSK EMPLOYÉ</h3>
        <h1>Pointage</h1>

        <?php if ($result): ?>
            <div class="alert alert-<?= htmlspecialchars($result['type']) ?>">
                <?= htmlspecialchars($result['message']) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/kiosk">
            <label for="employe_id">Votre nom</label>
            <select id="employe_id" name="employe_id" required>
                <option value="">— Sélectionner —</option>
                <?php foreach ($employees as $e): ?>
                    <option value="<?= $e['id'] ?>"
                        <?= isset($_POST['employe_id']) && $_POST['employe_id'] == $e['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['nom'] . ' ' . $e['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <label for="pin">Code PIN</label>
            <input type="password" id="pin" name="pin" maxlength="20" required autocomplete="off">
            <button type="submit" class="btn-submit">Valider</button>
        </form>
        <p class="auth-hint"><a href="<?= BASE_URL ?>/login">→ Connexion RH</a></p>
    </div>
</div>

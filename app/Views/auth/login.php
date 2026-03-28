<?php $pageTitle = 'Connexion — Dora RH'; ?>
<div class="auth-wrap">
    <div class="auth-left">
        <div class="auth-brand">◆ Dora RH</div>
        <h2>Bienvenue</h2>
        <p>Système de gestion des ressources humaines</p>
    </div>
    <div class="auth-right">
        <h3>CONNEXION</h3>
        <h1>Accéder à votre compte</h1>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" action="<?= BASE_URL ?>/login">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autofocus>
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="btn-submit">Se connecter</button>
        </form>
        <p class="auth-hint"><a href="<?= BASE_URL ?>/kiosk">→ Accès pointage employés</a></p>
    </div>
</div>

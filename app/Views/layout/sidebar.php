<?php
use App\Middleware\Auth;

$uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
if (BASE_URL !== '' && str_starts_with($uri, BASE_URL)) {
    $uri = substr($uri, strlen(BASE_URL)) ?: '/';
}
$uri = '/' . ltrim($uri, '/');

function navLink(string $href, string $icon, string $label, string $current): string {
    $active = ($current === $href || ($href !== '/' && str_starts_with($current, $href)));
    $cls    = $active ? ' active' : '';
    return '<a href="' . BASE_URL . $href . '" class="nav-link' . $cls . '">'
         . '<span class="nav-icon">' . $icon . '</span>'
         . '<span class="nav-label">' . $label . '</span>'
         . '</a>';
}

$roleLabel = match (Auth::role()) {
    'admin'    => 'Administrateur',
    'hr'       => 'Ressources Humaines',
    'employee' => 'Employé',
    default    => '',
};
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <span class="brand-icon">◆</span>
        <span class="brand-name">Dora RH</span>
    </div>

    <nav class="sidebar-nav">
        <?= navLink('/dashboard', '▦', 'Tableau de bord', $uri) ?>
        <?php if (Auth::isHR()): ?>
        <?= navLink('/employees',   '👤', 'Employés',       $uri) ?>
        <?= navLink('/departments', '🏢', 'Départements',   $uri) ?>
        <?= navLink('/attendance',  '📋', 'Présences',      $uri) ?>
        <?= navLink('/reports',     '📊', 'Rapports',       $uri) ?>
        <?php endif; ?>
        <?= navLink('/leaves', '🗓', 'Congés', $uri) ?>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="avatar"><?= strtoupper(substr(Auth::name() ?: '?', 0, 1)) ?></div>
            <div class="user-info">
                <span class="user-name"><?= htmlspecialchars(Auth::name()) ?></span>
                <span class="user-role"><?= $roleLabel ?></span>
            </div>
        </div>
        <a href="<?= BASE_URL ?>/logout" class="logout-link">Déconnexion</a>
    </div>
</aside>

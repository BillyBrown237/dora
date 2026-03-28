<?php
/**
 * One-time admin setup. Run once, then delete this file.
 */
define('BASE_PATH', __DIR__);

$c = require BASE_PATH . '/config/database.php';
try {
    $pdo = new PDO(
        "mysql:host={$c['host']};dbname={$c['dbname']};charset=utf8mb4",
        $c['username'], $c['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    die('<p style="color:red">Connexion échouée : ' . htmlspecialchars($e->getMessage()) . '</p>');
}

$count = $pdo->query("SELECT COUNT(*) FROM employes WHERE role='admin'")->fetchColumn();
if ($count > 0) {
    echo "<p style='font-family:sans-serif;color:orange'><strong>Un compte admin existe déjà.</strong></p>";
    echo "<p style='font-family:sans-serif'><a href='index.php'>→ Aller à l'application</a></p>";
    exit;
}

$username = 'admin';
$email    = 'admin@dora.local';
$password = 'Admin1234';
$hash     = password_hash($password, PASSWORD_DEFAULT);

$pdo->prepare("
    INSERT INTO employes (nom, prenom, email, password, role, statut)
    VALUES (?, ?, ?, ?, 'admin', 'Active')
")->execute([$username, '', $email, $hash]);

echo "
<div style='font-family:sans-serif;max-width:480px;margin:60px auto;padding:30px;border:1px solid #ddd;border-radius:10px'>
  <h2 style='color:#155724'>✓ Compte admin créé</h2>
  <table style='margin-top:16px;border-collapse:collapse;width:100%'>
    <tr><td style='padding:6px 0'><strong>Email :</strong></td><td>{$email}</td></tr>
    <tr><td style='padding:6px 0'><strong>Mot de passe :</strong></td><td>{$password}</td></tr>
  </table>
  <p style='margin-top:20px;padding:12px;background:#fff3cd;border-radius:6px;font-size:13px'>
    <strong>Important :</strong> Changez le mot de passe après connexion et <strong>supprimez ce fichier</strong>.
  </p>
  <a href='index.php' style='display:inline-block;margin-top:16px;padding:10px 20px;background:#4f7ef7;color:#fff;text-decoration:none;border-radius:6px'>Se connecter</a>
</div>
";

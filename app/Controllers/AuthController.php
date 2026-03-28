<?php

namespace App\Controllers;

use App\Core\{Database, View};

class AuthController extends BaseController
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['user_id'])) {
            View::redirect('/dashboard');
        }
        View::render('auth/login', ['error' => ''], 'auth');
    }

    public function login(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = Database::get()->prepare("
            SELECT * FROM employes WHERE email = ? AND role IS NOT NULL LIMIT 1
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && $user['password'] && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom']     = $user['nom'];
            $_SESSION['prenom']  = $user['prenom'];
            $_SESSION['role']    = $user['role'];
            View::redirect('/dashboard');
        }

        View::render('auth/login', ['error' => 'Email ou mot de passe incorrect.'], 'auth');
    }

    public function logout(): void
    {
        session_destroy();
        View::redirect('/login');
    }
}

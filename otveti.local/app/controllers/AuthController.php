<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;

final class AuthController
{
    public function showLogin(): void
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function login(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user     = $email !== '' ? User::findByEmail($email) : null;

        if ($user && password_verify($password, $user['password_hash'])) {
            Auth::login($user);
            header('Location: /');
            exit;
        }

        $_SESSION['error'] = 'Неверный e-mail или пароль';
        header('Location: /login');
        exit;
    }

    public function showRegister(): void
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require __DIR__ . '/../../views/auth/register.php';
    }

    public function register(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $_SESSION['error'] = 'Заполните e-mail и пароль';
            header('Location: /register');
            exit;
        }

        if (User::findByEmail($email)) {
            $_SESSION['error'] = 'Пользователь с таким e-mail уже существует';
            header('Location: /register');
            exit;
        }

        $id = User::create($email, $password);
        Auth::login(['id' => $id, 'email' => $email]);
        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /login');
        exit;
    }
}
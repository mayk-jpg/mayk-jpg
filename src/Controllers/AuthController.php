<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\Database;
use App\Helpers\Auth;

class AuthController extends Controller
{
    public function home(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('/login');
        }
        $this->render('auth/home.php');
    }

    public function loginForm(): void
    {
        $this->render('auth/login.php');
    }

    public function registerForm(): void
    {
        $this->render('auth/register.php');
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $this->flash('danger', 'Preencha todos os campos.');
            $this->redirect('/register');
        }

        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $this->flash('warning', 'E-mail já cadastrado.');
            $this->redirect('/register');
        }

        $hash = Auth::hashPassword($password);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $hash]);

        $this->flash('success', 'Cadastro realizado. Faça login.');
        $this->redirect('/login');
    }

    public function login(): void
    {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->flash('danger', 'Informe e-mail e senha.');
            $this->redirect('/login');
        }

        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !Auth::verifyPassword($password, $user['password_hash'])) {
            $this->flash('danger', 'Credenciais inválidas.');
            $this->redirect('/login');
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ];

        $this->redirect('/');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
        $this->redirect('/login');
    }
}
<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login', [
            'title' => 'Entrar'
        ]);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = User::verifyPassword($email, $password);
        if ($user) {
            $_SESSION['user'] = ['id' => $user->id, 'name' => $user->name, 'email' => $user->email];
            $this->redirect('/dashboard');
        }
        $this->view('auth/login', [
            'title' => 'Entrar',
            'error' => 'Credenciais inválidas'
        ]);
    }

    public function registerForm(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/register', [
            'title' => 'Cadastrar Usuário'
        ]);
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        if ($password !== $password2) {
            $this->view('auth/register', [
                'title' => 'Cadastrar Usuário',
                'error' => 'As senhas não conferem'
            ]);
            return;
        }

        if (User::findByEmail($email)) {
            $this->view('auth/register', [
                'title' => 'Cadastrar Usuário',
                'error' => 'E-mail já cadastrado'
            ]);
            return;
        }

        $user = User::create($name, $email, $password);
        $_SESSION['user'] = ['id' => $user->id, 'name' => $user->name, 'email' => $user->email];
        $this->redirect('/dashboard');
    }

    public function logout(): void
    {
        session_destroy();
        $this->redirect('/login');
    }
}


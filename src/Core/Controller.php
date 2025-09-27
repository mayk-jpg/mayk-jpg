<?php

declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected function render(string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $baseLayout = __DIR__ . '/../Views/layouts/main.php';
        $contentView = __DIR__ . '/../Views/' . ltrim($viewPath, '/');
        if (!is_file($contentView)) {
            http_response_code(404);
            echo 'View não encontrada: ' . htmlspecialchars($viewPath);
            return;
        }
        include $baseLayout;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    protected function requireLogin(): void
    {
        if (empty($_SESSION['user'])) {
            $this->flash('warning', 'Faça login para continuar.');
            $this->redirect('/login');
        }
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }
}
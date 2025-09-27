<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected function view(string $template, array $params = []): void
    {
        $view = new View();
        $view->render($template, $params);
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}


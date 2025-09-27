<?php
declare(strict_types=1);

namespace App\Core;

class View
{
    public function render(string $template, array $params = []): void
    {
        $templatePath = BASE_PATH . '/app/Views/' . $template . '.php';
        if (!file_exists($templatePath)) {
            http_response_code(500);
            echo 'View não encontrada: ' . htmlspecialchars($template);
            return;
        }

        extract($params, EXTR_SKIP);
        $content = function () use ($templatePath) {
            include $templatePath;
        };

        include BASE_PATH . '/app/Views/layouts/main.php';
    }
}


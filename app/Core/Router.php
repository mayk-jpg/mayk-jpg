<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $path, string $handler, array $options = []): void
    {
        $this->routes['GET'][$this->normalize($path)] = ['handler' => $handler, 'options' => $options];
    }

    public function post(string $path, string $handler, array $options = []): void
    {
        $this->routes['POST'][$this->normalize($path)] = ['handler' => $handler, 'options' => $options];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        $path = $this->normalize($uri);

        $route = $this->routes[$method][$path] ?? null;
        if (!$route) {
            http_response_code(404);
            echo '404 - Página não encontrada';
            return;
        }

        $handler = $route['handler'];
        [$controllerName, $action] = explode('@', $handler);
        $controllerClass = 'App\\Controllers\\' . $controllerName;

        if (($route['options']['auth'] ?? false) && empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }

        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo 'Controller não encontrado';
            return;
        }

        $controller = new $controllerClass();
        if (!method_exists($controller, $action)) {
            http_response_code(500);
            echo 'Ação não encontrada';
            return;
        }

        $controller->$action();
    }

    private function normalize(string $path): string
    {
        if ($path === '') { return '/'; }
        $path = rtrim($path, '/');
        return $path === '' ? '/' : $path;
    }
}


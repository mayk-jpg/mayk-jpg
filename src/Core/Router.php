<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    public static function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $uri = rtrim($uri, '/') ?: '/';

        $routes = self::routes();
        $handler = $routes[$method][$uri] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo 'Rota não encontrada';
            return;
        }

        [$class, $action] = $handler;
        $controller = new $class();
        $controller->$action();
    }

    private static function routes(): array
    {
        return [
            'GET' => [
                '/' => [\App\Controllers\AuthController::class, 'home'],
                '/login' => [\App\Controllers\AuthController::class, 'loginForm'],
                '/register' => [\App\Controllers\AuthController::class, 'registerForm'],
                '/logout' => [\App\Controllers\AuthController::class, 'logout'],

                '/products' => [\App\Controllers\ProductController::class, 'index'],

                '/stock/entradas' => [\App\Controllers\StockController::class, 'entradasIndex'],
                '/stock/saidas' => [\App\Controllers\StockController::class, 'saidasIndex'],

                '/reports' => [\App\Controllers\ReportController::class, 'index'],
                '/reports/movements/pdf' => [\App\Controllers\ReportController::class, 'movementsPdf'],
            ],
            'POST' => [
                '/login' => [\App\Controllers\AuthController::class, 'login'],
                '/register' => [\App\Controllers\AuthController::class, 'register'],

                '/products/create' => [\App\Controllers\ProductController::class, 'create'],
                '/products/update' => [\App\Controllers\ProductController::class, 'update'],
                '/products/delete' => [\App\Controllers\ProductController::class, 'delete'],

                '/stock/entradas/create' => [\App\Controllers\StockController::class, 'createEntrada'],
                '/stock/saidas/create' => [\App\Controllers\StockController::class, 'createSaida'],

                '/reports/movements' => [\App\Controllers\ReportController::class, 'movements'],
            ],
        ];
    }
}
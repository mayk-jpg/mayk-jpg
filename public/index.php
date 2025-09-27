<?php

declare(strict_types=1);

use App\Config\Config;
use App\Bootstrap\DatabaseBootstrapper;
use App\Core\Router;

require __DIR__ . '/../vendor/autoload.php';

session_start();

Config::init(__DIR__ . '/..');

try {
    DatabaseBootstrapper::ensureDatabaseAndTables();
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h3>Erro de conexão com o banco de dados</h3>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    exit;
}

Router::dispatch();
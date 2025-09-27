<?php
declare(strict_types=1);

use App\Core\Router;

// Definições básicas
ini_set('display_errors', '1');
error_reporting(E_ALL);
date_default_timezone_set('America/Sao_Paulo');
session_start();

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';
require BASE_PATH . '/config/config.php';

// Inicializa banco e tabelas
$db = new App\Core\Database(\App\Config\DB_HOST, \App\Config\DB_PORT, \App\Config\DB_USER, \App\Config\DB_PASS, \App\Config\DB_NAME);
$db->bootstrap();

// Registra rotas
$router = new Router();

// Auth
$router->get('/', 'AuthController@loginForm');
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// Dashboard (protegido)
$router->get('/dashboard', 'DashboardController@index', ['auth' => true]);

// Produtos (protegido)
$router->get('/produtos', 'ProductController@index', ['auth' => true]);
$router->get('/produtos/novo', 'ProductController@create', ['auth' => true]);
$router->post('/produtos', 'ProductController@store', ['auth' => true]);
$router->get('/produtos/editar', 'ProductController@edit', ['auth' => true]);
$router->post('/produtos/atualizar', 'ProductController@update', ['auth' => true]);
$router->post('/produtos/excluir', 'ProductController@destroy', ['auth' => true]);

// Estoque (protegido)
$router->get('/estoque/entrada', 'StockController@inForm', ['auth' => true]);
$router->post('/estoque/entrada', 'StockController@inStore', ['auth' => true]);
$router->get('/estoque/saida', 'StockController@outForm', ['auth' => true]);
$router->post('/estoque/saida', 'StockController@outStore', ['auth' => true]);

// Relatórios (protegidos)
$router->get('/relatorios', 'ReportController@index', ['auth' => true]);
$router->get('/relatorios/movimentos', 'ReportController@movements', ['auth' => true]);
$router->get('/relatorios/inventario', 'ReportController@inventory', ['auth' => true]);
$router->get('/relatorios/cmv', 'ReportController@cogs', ['auth' => true]);

$router->dispatch();


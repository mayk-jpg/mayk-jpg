<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use PDOException;
use App\Config\Config;

class Database
{
    private static ?PDO $pdo = null;

    public static function connect(bool $withDatabase = true): PDO
    {
        $host = Config::env('DB_HOST', '127.0.0.1');
        $port = (int) Config::env('DB_PORT', '3306');
        $dbName = Config::env('DB_NAME', 'estoque_mvc');
        $user = Config::env('DB_USER', 'root');
        $pass = Config::env('DB_PASS', '');

        $dsn = $withDatabase
            ? sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbName)
            : sprintf('mysql:host=%s;port=%d;charset=utf8mb4', $host, $port);

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            return new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            throw $e;
        }
    }
}
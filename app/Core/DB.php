<?php
declare(strict_types=1);

namespace App\Core;

use App\Config;
use PDO;

class DB
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }
        $database = new Database(Config\DB_HOST, Config\DB_PORT, Config\DB_USER, Config\DB_PASS, Config\DB_NAME);
        self::$pdo = $database->getConnection();
        return self::$pdo;
    }
}


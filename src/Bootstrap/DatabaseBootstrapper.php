<?php

declare(strict_types=1);

namespace App\Bootstrap;

use PDO;
use App\Config\Config;
use App\Services\Database;

class DatabaseBootstrapper
{
    public static function ensureDatabaseAndTables(): void
    {
        // Create database if not exists
        $dbName = Config::env('DB_NAME', 'estoque_mvc');
        $pdoNoDb = Database::connect(withDatabase: false);
        $pdoNoDb->exec(sprintf('CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci', $dbName));

        // Create tables
        $pdo = Database::connect(withDatabase: true);
        $pdo->exec('CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(180) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec('CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            sku VARCHAR(100) NOT NULL UNIQUE,
            unit VARCHAR(20) NOT NULL DEFAULT "un",
            price DECIMAL(15,2) NOT NULL DEFAULT 0,
            status TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec('CREATE TABLE IF NOT EXISTS stock_entries (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            product_id INT UNSIGNED NOT NULL,
            quantity DECIMAL(20,4) NOT NULL,
            remaining_quantity DECIMAL(20,4) NOT NULL,
            unit_cost DECIMAL(15,6) NOT NULL,
            arrived_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX(product_id),
            CONSTRAINT fk_entry_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec('CREATE TABLE IF NOT EXISTS stock_exits (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            product_id INT UNSIGNED NOT NULL,
            quantity DECIMAL(20,4) NOT NULL,
            sold_unit_price DECIMAL(15,6) DEFAULT NULL,
            reason VARCHAR(255) DEFAULT NULL,
            issued_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX(product_id),
            CONSTRAINT fk_exit_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $pdo->exec('CREATE TABLE IF NOT EXISTS stock_consumptions (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            exit_id BIGINT UNSIGNED NOT NULL,
            entry_id BIGINT UNSIGNED NOT NULL,
            quantity DECIMAL(20,4) NOT NULL,
            unit_cost DECIMAL(15,6) NOT NULL,
            total_cost DECIMAL(20,6) NOT NULL,
            CONSTRAINT fk_cons_exit FOREIGN KEY (exit_id) REFERENCES stock_exits(id) ON DELETE CASCADE,
            CONSTRAINT fk_cons_entry FOREIGN KEY (entry_id) REFERENCES stock_entries(id) ON DELETE CASCADE,
            INDEX(exit_id),
            INDEX(entry_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    }
}
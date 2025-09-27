<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private string $host;
    private int $port;
    private string $user;
    private string $pass;
    private string $dbName;

    private ?PDO $pdo = null;

    public function __construct(string $host, int $port, string $user, string $pass, string $dbName)
    {
        $this->host = $host;
        $this->port = $port;
        $this->user = $user;
        $this->pass = $pass;
        $this->dbName = $dbName;
    }

    public function getConnection(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
        ];
        $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
        return $this->pdo;
    }

    public function bootstrap(): void
    {
        // Cria o banco se não existir
        $dsnNoDb = "mysql:host={$this->host};port={$this->port};charset=utf8mb4";
        $pdo = new PDO($dsnNoDb, $this->user, $this->pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$this->dbName}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Conecta no banco específico
        $db = $this->getConnection();

        // Tabelas
        $db->exec(<<<SQL
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

        $db->exec(<<<SQL
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

        $db->exec(<<<SQL
CREATE TABLE IF NOT EXISTS units (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  abbreviation VARCHAR(16) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

        $db->exec(<<<SQL
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(64) NOT NULL UNIQUE,
  name VARCHAR(180) NOT NULL,
  category_id INT UNSIGNED NULL,
  unit_id INT UNSIGNED NULL,
  min_stock DECIMAL(15,3) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_products_unit FOREIGN KEY (unit_id) REFERENCES units(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

        $db->exec(<<<SQL
CREATE TABLE IF NOT EXISTS stock_lots (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  product_id INT UNSIGNED NOT NULL,
  quantity DECIMAL(20,3) NOT NULL,
  quantity_available DECIMAL(20,3) NOT NULL,
  cost_unit DECIMAL(20,4) NOT NULL,
  received_at DATETIME NOT NULL,
  expires_at DATE NULL,
  CONSTRAINT fk_lot_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  INDEX idx_lot_product_received (product_id, received_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

        $db->exec(<<<SQL
CREATE TABLE IF NOT EXISTS stock_movements (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  type ENUM('IN','OUT') NOT NULL,
  occurred_at DATETIME NOT NULL,
  user_id INT UNSIGNED NULL,
  notes VARCHAR(255) NULL,
  CONSTRAINT fk_movement_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_movement_occurred (occurred_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

        $db->exec(<<<SQL
CREATE TABLE IF NOT EXISTS stock_movement_items (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  movement_id BIGINT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  lot_id BIGINT UNSIGNED NULL,
  quantity DECIMAL(20,3) NOT NULL,
  cost_unit DECIMAL(20,4) NOT NULL,
  CONSTRAINT fk_item_movement FOREIGN KEY (movement_id) REFERENCES stock_movements(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_lot FOREIGN KEY (lot_id) REFERENCES stock_lots(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

        // Seeds básicos para units
        $this->seedUnits($db);
        $this->seedCategories($db);
    }

    private function seedUnits(PDO $db): void
    {
        $count = (int) $db->query('SELECT COUNT(*) FROM units')->fetchColumn();
        if ($count === 0) {
            $stmt = $db->prepare('INSERT INTO units (name, abbreviation) VALUES (:name, :abbr)');
            $defaults = [
                ['Unidade', 'UN'],
                ['Quilograma', 'KG'],
                ['Grama', 'G'],
                ['Litro', 'L'],
                ['Mililitro', 'ML'],
                ['Caixa', 'CX'],
                ['Pacote', 'PC']
            ];
            foreach ($defaults as [$name, $abbr]) {
                $stmt->execute([':name' => $name, ':abbr' => $abbr]);
            }
        }
    }

    private function seedCategories(PDO $db): void
    {
        $count = (int) $db->query('SELECT COUNT(*) FROM categories')->fetchColumn();
        if ($count === 0) {
            $stmt = $db->prepare('INSERT INTO categories (name) VALUES (:name)');
            foreach ([
                'Alimentos', 'Bebidas', 'Higiene', 'Limpeza', 'Papelaria', 'Eletrônicos', 'Diversos'
            ] as $name) {
                $stmt->execute([':name' => $name]);
            }
        }
    }
}


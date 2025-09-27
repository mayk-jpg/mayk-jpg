<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use PDO;

class Product
{
    public static function all(): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, u.abbreviation AS unit_abbr FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                LEFT JOIN units u ON u.id = p.unit_id
                ORDER BY p.name';
        return DB::pdo()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find(int $id): ?array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = DB::pdo()->prepare('INSERT INTO products (sku, name, category_id, unit_id, min_stock) VALUES (:sku, :name, :category_id, :unit_id, :min_stock)');
        $stmt->execute([
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':category_id' => $data['category_id'] ?: null,
            ':unit_id' => $data['unit_id'] ?: null,
            ':min_stock' => $data['min_stock'] ?? 0,
        ]);
        return (int) DB::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = DB::pdo()->prepare('UPDATE products SET sku=:sku, name=:name, category_id=:category_id, unit_id=:unit_id, min_stock=:min_stock WHERE id=:id');
        $stmt->execute([
            ':id' => $id,
            ':sku' => $data['sku'],
            ':name' => $data['name'],
            ':category_id' => $data['category_id'] ?: null,
            ':unit_id' => $data['unit_id'] ?: null,
            ':min_stock' => $data['min_stock'] ?? 0,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = DB::pdo()->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public static function categories(): array
    {
        return DB::pdo()->query('SELECT * FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function units(): array
    {
        return DB::pdo()->query('SELECT * FROM units ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
    }
}


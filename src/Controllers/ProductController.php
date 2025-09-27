<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\Database;
use App\Helpers\Locale;

class ProductController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $pdo = Database::connect();
        $rows = $pdo->query('SELECT * FROM products ORDER BY created_at DESC')->fetchAll();
        $this->render('products/index.php', [ 'rows' => $rows ]);
    }

    public function create(): void
    {
        $this->requireLogin();
        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $unit = trim($_POST['unit'] ?? 'un');
        $price = Locale::parseMoney($_POST['price'] ?? '0');

        if ($name === '' || $sku === '') {
            $this->flash('danger', 'Nome e SKU são obrigatórios.');
            $this->redirect('/products');
        }

        $pdo = Database::connect();
        $stmt = $pdo->prepare('INSERT INTO products (name, sku, unit, price) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $sku, $unit, $price]);
        $this->flash('success', 'Produto criado.');
        $this->redirect('/products');
    }

    public function update(): void
    {
        $this->requireLogin();
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $unit = trim($_POST['unit'] ?? 'un');
        $price = Locale::parseMoney($_POST['price'] ?? '0');

        if ($id <= 0 || $name === '' || $sku === '') {
            $this->flash('danger', 'Dados inválidos.');
            $this->redirect('/products');
        }

        $pdo = Database::connect();
        $stmt = $pdo->prepare('UPDATE products SET name = ?, sku = ?, unit = ?, price = ? WHERE id = ?');
        $stmt->execute([$name, $sku, $unit, $price, $id]);
        $this->flash('success', 'Produto atualizado.');
        $this->redirect('/products');
    }

    public function delete(): void
    {
        $this->requireLogin();
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->flash('danger', 'ID inválido.');
            $this->redirect('/products');
        }
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $this->flash('success', 'Produto removido.');
        $this->redirect('/products');
    }
}
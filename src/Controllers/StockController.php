<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\Database;
use App\Helpers\Locale;
use PDO;

class StockController extends Controller
{
    public function entradasIndex(): void
    {
        $this->requireLogin();
        $pdo = Database::connect();
        $products = $pdo->query('SELECT id, name FROM products WHERE status = 1 ORDER BY name')->fetchAll();
        $rows = $pdo->query('SELECT se.*, p.name AS product_name FROM stock_entries se JOIN products p ON p.id = se.product_id ORDER BY se.arrived_at DESC, se.id DESC')->fetchAll();
        $this->render('stock/entradas.php', compact('rows', 'products'));
    }

    public function createEntrada(): void
    {
        $this->requireLogin();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (float) str_replace(',', '.', str_replace('.', '', $_POST['quantity'] ?? '0'));
        $unitCost = (float) str_replace(',', '.', str_replace('.', '', $_POST['unit_cost'] ?? '0'));
        $arrived = trim($_POST['arrived_at'] ?? '');
        if ($arrived !== '' && strpos($arrived, '/') !== false) {
            [$d,$m,$y] = explode('/', $arrived);
            $arrivedAt = sprintf('%s-%s-%s 00:00:00', $y, $m, $d);
        } else {
            $arrivedAt = date('Y-m-d H:i:s');
        }

        if ($productId <= 0 || $quantity <= 0 || $unitCost < 0) {
            $this->flash('danger', 'Dados inválidos.');
            $this->redirect('/stock/entradas');
        }

        $pdo = Database::connect();
        $stmt = $pdo->prepare('INSERT INTO stock_entries (product_id, quantity, remaining_quantity, unit_cost, arrived_at) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$productId, $quantity, $quantity, $unitCost, $arrivedAt]);
        $this->flash('success', 'Entrada registrada.');
        $this->redirect('/stock/entradas');
    }

    public function saidasIndex(): void
    {
        $this->requireLogin();
        $pdo = Database::connect();
        $products = $pdo->query('SELECT id, name FROM products WHERE status = 1 ORDER BY name')->fetchAll();
        $rows = $pdo->query('SELECT sx.*, p.name AS product_name FROM stock_exits sx JOIN products p ON p.id = sx.product_id ORDER BY sx.issued_at DESC, sx.id DESC')->fetchAll();
        $this->render('stock/saidas.php', compact('rows', 'products'));
    }

    public function createSaida(): void
    {
        $this->requireLogin();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (float) str_replace(',', '.', str_replace('.', '', $_POST['quantity'] ?? '0'));
        $reason = trim($_POST['reason'] ?? '');
        $issuedAt = date('Y-m-d H:i:s');

        if ($productId <= 0 || $quantity <= 0) {
            $this->flash('danger', 'Dados inválidos.');
            $this->redirect('/stock/saidas');
        }

        $pdo = Database::connect();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO stock_exits (product_id, quantity, reason, issued_at) VALUES (?, ?, ?, ?)');
            $stmt->execute([$productId, $quantity, $reason, $issuedAt]);
            $exitId = (int) $pdo->lastInsertId();

            $remainingToConsume = $quantity;

            // FIFO: select oldest entries with remaining quantity
            $q = $pdo->prepare('SELECT * FROM stock_entries WHERE product_id = ? AND remaining_quantity > 0 ORDER BY arrived_at ASC, id ASC FOR UPDATE');
            $q->execute([$productId]);

            while ($remainingToConsume > 0 && ($entry = $q->fetch(PDO::FETCH_ASSOC))) {
                $consume = min($remainingToConsume, (float) $entry['remaining_quantity']);
                if ($consume <= 0) {
                    continue;
                }
                $remainingToConsume -= $consume;

                // Update entry remaining
                $upd = $pdo->prepare('UPDATE stock_entries SET remaining_quantity = remaining_quantity - ? WHERE id = ?');
                $upd->execute([$consume, (int) $entry['id']]);

                // Log consumption
                $insC = $pdo->prepare('INSERT INTO stock_consumptions (exit_id, entry_id, quantity, unit_cost, total_cost) VALUES (?, ?, ?, ?, ?)');
                $totalCost = $consume * (float) $entry['unit_cost'];
                $insC->execute([$exitId, (int) $entry['id'], $consume, (float) $entry['unit_cost'], $totalCost]);
            }

            if ($remainingToConsume > 0) {
                throw new \RuntimeException('Estoque insuficiente para realizar a saída.');
            }

            $pdo->commit();
            $this->flash('success', 'Saída registrada via PEPS.');
        } catch (\Throwable $e) {
            $pdo->rollBack();
            $this->flash('danger', 'Erro: ' . $e->getMessage());
        }

        $this->redirect('/stock/saidas');
    }
}
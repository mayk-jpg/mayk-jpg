<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use PDO;

class StockController extends Controller
{
    public function inForm(): void
    {
        $products = DB::pdo()->query('SELECT id, name FROM products ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
        $this->view('stock/in', compact('products'));
    }

    public function inStore(): void
    {
        $pdo = DB::pdo();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (float) str_replace(',', '.', str_replace('.', '', $_POST['quantity'] ?? '0'));
        $costUnit = (float) str_replace(',', '.', str_replace('.', '', $_POST['cost_unit'] ?? '0'));
        $receivedAt = date('Y-m-d H:i:s');
        $expiresDate = $_POST['expires_at'] ?? '';
        $expires = null;
        if (preg_match('#^\d{2}/\d{2}/\d{4}$#', $expiresDate)) {
            [$d,$m,$y] = explode('/', $expiresDate);
            $expires = "$y-$m-$d";
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO stock_movements (type, occurred_at, user_id, notes) VALUES (\'IN\', :dt, :uid, :notes)');
            $stmt->execute([':dt' => $receivedAt, ':uid' => $_SESSION['user']['id'] ?? null, ':notes' => $_POST['notes'] ?? null]);
            $movementId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare('INSERT INTO stock_lots (product_id, quantity, quantity_available, cost_unit, received_at, expires_at) VALUES (:pid, :q, :qa, :cost, :dt, :exp)');
            $stmt->execute([
                ':pid' => $productId,
                ':q' => $quantity,
                ':qa' => $quantity,
                ':cost' => $costUnit,
                ':dt' => $receivedAt,
                ':exp' => $expires,
            ]);
            $lotId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare('INSERT INTO stock_movement_items (movement_id, product_id, lot_id, quantity, cost_unit) VALUES (:mid, :pid, :lid, :q, :cost)');
            $stmt->execute([':mid' => $movementId, ':pid' => $productId, ':lid' => $lotId, ':q' => $quantity, ':cost' => $costUnit]);

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        $this->redirect('/estoque/entrada');
    }

    public function outForm(): void
    {
        $products = DB::pdo()->query('SELECT id, name FROM products ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
        $this->view('stock/out', compact('products'));
    }

    public function outStore(): void
    {
        // Aplica PEPS: consome lots mais antigos primeiro
        $pdo = DB::pdo();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $quantity = (float) str_replace(',', '.', str_replace('.', '', $_POST['quantity'] ?? '0'));
        $occurredAt = date('Y-m-d H:i:s');

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO stock_movements (type, occurred_at, user_id, notes) VALUES (\'OUT\', :dt, :uid, :notes)');
            $stmt->execute([':dt' => $occurredAt, ':uid' => $_SESSION['user']['id'] ?? null, ':notes' => $_POST['notes'] ?? null]);
            $movementId = (int) $pdo->lastInsertId();

            // Busca lots por ordem de recebimento (mais antigos primeiro)
            $lots = $pdo->prepare('SELECT * FROM stock_lots WHERE product_id = :pid AND quantity_available > 0 ORDER BY received_at ASC, id ASC FOR UPDATE');
            $lots->execute([':pid' => $productId]);
            $remaining = $quantity;
            foreach ($lots->fetchAll(PDO::FETCH_ASSOC) as $lot) {
                if ($remaining <= 0) break;
                $consume = min($remaining, (float) $lot['quantity_available']);
                if ($consume <= 0) continue;

                // atualiza saldo do lote
                $upd = $pdo->prepare('UPDATE stock_lots SET quantity_available = quantity_available - :c WHERE id = :id');
                $upd->execute([':c' => $consume, ':id' => $lot['id']]);

                // item do movimento com custo do lote
                $stmt = $pdo->prepare('INSERT INTO stock_movement_items (movement_id, product_id, lot_id, quantity, cost_unit) VALUES (:mid, :pid, :lid, :q, :cost)');
                $stmt->execute([
                    ':mid' => $movementId,
                    ':pid' => $productId,
                    ':lid' => $lot['id'],
                    ':q' => $consume,
                    ':cost' => $lot['cost_unit'],
                ]);

                $remaining -= $consume;
            }

            if ($remaining > 0) {
                throw new \RuntimeException('Estoque insuficiente para a saída solicitada');
            }

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        $this->redirect('/estoque/saida');
    }
}


<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends Controller
{
    public function index(): void
    {
        $this->view('reports/index');
    }

    public function movements(): void
    {
        $pdo = DB::pdo();
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';

        $sql = 'SELECT m.id, m.type, m.occurred_at, m.notes, u.name as user_name,
                       GROUP_CONCAT(CONCAT(i.quantity, " x ", p.name) SEPARATOR " | ") as items
                FROM stock_movements m
                LEFT JOIN users u ON u.id = m.user_id
                LEFT JOIN stock_movement_items i ON i.movement_id = m.id
                LEFT JOIN products p ON p.id = i.product_id';
        $where = [];
        $params = [];
        if (preg_match('#^\d{2}/\d{2}/\d{4}$#', $from)) {
            [$d,$m,$y] = explode('/', $from);
            $where[] = 'm.occurred_at >= :from';
            $params[':from'] = "$y-$m-$d 00:00:00";
        }
        if (preg_match('#^\d{2}/\d{2}/\d{4}$#', $to)) {
            [$d,$m,$y] = explode('/', $to);
            $where[] = 'm.occurred_at <= :to';
            $params[':to'] = "$y-$m-$d 23:59:59";
        }
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' GROUP BY m.id ORDER BY m.occurred_at DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        if (class_exists(Dompdf::class)) {
            $html = $this->renderMovementsHtml($rows, $from, $to);
            $dompdf = new Dompdf(new Options());
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('relatorio_movimentos.pdf', ['Attachment' => false]);
            return;
        }

        $this->view('reports/movements', compact('rows', 'from', 'to'));
    }

    public function inventory(): void
    {
        $sql = 'SELECT p.sku, p.name, COALESCE(SUM(l.quantity_available),0) as qty,
                       COALESCE(SUM(l.quantity_available * l.cost_unit),0) as total
                FROM products p
                LEFT JOIN stock_lots l ON l.product_id = p.id
                GROUP BY p.id
                ORDER BY p.name';
        $rows = DB::pdo()->query($sql)->fetchAll();

        if (class_exists(Dompdf::class)) {
            $html = $this->renderInventoryHtml($rows);
            $dompdf = new Dompdf(new Options());
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('relatorio_inventario.pdf', ['Attachment' => false]);
            return;
        }
        $this->view('reports/inventory', compact('rows'));
    }

    public function cogs(): void
    {
        // CMV (Custo da Mercadoria Vendida) pelo somatório (q * custo_unitário do lote)
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';
        $sql = 'SELECT SUM(i.quantity * i.cost_unit) as cogs
                FROM stock_movements m
                JOIN stock_movement_items i ON i.movement_id = m.id
                WHERE m.type = \"OUT\"';
        $params = [];
        if (preg_match('#^\d{2}/\d{2}/\d{4}$#', $from)) {
            [$d,$m,$y] = explode('/', $from);
            $sql .= ' AND m.occurred_at >= :from';
            $params[':from'] = "$y-$m-$d 00:00:00";
        }
        if (preg_match('#^\d{2}/\d{2}/\d{4}$#', $to)) {
            [$d,$m,$y] = explode('/', $to);
            $sql .= ' AND m.occurred_at <= :to';
            $params[':to'] = "$y-$m-$d 23:59:59";
        }
        $stmt = DB::pdo()->prepare($sql);
        $stmt->execute($params);
        $cogs = (float) ($stmt->fetchColumn() ?: 0);

        if (class_exists(Dompdf::class)) {
            $html = $this->renderCogsHtml($cogs, $from, $to);
            $dompdf = new Dompdf(new Options());
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('relatorio_cmv.pdf', ['Attachment' => false]);
            return;
        }
        $this->view('reports/cogs', compact('cogs', 'from', 'to'));
    }

    private function renderMovementsHtml(array $rows, string $from, string $to): string
    {
        ob_start();
        ?>
        <h3 style="text-align:center">Relatório de Movimentos</h3>
        <p>Período: <?= htmlspecialchars($from ?: '-') ?> a <?= htmlspecialchars($to ?: '-') ?></p>
        <table width="100%" border="1" cellspacing="0" cellpadding="4">
          <thead>
            <tr>
              <th>ID</th>
              <th>Tipo</th>
              <th>Data</th>
              <th>Usuário</th>
              <th>Itens</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= (int)$r['id'] ?></td>
              <td><?= htmlspecialchars($r['type']) ?></td>
              <td><?= date('d/m/Y H:i', strtotime($r['occurred_at'])) ?></td>
              <td><?= htmlspecialchars($r['user_name'] ?? '-') ?></td>
              <td><?= htmlspecialchars($r['items'] ?? '') ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php
        return (string) ob_get_clean();
    }

    private function renderInventoryHtml(array $rows): string
    {
        ob_start();
        ?>
        <h3 style="text-align:center">Relatório de Inventário</h3>
        <table width="100%" border="1" cellspacing="0" cellpadding="4">
          <thead>
            <tr>
              <th>SKU</th>
              <th>Produto</th>
              <th>Qtd</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r['sku']) ?></td>
              <td><?= htmlspecialchars($r['name']) ?></td>
              <td><?= number_format((float)$r['qty'], 3, ',', '.') ?></td>
              <td>R$ <?= number_format((float)$r['total'], 2, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php
        return (string) ob_get_clean();
    }

    private function renderCogsHtml(float $cogs, string $from, string $to): string
    {
        ob_start();
        ?>
        <h3 style="text-align:center">Relatório de CMV</h3>
        <p>Período: <?= htmlspecialchars($from ?: '-') ?> a <?= htmlspecialchars($to ?: '-') ?></p>
        <h4>Total: R$ <?= number_format($cogs, 2, ',', '.') ?></h4>
        <?php
        return (string) ob_get_clean();
    }
}


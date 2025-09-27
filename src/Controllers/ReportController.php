<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\Database;
use Dompdf\Dompdf;

class ReportController extends Controller
{
    public function index(): void
    {
        $this->requireLogin();
        $pdo = Database::connect();
        $products = $pdo->query('SELECT id, name FROM products ORDER BY name')->fetchAll();
        $this->render('reports/index.php', compact('products'));
    }

    public function movements(): void
    {
        $this->requireLogin();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $pdo = Database::connect();

        $product = null;
        if ($productId > 0) {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
        }

        $entries = $pdo->prepare('SELECT se.*, p.name AS product_name FROM stock_entries se JOIN products p ON p.id = se.product_id WHERE (? = 0 OR se.product_id = ?) ORDER BY se.arrived_at');
        $entries->execute([$productId, $productId]);
        $entries = $entries->fetchAll();

        $exits = $pdo->prepare('SELECT sx.*, p.name AS product_name FROM stock_exits sx JOIN products p ON p.id = sx.product_id WHERE (? = 0 OR sx.product_id = ?) ORDER BY sx.issued_at');
        $exits->execute([$productId, $productId]);
        $exits = $exits->fetchAll();

        $this->render('reports/movements.php', compact('product', 'entries', 'exits', 'productId'));
    }

    public function movementsPdf(): void
    {
        $this->requireLogin();
        $productId = (int) ($_GET['product_id'] ?? 0);
        $pdo = Database::connect();
        $product = null;
        if ($productId > 0) {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
        }

        $entries = $pdo->prepare('SELECT se.*, p.name AS product_name FROM stock_entries se JOIN products p ON p.id = se.product_id WHERE (? = 0 OR se.product_id = ?) ORDER BY se.arrived_at');
        $entries->execute([$productId, $productId]);
        $entries = $entries->fetchAll();

        $exits = $pdo->prepare('SELECT sx.*, p.name AS product_name FROM stock_exits sx JOIN products p ON p.id = sx.product_id WHERE (? = 0 OR sx.product_id = ?) ORDER BY sx.issued_at');
        $exits->execute([$productId, $productId]);
        $exits = $exits->fetchAll();

        ob_start();
        include __DIR__ . '/../Views/reports/pdf_movements.php';
        $html = ob_get_clean();

        $dompdf = new Dompdf([ 'chroot' => __DIR__ . '/../../public' ]);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('a4', 'portrait');
        $dompdf->render();
        $dompdf->stream('movimentacoes.pdf');
    }
}
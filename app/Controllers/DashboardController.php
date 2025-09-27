<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class DashboardController extends Controller
{
    public function index(): void
    {
        $pdo = DB::pdo();
        $totalProducts = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
        $currentStockValue = (float) $pdo->query('SELECT COALESCE(SUM(quantity_available * cost_unit),0) FROM stock_lots')->fetchColumn();
        $lastMovements = $pdo->query('SELECT m.id, m.type, m.occurred_at, m.notes, u.name as user_name FROM stock_movements m LEFT JOIN users u ON u.id = m.user_id ORDER BY m.occurred_at DESC LIMIT 10')->fetchAll();

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'totalProducts' => $totalProducts,
            'currentStockValue' => $currentStockValue,
            'lastMovements' => $lastMovements
        ]);
    }
}


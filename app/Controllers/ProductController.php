<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(): void
    {
        $products = Product::all();
        $this->view('products/index', compact('products'));
    }

    public function create(): void
    {
        $categories = Product::categories();
        $units = Product::units();
        $this->view('products/create', compact('categories', 'units'));
    }

    public function store(): void
    {
        $min = str_replace(['.', ','], ['', '.'], $_POST['min_stock'] ?? '0');
        Product::create([
            'sku' => trim($_POST['sku'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'unit_id' => (int) ($_POST['unit_id'] ?? 0),
            'min_stock' => (float) $min,
        ]);
        $this->redirect('/produtos');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = Product::find($id);
        $categories = Product::categories();
        $units = Product::units();
        $this->view('products/edit', compact('product', 'categories', 'units'));
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $min = str_replace(['.', ','], ['', '.'], $_POST['min_stock'] ?? '0');
        Product::update($id, [
            'sku' => trim($_POST['sku'] ?? ''),
            'name' => trim($_POST['name'] ?? ''),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'unit_id' => (int) ($_POST['unit_id'] ?? 0),
            'min_stock' => (float) $min,
        ]);
        $this->redirect('/produtos');
    }

    public function destroy(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        Product::delete($id);
        $this->redirect('/produtos');
    }
}


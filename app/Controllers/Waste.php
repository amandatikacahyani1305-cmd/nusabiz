<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\WasteModel;
use Config\Database;

class Waste extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $items = $db->table('product_wastes w')->select('w.*, p.name AS product_name, u.name AS user_name')
            ->join('products p', 'p.id=w.product_id')->join('users u', 'u.id=w.user_id')
            ->orderBy('w.waste_date', 'DESC')->limit(100)->get()->getResultArray();

        return view('waste/index', [
            'title' => 'Product Waste Monitor',
            'products' => (new ProductModel())->where('is_active', 1)->findAll(),
            'items' => $items,
            'totalLoss' => array_sum(array_column($items, 'loss_value')),
        ]);
    }

    public function save()
    {
        $productId = (int) $this->request->getPost('product_id');
        $qty = (int) $this->request->getPost('quantity');
        $reason = (string) $this->request->getPost('reason');

        if ($productId < 1 || $qty < 1 || ! in_array($reason, ['rusak', 'kedaluwarsa', 'tidak_layak'], true)) {
            return redirect()->back()->with('error', 'Data produk waste tidak valid.');
        }

        $db = Database::connect();
        $db->transBegin();
        try {
            $product = $db->query('SELECT * FROM products WHERE id=? FOR UPDATE', [$productId])->getRowArray();
            if (! $product || (int) $product['stock'] < $qty) {
                throw new \RuntimeException('Stok tidak mencukupi untuk dicatat sebagai waste.');
            }
            $unitCost = (int) $product['cost_price'];
            $db->table('products')->where('id', $productId)->set('stock', 'stock - ' . $qty, false)->update();
            (new WasteModel())->insert([
                'product_id' => $productId,
                'user_id' => (int) session()->get('user_id'),
                'quantity' => $qty,
                'reason' => $reason,
                'unit_cost' => $unitCost,
                'loss_value' => $unitCost * $qty,
                'notes' => trim((string) $this->request->getPost('notes')),
                'waste_date' => date('Y-m-d'),
            ]);
            $db->transCommit();
            return redirect()->to('/waste')->with('success', 'Catatan waste disimpan dan stok diperbarui.');
        } catch (\Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Services;

use Config\Database;
use RuntimeException;

class BusinessService
{
    /**
     * Membuat transaksi dan mengurangi stok dalam satu DB transaction.
     * Harga dan total selalu diambil/dihitung ulang di server.
     */
    public function checkout(array $cart, int $userId, int $paid, int $discount = 0): string
    {
        if (empty($cart)) {
            throw new RuntimeException('Keranjang masih kosong.');
        }

        $db = Database::connect();
        $stockService = new StockService();
        $db->transBegin();

        try {
            $subtotal = 0;
            $lines = [];

            foreach ($cart as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $qty = (int) ($item['quantity'] ?? 0);

                if ($productId < 1 || $qty < 1 || $qty > 9999) {
                    throw new RuntimeException('Data produk atau jumlah tidak valid.');
                }

                $product = $db->query('SELECT * FROM products WHERE id = ? AND is_active = 1 FOR UPDATE', [$productId])->getRowArray();
                if (! $product || (int) $product['stock'] < $qty) {
                    throw new RuntimeException('Produk tidak ditemukan atau stok tidak cukup: ' . ($product['name'] ?? ''));
                }

                $price = (int) $product['selling_price'];
                $subtotal += $price * $qty;
                $lines[] = [
                    'product_id' => $productId,
                    'product_name' => $product['name'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'unit_cost' => (int) $product['cost_price'],
                    'line_total' => $price * $qty,
                ];
            }

            $discount = max(0, min($discount, $subtotal));
            $total = $subtotal - $discount;
            if ($paid < $total) {
                throw new RuntimeException('Nominal pembayaran kurang.');
            }

            $invoice = 'NB-' . date('YmdHis') . '-' . random_int(100, 999);
            $db->table('transactions')->insert([
                'invoice_no' => $invoice,
                'user_id' => $userId,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'paid' => $paid,
                'change_amount' => $paid - $total,
                'payment_method' => 'cash',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $transactionId = (int) $db->insertID();

            foreach ($lines as $line) {
                $line['transaction_id'] = $transactionId;
                $db->table('transaction_items')->insert($line);
                $stockService->decrease($line['product_id'], $line['quantity']);
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi gagal disimpan.');
            }
            $db->transCommit();
            return $invoice;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    public function dashboardSummary(): array
    {
        $db = Database::connect();
        $today = date('Y-m-d');

        $sales = $db->table('transactions')->selectSum('total', 'value')
            ->where('DATE(created_at)', $today)->get()->getRowArray();

        $gross = $db->query(
            'SELECT COALESCE(SUM(ti.quantity * (ti.unit_price - ti.unit_cost)),0) AS value
             FROM transaction_items ti JOIN transactions t ON t.id=ti.transaction_id
             WHERE DATE(t.created_at)=?',
            [$today]
        )->getRowArray();

        $count = $db->table('transactions')->where('DATE(created_at)', $today)->countAllResults();
        $lowStock = $db->table('products')->where('is_active', 1)->where('stock <= min_stock', null, false)->countAllResults();

        return [
            'today_sales' => (int) ($sales['value'] ?? 0),
            'gross_profit' => (int) ($gross['value'] ?? 0),
            'transactions' => $count,
            'low_stock' => $lowStock,
        ];
    }

    public function insights(): array
    {
        $db = Database::connect();

        $best = $db->query(
            'SELECT product_name, SUM(quantity) AS qty, SUM(line_total) AS sales
             FROM transaction_items GROUP BY product_id, product_name
             ORDER BY qty DESC LIMIT 5'
        )->getResultArray();

        $trend = $db->query(
            'SELECT DATE(created_at) AS day, SUM(total) AS total
             FROM transactions WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
             GROUP BY DATE(created_at) ORDER BY day'
        )->getResultArray();

        $gross = $db->query(
            'SELECT COALESCE(SUM(quantity * (unit_price - unit_cost)),0) AS value
             FROM transaction_items'
        )->getRowArray();

        return ['best_sellers' => $best, 'sales_trend' => $trend, 'gross_profit' => (int) ($gross['value'] ?? 0)];
    }
}

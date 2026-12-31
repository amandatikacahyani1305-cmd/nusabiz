<?php

namespace App\Services;

use Config\Database;
use RuntimeException;

class StockService
{
    public function decrease(int $productId, int $quantity): void
    {
        $db = Database::connect();
        $product = $db->table('products')->where('id', $productId)->get()->getRowArray();

        if (! $product || (int) $product['stock'] < $quantity) {
            throw new RuntimeException('Stok produk tidak mencukupi.');
        }

        $db->table('products')->where('id', $productId)
            ->set('stock', 'stock - ' . (int) $quantity, false)->update();
    }

    public function increase(int $productId, int $quantity): void
    {
        Database::connect()->table('products')
            ->where('id', $productId)
            ->set('stock', 'stock + ' . (int) $quantity, false)
            ->update();
    }
}

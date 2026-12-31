<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Services\BusinessService;
use Config\Database;

class Cashier extends BaseController
{
    public function index()
    {
        $products = (new ProductModel())->where('is_active', 1)->where('stock >', 0)->orderBy('name')->findAll();
        $recent = Database::connect()->table('transactions')->orderBy('id', 'DESC')->limit(10)->get()->getResultArray();
        return view('cashier/index', ['title' => 'Kasir', 'products' => $products, 'recent' => $recent]);
    }

    public function checkout()
    {
        $cart = json_decode((string) $this->request->getPost('cart'), true);
        if (! is_array($cart)) {
            return redirect()->back()->with('error', 'Format keranjang tidak valid.');
        }

        try {
            $invoice = (new BusinessService())->checkout(
                $cart,
                (int) session()->get('user_id'),
                (int) $this->request->getPost('paid'),
                (int) $this->request->getPost('discount')
            );
            return redirect()->to('/cashier')->with('success', 'Transaksi berhasil. No. ' . $invoice);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

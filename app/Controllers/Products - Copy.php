
<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Services\StockService;
use Config\Database;

class Products extends BaseController
{
    public function index()
    {
        $products = (new ProductModel())->where('is_active', 1)->orderBy('name')->findAll();
        return view('products/index', ['title' => 'Produk', 'products' => $products]);
    }

    public function save()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[120]',
            'selling_price' => 'required|is_natural_no_zero',
            'cost_price' => 'required|is_natural',
            'stock' => 'required|is_natural',
            'min_stock' => 'required|is_natural',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new ProductModel();
        $id = (int) $this->request->getPost('id');
        $data = [
            'sku' => trim((string) $this->request->getPost('sku')) ?: null,
            'name' => trim((string) $this->request->getPost('name')),
            'category' => trim((string) $this->request->getPost('category')),
            'unit' => trim((string) $this->request->getPost('unit')) ?: 'pcs',
            'cost_price' => (int) $this->request->getPost('cost_price'),
            'selling_price' => (int) $this->request->getPost('selling_price'),
            'stock' => (int) $this->request->getPost('stock'),
            'min_stock' => (int) $this->request->getPost('min_stock'),
        ];
        $id ? $model->update($id, $data) : $model->insert($data);
        return redirect()->to('/products')->with('success', 'Data produk berhasil disimpan.');
    }

    public function delete(int $id)
    {
        (new ProductModel())->update($id, ['is_active' => 0]);
        return redirect()->to('/products')->with('success', 'Produk dinonaktifkan.');
    }

    public function adjustStock(int $id)
    {
        $qty = (int) $this->request->getPost('quantity');
        if ($qty < 1) {
            return redirect()->back()->with('error', 'Jumlah stok harus lebih dari nol.');
        }
        (new StockService())->increase($id, $qty);
        return redirect()->to('/products')->with('success', 'Stok berhasil ditambahkan.');
    }
}

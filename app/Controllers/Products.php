<?php

namespace App\Controllers;
use App\Models\ProductModel;
use App\Services\StockService;
use Config\Database;

class Products extends BaseController
{
    private function imagePath(): string
    {
        return ROOTPATH . 'public/uploads/products/';
    }

    private function removeImage(?string $filename): void
    {
        if (!$filename) {
            return;
        }

        // Hanya hapus file dengan nama file, bukan path dari input pengguna.
        $path = $this->imagePath() . basename($filename);

        if (is_file($path)) {
            unlink($path);
        }
    }

    public function index()
    {
        $products = (new ProductModel())
            ->where('is_active', 1)
            ->orderBy('name')
            ->findAll();

        return view('products/index', [
            'title' => 'Manajemen Produk',
            'products' => $products
        ]);
    }

    public function archived()
    {
        $products = (new ProductModel())
            ->where('is_active', 0)
            ->orderBy('name')
            ->findAll();

        return view('products/archived', [
            'title' => 'Arsip Produk',
            'products' => $products
        ]);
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

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new ProductModel();
        $id = (int) $this->request->getPost('id');

        $oldProduct = null;

        if ($id > 0) {
            $oldProduct = $model->find($id);

            if (!$oldProduct || (int) $oldProduct['is_active'] !== 1) {
                return redirect()->to('/products')
                    ->with('error', 'Produk tidak ditemukan atau sudah diarsipkan.');
            }
        }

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

        $image = $this->request->getFile('image');
        $newImageName = null;

        if ($image && $image->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$image->isValid()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Upload gambar gagal.');
            }

            $imageRules = [
                'image' => 'is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|max_size[image,2048]'
            ];

            if (!$this->validate($imageRules)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', implode(' ', $this->validator->getErrors()));
            }

            $directory = $this->imagePath();

            if (!is_dir($directory) &&
                !mkdir($directory, 0755, true) &&
                !is_dir($directory)) {
                return redirect()->back()
                    ->with('error', 'Folder gambar produk tidak dapat dibuat.');
            }

            $newImageName = $image->getRandomName();

            if (!$image->move($directory, $newImageName)) {
                return redirect()->back()
                    ->with('error', 'Gambar produk gagal disimpan.');
            }

            $data['image'] = $newImageName;
        }

        if ($id > 0) {
            $saved = $model->update($id, $data);

            if (!$saved) {
                if ($newImageName) {
                    $this->removeImage($newImageName);
                }

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Produk gagal diperbarui.');
            }

            if ($newImageName && !empty($oldProduct['image'])) {
                $this->removeImage($oldProduct['image']);
            }

            $message = 'Produk berhasil diperbarui.';
        } else {
            $data['is_active'] = 1;
            $savedId = $model->insert($data);

            if (!$savedId) {
                if ($newImageName) {
                    $this->removeImage($newImageName);
                }

                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Produk gagal ditambahkan.');
            }

            $message = 'Produk berhasil ditambahkan.';
        }

        return redirect()->to('/products')->with('success', $message);
    }

    public function archive(int $id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product || (int) $product['is_active'] !== 1) {
            return redirect()->to('/products')
                ->with('error', 'Produk tidak ditemukan.');
        }

        $model->update($id, ['is_active' => 0]);

        return redirect()->to('/products')
            ->with('success', 'Produk berhasil diarsipkan.');
    }

    public function restore(int $id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product || (int) $product['is_active'] !== 0) {
            return redirect()->to('/products/archived')
                ->with('error', 'Produk arsip tidak ditemukan.');
        }

        $model->update($id, ['is_active' => 1]);

        return redirect()->to('/products/archived')
            ->with('success', 'Produk berhasil diaktifkan kembali.');
    }

    public function delete(int $id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return redirect()->to('/products')
                ->with('error', 'Produk tidak ditemukan.');
        }

        $db = Database::connect();

        $sold = $db->table('transaction_items')
            ->where('product_id', $id)
            ->countAllResults();

        if ($sold > 0) {
            return redirect()->to('/products')
                ->with('error', 'Produk tidak dapat dihapus permanen karena sudah memiliki riwayat transaksi. Silakan arsipkan.');
        }

        $image = $product['image'] ?? null;

        if (!$model->delete($id)) {
            return redirect()->to('/products')
                ->with('error', 'Produk gagal dihapus.');
        }

        $this->removeImage($image);

        return redirect()->to('/products')
            ->with('success', 'Produk berhasil dihapus permanen.');
    }

    public function adjustStock(int $id)
    {
        $product = (new ProductModel())->find($id);

        if (!$product || (int) $product['is_active'] !== 1) {
            return redirect()->to('/products')
                ->with('error', 'Produk tidak ditemukan atau tidak aktif.');
        }

        $qty = (int) $this->request->getPost('quantity');

        if ($qty < 1) {
            return redirect()->back()
                ->with('error', 'Jumlah stok harus lebih dari nol.');
        }

        (new StockService())->increase($id, $qty);

        return redirect()->to('/products')
            ->with('success', 'Stok berhasil ditambahkan.');
    }
}

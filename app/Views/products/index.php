
<?php
/**
 * View: app/Views/products/index.php
 * Data yang diharapkan dari controller:
 * $products = daftar produk aktif
 */
?>

<?= $this->include('layout/header') ?>
<?= $this->include('layout/nav') ?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="mb-1">Manajemen Produk</h3>
            <p class="text-muted mb-0">
                Kelola data, harga, stok, dan foto produk.
            </p>
        </div>

        <a href="<?= site_url('products/archived') ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-archive"></i> Arsip Produk
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>

    <!-- FORM PRODUK -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0" id="formTitle">Tambah Produk</h5>
        </div>

        <div class="card-body">
            <form method="post"
                  action="<?= site_url('products/save') ?>"
                  enctype="multipart/form-data"
                  id="productForm">

                <?= csrf_field() ?>

                <input type="hidden" name="id" id="productId">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">SKU / Kode Produk</label>
                        <input type="text"
                               name="sku"
                               id="sku"
                               class="form-control"
                               placeholder="Contoh: PRD001">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Kategori</label>
                        <input type="text"
                               name="category"
                               id="category"
                               class="form-control"
                               placeholder="Contoh: Makanan">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Satuan</label>
                        <input type="text"
                               name="unit"
                               id="unit"
                               class="form-control"
                               placeholder="Contoh: pcs, kg, box">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Harga Modal</label>
                        <input type="number"
                               name="cost_price"
                               id="cost_price"
                               class="form-control"
                               min="0"
                               step="1"
                               value="0"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Harga Jual</label>
                        <input type="number"
                               name="selling_price"
                               id="selling_price"
                               class="form-control"
                               min="0"
                               step="1"
                               value="0"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok</label>
                        <input type="number"
                               name="stock"
                               id="stock"
                               class="form-control"
                               min="0"
                               step="1"
                               value="0"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number"
                               name="min_stock"
                               id="min_stock"
                               class="form-control"
                               min="0"
                               step="1"
                               value="0"
                               required>
                    </div>

                    <!-- UPLOAD FOTO -->
                    <div class="col-md-4">
                        <label class="form-label">Foto Produk</label>
                        <input type="file"
                               name="image"
                               id="image"
                               class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                        <small class="text-muted">
                            JPG, JPEG, PNG, WebP. Maksimal 2 MB.
                        </small>
                    </div>

                    <!-- PREVIEW FOTO -->
                    <div class="col-12">
                        <div id="previewContainer" style="display:none;">
                            <label class="form-label d-block">
                                Preview Foto
                            </label>

                            <img id="previewImage"
                                 src=""
                                 alt="Preview produk"
                                 style="
                                    width:130px;
                                    height:130px;
                                    object-fit:cover;
                                    border-radius:10px;
                                    border:1px solid #ddd;
                                 ">
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit"
                                class="btn btn-primary"
                                id="submitButton">
                            <i class="bi bi-save"></i> Simpan Produk
                        </button>

                        <button type="button"
                                class="btn btn-secondary"
                                onclick="resetFormProduk()">
                            Batal / Reset
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- TABEL PRODUK -->
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Produk Aktif</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Foto</th>
                            <th>SKU</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Modal</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th style="min-width:170px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $p): ?>

                            <tr>

                                <!-- FOTO -->
                                <td>
                                    <?php if (!empty($p['image'])): ?>

                                        <img
                                            src="<?= base_url('uploads/products/' . rawurlencode($p['image'])) ?>"
                                            alt="<?= esc($p['name']) ?>"
                                            style="
                                                width:55px;
                                                height:55px;
                                                object-fit:cover;
                                                border-radius:8px;
                                            ">

                                    <?php else: ?>

                                        <span class="text-muted small">
                                            Tidak ada foto
                                        </span>

                                    <?php endif ?>
                                </td>

                                <td><?= esc($p['sku'] ?? '-') ?></td>

                                <td>
                                    <strong><?= esc($p['name']) ?></strong>
                                    <div class="small text-muted">
                                        <?= esc($p['unit'] ?? '') ?>
                                    </div>
                                </td>

                                <td><?= esc($p['category'] ?? '-') ?></td>

                                <td>
                                    Rp <?= number_format((float)$p['cost_price'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float)$p['selling_price'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <strong><?= esc($p['stock']) ?></strong>
                                </td>

                                <td>
                                    <?php if ((int)$p['stock'] <= (int)$p['min_stock']): ?>
                                        <span class="badge bg-warning text-dark">
                                            Stok Menipis
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            Tersedia
                                        </span>
                                    <?php endif ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-1 flex-wrap">

                                        <!-- TOMBOL EDIT -->
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary"
                                                data-id="<?= esc($p['id']) ?>"
                                                data-sku="<?= esc($p['sku'] ?? '') ?>"
                                                data-name="<?= esc($p['name']) ?>"
                                                data-category="<?= esc($p['category'] ?? '') ?>"
                                                data-unit="<?= esc($p['unit'] ?? '') ?>"
                                                data-cost="<?= esc($p['cost_price']) ?>"
                                                data-selling="<?= esc($p['selling_price']) ?>"
                                                data-stock="<?= esc($p['stock']) ?>"
                                                data-min="<?= esc($p['min_stock']) ?>"
                                                data-image="<?= esc($p['image'] ?? '') ?>"
                                                onclick="editProduk(this)">
                                            <i class="bi bi-pencil"></i>
                                            Edit
                                        </button>

                                        <!-- TOMBOL ARSIP -->
                                        <form method="post"
                                              action="<?= site_url('products/archive/' . $p['id']) ?>"
                                              onsubmit="return confirm('Arsipkan produk ini?')">

                                            <?= csrf_field() ?>

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-archive"></i>
                                                Arsipkan
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9"
                                class="text-center text-muted py-4">
                                Belum ada produk.
                            </td>
                        </tr>

                    <?php endif ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<script>
const productImageBaseUrl = '<?= base_url('uploads/products/') ?>';

const productForm = document.getElementById('productForm');
const imageInput = document.getElementById('image');
const previewImage = document.getElementById('previewImage');
const previewContainer = document.getElementById('previewContainer');

/**
 * Preview foto ketika pengguna memilih file.
 */
imageInput.addEventListener('change', function () {

    const file = this.files[0];

    if (!file) {
        return;
    }

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (!allowedTypes.includes(file.type)) {
        alert('Format foto harus JPG, JPEG, PNG, atau WebP.');

        this.value = '';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');

        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function (event) {
        previewImage.src = event.target.result;
        previewContainer.style.display = 'block';
    };

    reader.readAsDataURL(file);
});


/**
 * Mengisi form ketika tombol Edit ditekan.
 */
function editProduk(button) {

    document.getElementById('formTitle').textContent = 'Edit Produk';

    document.getElementById('productId').value = button.dataset.id;
    document.getElementById('sku').value = button.dataset.sku;
    document.getElementById('name').value = button.dataset.name;
    document.getElementById('category').value = button.dataset.category;
    document.getElementById('unit').value = button.dataset.unit;

    document.getElementById('cost_price').value = button.dataset.cost;
    document.getElementById('selling_price').value = button.dataset.selling;

    document.getElementById('stock').value = button.dataset.stock;
    document.getElementById('min_stock').value = button.dataset.min;

    // Kosongkan input foto agar foto lama tidak terkirim ulang.
    imageInput.value = '';

    // Tampilkan foto lama jika tersedia.
    const imageName = button.dataset.image;

    if (imageName) {
        previewImage.src = productImageBaseUrl + encodeURIComponent(imageName);
        previewContainer.style.display = 'block';
    } else {
        previewImage.src = '';
        previewContainer.style.display = 'none';
    }

    document.getElementById('submitButton').innerHTML =
        '<i class="bi bi-save"></i> Update Produk';

    document.getElementById('productForm').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}


/**
 * Reset form tambah/edit produk.
 */
function resetFormProduk() {

    productForm.reset();

    document.getElementById('productId').value = '';

    imageInput.value = '';

    previewImage.src = '';
    previewContainer.style.display = 'none';

    document.getElementById('formTitle').textContent = 'Tambah Produk';

    document.getElementById('submitButton').innerHTML =
        '<i class="bi bi-save"></i> Simpan Produk';
}
</script>

<?= $this->include('layout/footer') ?>

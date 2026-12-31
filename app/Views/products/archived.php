
<?= $this->include('layout/header') ?>
<?= $this->include('layout/nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <div>
        <p class="eyebrow mb-1">INVENTORY</p>
        <h1 class="h3 fw-bold">Arsip Produk</h1>
        <p class="text-muted mb-0">Daftar produk yang sudah tidak dijual.</p>
    </div>

    <a href="<?= site_url('products') ?>" class="btn btn-outline-primary">
        Kembali ke Produk Aktif
    </a>
</div>

<section class="panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td>
                        <?php if (!empty($p['image'])): ?>
                            <img
                                src="<?= base_url('uploads/products/'.rawurlencode($p['image'])) ?>"
                                alt="<?= esc($p['name']) ?>"
                                style="width:55px;height:55px;object-fit:cover;border-radius:8px">
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                 style="width:55px;height:55px">
                                <span class="text-muted small">No foto</span>
                            </div>
                        <?php endif ?>
                    </td>

                    <td class="fw-semibold"><?= esc($p['name']) ?></td>
                    <td><?= esc($p['category'] ?? '-') ?></td>
                    <td>Rp <?= number_format($p['selling_price'],0,',','.') ?></td>
                    <td><?= number_format($p['stock']) ?> <?= esc($p['unit']) ?></td>

                    <td>
                        <div class="d-flex gap-1 flex-wrap">
                            <form method="post"
                                  action="<?= site_url('products/restore/'.$p['id']) ?>"
                                  onsubmit="return confirm('Aktifkan kembali produk ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-success">
                                    Aktifkan
                                </button>
                            </form>

                            <form method="post"
                                  action="<?= site_url('products/delete/'.$p['id']) ?>"
                                  onsubmit="return confirm('Hapus permanen produk ini? Produk yang memiliki riwayat transaksi tidak dapat dihapus.')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>

            <?php if (!$products): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada produk yang diarsipkan.
                    </td>
                </tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</section>

<?= $this->include('layout/footer') ?>

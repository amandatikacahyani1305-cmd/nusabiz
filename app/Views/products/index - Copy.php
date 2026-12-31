<?= $this->include('layout/header') ?>
<?= $this->include('layout/nav') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap mb-4"><div><p class="eyebrow mb-1">INVENTORY</p><h1 class="h3 fw-bold">Manajemen Produk</h1></div></div>
<?php if (session()->get('role') === 'owner'): ?>
<section class="panel mb-4">
  <h2 class="h5 fw-bold mb-3">Tambah / Ubah Produk</h2>
  <form method="post" action="<?= site_url('products/save') ?>" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-md-2"><label class="form-label">SKU</label><input class="form-control" name="sku" placeholder="SKU-001"></div>
    <div class="col-md-4"><label class="form-label">Nama Produk *</label><input class="form-control" name="name" required></div>
    <div class="col-md-2"><label class="form-label">Kategori</label><input class="form-control" name="category"></div>
    <div class="col-md-1"><label class="form-label">Satuan</label><input class="form-control" name="unit" value="pcs"></div>
    <div class="col-md-2"><label class="form-label">HPP / Modal *</label><input class="form-control" type="number" min="0" name="cost_price" required></div>
    <div class="col-md-2"><label class="form-label">Harga Jual *</label><input class="form-control" type="number" min="1" name="selling_price" required></div>
    <div class="col-md-2"><label class="form-label">Stok Awal *</label><input class="form-control" type="number" min="0" name="stock" value="0" required></div>
    <div class="col-md-2"><label class="form-label">Minimum Stok *</label><input class="form-control" type="number" min="0" name="min_stock" value="5" required></div>
    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">Simpan Produk</button></div>
  </form>
</section>
<?php endif ?>
<section class="panel">
  <div class="table-responsive"><table class="table align-middle"><thead><tr><th>SKU</th><th>Produk</th><th>Kategori</th><th>Modal</th><th>Harga Jual</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach ($products as $p): ?><tr>
    <td><?= esc($p['sku'] ?? '-') ?></td><td class="fw-semibold"><?= esc($p['name']) ?></td><td><?= esc($p['category']) ?></td>
    <td>Rp <?= number_format($p['cost_price'],0,',','.') ?></td><td>Rp <?= number_format($p['selling_price'],0,',','.') ?></td>
    <td><?= number_format($p['stock']) ?> <?= esc($p['unit']) ?></td>
    <td><?= $p['stock'] <= $p['min_stock'] ? '<span class="badge text-bg-warning">Stok minimum</span>' : '<span class="badge text-bg-success">Aman</span>' ?></td>
    <td><?php if (session()->get('role') === 'owner'): ?><form method="post" action="<?= site_url('products/adjust-stock/'.$p['id']) ?>" class="d-flex gap-1"><?= csrf_field() ?><input class="form-control form-control-sm" style="width:70px" type="number" min="1" name="quantity" placeholder="+stok" required><button class="btn btn-sm btn-outline-primary">Tambah</button></form><?php endif ?></td>
  </tr><?php endforeach ?>
  <?php if (!$products): ?><tr><td colspan="8" class="text-center text-muted py-4">Belum ada produk.</td></tr><?php endif ?>
  </tbody></table></div>
</section>
<?= $this->include('layout/footer') ?>

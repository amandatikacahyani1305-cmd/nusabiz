<?= $this->include('layout/header') ?>
<?= $this->include('layout/nav') ?>
<div class="mb-4"><p class="eyebrow mb-1">POINT OF SALE</p><h1 class="h3 fw-bold">Kasir Digital</h1></div>
<div class="row g-3">
  <div class="col-lg-7"><section class="panel"><h2 class="h5 fw-bold mb-3">Pilih Produk</h2><div class="row g-2">
    <?php foreach ($products as $p): ?><div class="col-sm-6"><button type="button" class="product-choice w-100 text-start" data-id="<?= $p['id'] ?>" data-name="<?= esc($p['name']) ?>" data-price="<?= $p['selling_price'] ?>" data-stock="<?= $p['stock'] ?>"><strong><?= esc($p['name']) ?></strong><span>Rp <?= number_format($p['selling_price'],0,',','.') ?></span><small>Stok: <?= $p['stock'] ?></small></button></div><?php endforeach ?>
    <?php if (!$products): ?><p class="text-muted">Belum ada produk dengan stok tersedia.</p><?php endif ?>
  </div></section></div>
  <div class="col-lg-5"><section class="panel"><h2 class="h5 fw-bold">Keranjang</h2>
    <div id="cart-list" class="mb-3"><p class="text-muted small">Pilih produk untuk memulai transaksi.</p></div>
    <div class="d-flex justify-content-between border-top pt-3"><strong>Total</strong><strong id="cart-total">Rp 0</strong></div>
    <form method="post" action="<?= site_url('cashier/checkout') ?>" id="checkout-form" class="mt-3">
      <?= csrf_field() ?>
      <input type="hidden" name="cart" id="cart-json">
      <label class="form-label">Diskon (Rp)</label><input class="form-control mb-2" type="number" min="0" value="0" name="discount" id="discount">
      <label class="form-label">Uang Dibayar (Rp)</label><input class="form-control mb-3" type="number" min="0" name="paid" id="paid" required>
      <button class="btn btn-primary btn-lg w-100" type="submit">Simpan Transaksi</button>
    </form>
  </section></div>
</div>
<section class="panel mt-3"><h2 class="h5 fw-bold">Transaksi Terakhir</h2><div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Total</th><th>Tanggal</th></tr></thead><tbody><?php foreach ($recent as $r): ?><tr><td><?= esc($r['invoice_no']) ?></td><td>Rp <?= number_format($r['total'],0,',','.') ?></td><td><?= esc($r['created_at']) ?></td></tr><?php endforeach ?></tbody></table></div></section>
<?= $this->include('layout/footer') ?>

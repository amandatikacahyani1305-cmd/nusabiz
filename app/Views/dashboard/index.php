<?= $this->include('layout/header') ?>
<?= $this->include('layout/nav') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
  <div><p class="eyebrow mb-1">RINGKASAN USAHA</p><h1 class="h3 fw-bold mb-0">Dashboard</h1><div class="text-muted">Pantau kondisi usaha Anda hari ini.</div></div>
  <a class="btn btn-primary mt-3 mt-md-0" href="<?= site_url('cashier') ?>">+ Transaksi Baru</a>
</div>
<div class="row g-3 mb-4">
  <?php
  $cards = [
    ['Penjualan Hari Ini', $summary['today_sales'], 'bi-cash-stack'],
    ['Estimasi Laba Kotor Hari Ini', $summary['gross_profit'], 'bi-graph-up-arrow'],
    ['Transaksi Hari Ini', $summary['transactions'], 'bi-receipt'],
    ['Produk Stok Minimum', $summary['low_stock'], 'bi-box-seam'],
  ];
  foreach ($cards as $card):
  ?>
  <div class="col-12 col-sm-6 col-xl-3"><div class="metric-card"><div class="metric-label"><?= esc($card[0]) ?></div><div class="metric-value"><?= is_numeric($card[1]) && $card[0] !== 'Transaksi Hari Ini' && $card[0] !== 'Produk Stok Minimum' ? 'Rp '.number_format($card[1],0,',','.') : number_format($card[1],0,',','.') ?></div></div></div>
  <?php endforeach ?>
</div>
<div class="row g-3">
  <div class="col-lg-7">
    <section class="panel h-100">
      <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Transaksi Terbaru</h2><a href="<?= site_url('cashier') ?>" class="small">Buka kasir</a></div>
      <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice</th><th>Kasir</th><th>Total</th><th>Waktu</th></tr></thead><tbody>
      <?php foreach ($recent as $row): ?><tr><td class="fw-semibold"><?= esc($row['invoice_no']) ?></td><td><?= esc($row['cashier']) ?></td><td>Rp <?= number_format($row['total'],0,',','.') ?></td><td><?= esc(date('d/m H:i', strtotime($row['created_at']))) ?></td></tr><?php endforeach ?>
      <?php if (!$recent): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif ?>
      </tbody></table></div>
    </section>
  </div>
  <div class="col-lg-5">
    <section class="panel h-100">
      <h2 class="h5 fw-bold">NUSA BIZ Insight</h2>
      <p class="text-muted small">Insight berdasarkan data transaksi tersimpan, bukan prediksi AI.</p>
      <div class="insight-highlight mb-3"><span class="small">Estimasi laba kotor kumulatif</span><strong>Rp <?= number_format($insights['gross_profit'],0,',','.') ?></strong></div>
      <h3 class="h6 fw-semibold">Produk Terlaris</h3>
      <?php foreach ($insights['best_sellers'] as $item): ?><div class="d-flex justify-content-between border-bottom py-2"><span><?= esc($item['product_name']) ?></span><strong><?= number_format($item['qty']) ?> terjual</strong></div><?php endforeach ?>
      <?php if (!$insights['best_sellers']): ?><p class="text-muted small">Data produk terlaris akan tampil setelah transaksi.</p><?php endif ?>
      <a class="btn btn-sm btn-outline-primary mt-3" href="<?= site_url('reports') ?>">Lihat laporan</a>
    </section>
  </div>
</div>
<?= $this->include('layout/footer') ?>

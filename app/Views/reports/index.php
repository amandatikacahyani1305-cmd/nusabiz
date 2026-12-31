<?= $this->include('layout/header') ?>
<?= $this->include('layout/nav') ?>
<div class="mb-4"><p class="eyebrow mb-1">BUSINESS PERFORMANCE</p><h1 class="h3 fw-bold">Laporan Penjualan & Keuangan</h1></div>
<section class="panel mb-3"><form class="row g-2 align-items-end" method="get"><div class="col-sm-4"><label class="form-label">Dari tanggal</label><input class="form-control" type="date" name="start" value="<?= esc($start) ?>"></div><div class="col-sm-4"><label class="form-label">Sampai tanggal</label><input class="form-control" type="date" name="end" value="<?= esc($end) ?>"></div><div class="col-sm-2"><button class="btn btn-primary w-100">Tampilkan</button></div></form></section>
<div class="row g-3 mb-3">
  <div class="col-md-3"><div class="metric-card"><div class="metric-label">Omzet</div><div class="metric-value">Rp <?= number_format($summary['sales'],0,',','.') ?></div></div></div>
  <div class="col-md-3"><div class="metric-card"><div class="metric-label">Jumlah Transaksi</div><div class="metric-value"><?= number_format($summary['trx']) ?></div></div></div>
  <div class="col-md-3"><div class="metric-card"><div class="metric-label">Estimasi Laba Kotor</div><div class="metric-value">Rp <?= number_format($gross,0,',','.') ?></div></div></div>
  <div class="col-md-3"><div class="metric-card"><div class="metric-label">Pengeluaran Tercatat</div><div class="metric-value">Rp <?= number_format($expenses,0,',','.') ?></div></div></div>
</div>
<p class="small text-muted">Estimasi laba kotor = penjualan bersih dikurangi HPP barang terjual. Angka ini belum dikurangi pengeluaran operasional.</p>
<section class="panel"><div class="d-flex justify-content-between"><h2 class="h5 fw-bold">Detail Transaksi</h2><button class="btn btn-sm btn-outline-secondary" onclick="window.print()">Cetak</button></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice</th><th>Kasir</th><th>Subtotal</th><th>Diskon</th><th>Total</th><th>Tanggal</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= esc($r['invoice_no']) ?></td><td><?= esc($r['cashier']) ?></td><td>Rp <?= number_format($r['subtotal'],0,',','.') ?></td><td>Rp <?= number_format($r['discount'],0,',','.') ?></td><td class="fw-semibold">Rp <?= number_format($r['total'],0,',','.') ?></td><td><?= esc($r['created_at']) ?></td></tr><?php endforeach ?><?php if (!$rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr><?php endif ?></tbody></table></div></section>
<?= $this->include('layout/footer') ?>

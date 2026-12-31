<nav class="navbar navbar-expand-lg navbar-dark app-nav">
  <div class="container-fluid px-lg-4">
    <a class="navbar-brand fw-bold" href="<?= site_url('dashboard') ?>">NUSA <span>BIZ</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <div class="navbar-nav me-auto">
        <a class="nav-link" href="<?= site_url('dashboard') ?>">Dashboard</a>
        <a class="nav-link" href="<?= site_url('cashier') ?>">Kasir</a>
        <a class="nav-link" href="<?= site_url('products') ?>">Produk</a>
        <?php if (session()->get('role') === 'owner'): ?>
          <a class="nav-link" href="<?= site_url('reports') ?>">Laporan</a>
          <a class="nav-link" href="<?= site_url('waste') ?>">Waste Monitor</a>
        <?php endif ?>
      </div>
      <div class="d-flex align-items-center gap-3 text-white small">
        <span><?= esc(session()->get('name')) ?> · <?= esc(ucfirst(session()->get('role'))) ?></span>
        <form method="post" action="<?= site_url('logout') ?>">
          <?= csrf_field() ?>
          <button class="btn btn-sm btn-outline-light">Keluar</button>
        </form>
      </div>
    </div>
  </div>
</nav>
<main class="container-fluid px-lg-4 py-4">
<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>

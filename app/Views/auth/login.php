<?= $this->include('layout/header') ?>
<div class="login-wrap">
  <div class="login-card">
    <div class="brand-mark">N</div>
    <p class="eyebrow text-center mb-1">UMKM MANAGEMENT SYSTEM</p>
    <h1 class="h3 text-center fw-bold mb-2">Masuk ke NUSA BIZ</h1>
    <p class="text-muted text-center mb-4">Kelola penjualan, pantau keuangan, kembangkan usaha.</p>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
    <form method="post" action="<?= site_url('login') ?>">
      <?= csrf_field() ?>
      <label class="form-label">Username</label>
      <input class="form-control form-control-lg mb-3" name="username" required autocomplete="username" placeholder="Masukkan username">
      <label class="form-label">Password</label>
      <input class="form-control form-control-lg mb-4" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
      <button class="btn btn-primary btn-lg w-100">Masuk</button>
    </form>
    <div class="demo-hint mt-4">
      <div class="fw-semibold mb-1">Akun demo</div>
      Pemilik: <code>owner</code> · Kasir: <code>cashier</code><br>
      Password: <code>password</code>
    </div>
  </div>
</div>
<?= $this->include('layout/footer') ?>

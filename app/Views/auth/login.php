<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>
<form method="post" action="<?= site_url('login') ?>" autocomplete="off" novalidate>
  <?= csrf_field() ?>
  <div class="field-group">
    <label class="field-label" for="username">Username</label>
    <input type="text" id="username" name="username" class="field-input" required autofocus autocapitalize="none" autocomplete="username">
  </div>
  <div class="field-group">
    <label class="field-label" for="password">Password</label>
    <input type="password" id="password" name="password" class="field-input" required autocomplete="current-password">
  </div>
  <button type="submit" class="btn btn-primary" style="width:100%" data-loading-text="Memproses...">Masuk</button>
</form>
<p class="hint" style="margin-top:var(--space-4); font-size:var(--text-sm); color:var(--color-text-tertiary); text-align:center;">Belum punya akun? Hubungi administrator program studi Anda.</p>
<?= $this->endSection() ?>
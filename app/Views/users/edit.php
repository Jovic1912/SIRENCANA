<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <a class="btn btn-sm btn-ghost" href="<?= site_url('users') ?>">← Kembali ke daftar pengguna</a>
    <h1 style="margin-top:var(--space-4)">Ubah Pengguna</h1>
    <p>Username: <span class="mono"><?= esc($user['username']) ?></span> (tidak dapat diubah)</p>
  </div>
</div>

<div class="card" style="max-width:760px">
  <div class="card-body">
    <form method="post" action="<?= site_url('users/update/' . $user['id']) ?>">
      <?= csrf_field() ?>
      <div class="field-group">
        <label class="field-label" for="nama">Nama lengkap</label>
        <input type="text" id="nama" name="nama" class="field-input" value="<?= esc($user['nama']) ?>" required>
      </div>
      <?= $this->include('users/_lingkup') ?>
      <label class="check-line">
        <input type="checkbox" name="aktif" value="1" <?= $user['aktif'] ? 'checked' : '' ?>> Akun aktif
      </label>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
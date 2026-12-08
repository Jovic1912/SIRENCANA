<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="pagehead"><div><a class="link" href="<?= site_url('users') ?>">← Kembali ke daftar pengguna</a><h1 style="margin-top:8px">Ubah Pengguna</h1><p>Username: <span class="mono"><?= esc($user['username']) ?></span> (tidak dapat diubah)</p></div></div>
<div class="panel" style="max-width:760px">
  <form method="post" action="<?= site_url('users/update/' . $user['id']) ?>">
    <?= csrf_field() ?>
    <div class="field"><label>Nama lengkap</label><input type="text" name="nama" value="<?= esc($user['nama']) ?>" required></div>
    <?= $this->include('users/_lingkup') ?>
    <label style="display:flex;align-items:center;gap:8px;margin:10px 0"><input type="checkbox" name="aktif" value="1" style="width:auto" <?= $user['aktif'] ? 'checked' : '' ?>> Akun aktif</label>
    <button type="submit" class="btn">Simpan Perubahan</button>
  </form>
</div>
<?= $this->endSection() ?>

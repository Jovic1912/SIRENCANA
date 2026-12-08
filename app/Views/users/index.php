<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $semuaPeran = \App\Models\UserModel::ROLES; ?>

<div class="pagehead"><div><h1><?= has_role('admin') ? 'Pengguna' : 'Akun Dosen &amp; Kaprodi' ?></h1><p><?= has_role('admin') ? 'Kelola akun dan peran. Setiap peran hanya melihat menu tugasnya sendiri.' : 'Kelola akun Dosen dan Kaprodi di program studi Anda.' ?></p></div></div>

<?php if (has_role('admin')): ?>
<div class="panel">
  <h2>Peran dalam sistem</h2>
  <div class="tbl-wrap"><table>
    <thead><tr><th>Peran</th><th>Tugas dalam alur kerja</th></tr></thead>
    <tbody>
      <tr><td><strong>Administrator Universitas</strong></td><td>Mengelola fakultas, jurusan, program studi, MK Universitas/Fakultas, dan seluruh akun.</td></tr>
      <tr><td><strong>Admin Prodi</strong></td><td>Satu akun per program studi: mengelola dosen, mahasiswa, mata kuliah, CPL/CPMK/Sub-CPMK dan relasinya, kelas dan peserta, serta akun Dosen &amp; Kaprodi di prodinya sendiri.</td></tr>
      <tr><td><strong>Dosen</strong></td><td>Menyusun RPS miliknya sendiri, mengajukan, merevisi, menandatangani secara digital, serta mengisi kontrak, presensi, nilai per CPMK, dan portofolio kelas yang diampunya.</td></tr>
      <tr><td><strong>GKM</strong></td><td>Perwakilan <strong>jurusan</strong>. Verifikasi tahap 1: meneruskan RPS ke GPM atau mengembalikan ke dosen untuk revisi. Menyusun Laporan EPBM.</td></tr>
      <tr><td><strong>GPM</strong></td><td>Perwakilan <strong>fakultas</strong>. Verifikasi tahap 2 setelah GKM: menyetujui atau mengembalikan langsung ke dosen untuk revisi; mengarsipkan RPS yang sudah ditandatangani; memantau capaian dan portofolio.</td></tr>
      <tr><td><strong>Kaprodi</strong></td><td>Menandatangani RPS secara digital setelah lolos verifikasi GKM &amp; GPM, mengelola CPL/CPMK dan relasinya, membuka kelas, dan memantau prodinya. Kaprodi yang mengajar juga menyusun RPS dan mengisi kelas yang diampunya.</td></tr>
    </tbody>
  </table></div>
</div>
<?php endif; ?>

<div class="panel">
  <h2>Tambah Pengguna</h2>
  <form method="post" action="<?= site_url('users/store') ?>" autocomplete="off">
    <?= csrf_field() ?>
    <div class="field-row">
      <div class="field"><label>Nama lengkap</label><input type="text" name="nama" required></div>
      <div class="field"><label>Username</label><input type="text" name="username" pattern="[a-z0-9._-]{3,30}" placeholder="huruf kecil/angka" required autocapitalize="none"></div>
      <div class="field"><label>Password awal (min. 8 karakter)</label><input type="text" name="password" minlength="8" required></div>
    </div>
    <?= $this->include('users/_lingkup') ?>
    <p class="hint">Pengguna baru wajib mengganti password saat login pertama. <?= has_role('admin') ? 'Data dosen diisi oleh Admin Prodi.' : 'Buat dulu data dosen di menu Dosen bila belum ada.' ?></p>
    <button type="submit" class="btn">Tambah Pengguna</button>
  </form>
</div>

<div class="panel">
  <h2>Daftar Pengguna</h2>
  <div class="tbl-wrap"><table>
    <thead><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Lingkup</th><th>Data dosen</th><th>Status</th><th>Login terakhir</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): $self = (int) $u['id'] === (int) session()->get('user_id'); ?>
      <tr>
        <td><?= esc($u['nama']) ?><?= $self ? ' <span class="muted small">(Anda)</span>' : '' ?></td>
        <td class="mono"><?= esc($u['username']) ?></td>
        <td><?= esc($semuaPeran[$u['role']] ?? $u['role']) ?></td>
        <td><?= esc($prodiById[$u['prodi_id']]['nama'] ?? $jurusanById[$u['jurusan_id']]['nama'] ?? $fakultasById[$u['fakultas_id']]['nama'] ?? '—') ?></td>
        <td><?= esc($dosenById[$u['dosen_id']]['nama'] ?? '—') ?></td>
        <td>
          <?= $u['aktif'] ? '<span class="badge diarsipkan">Aktif</span>' : '<span class="badge draft">Nonaktif</span>' ?>
          <?= $u['wajib_ganti_password'] ? '<span class="badge ditandatangani" title="Belum mengganti password awal">Password sementara</span>' : '' ?>
        </td>
        <td class="muted small"><?= $u['last_login'] ? esc(date('d M Y H:i', strtotime($u['last_login']))) : 'belum pernah' ?></td>
        <td style="white-space:nowrap">
          <a class="link" href="<?= site_url('users/edit/' . $u['id']) ?>">Ubah</a> ·
          <form method="post" action="<?= site_url('users/reset/' . $u['id']) ?>" style="display:inline" onsubmit="return confirm('Buat password sementara baru untuk pengguna ini?')"><?= csrf_field() ?><button type="submit" class="link" style="background:none;border:none;cursor:pointer;font-family:inherit">Reset password</button></form>
          <?php if (! $self): ?> · <?= delete_form(site_url('users/delete/' . $u['id']), 'Hapus', 'Hapus pengguna ini?') ?><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?= $this->endSection() ?>

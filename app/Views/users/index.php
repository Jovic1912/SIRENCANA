<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $semuaPeran = \App\Models\UserModel::ROLES; ?>

<div class="pagehead">
  <div>
    <h1><?= has_role('admin') ? 'Pengguna' : 'Akun Dosen &amp; Kaprodi' ?></h1>
    <p><?= has_role('admin') ? 'Kelola akun dan peran. Setiap peran hanya melihat menu tugasnya sendiri.' : 'Kelola akun Dosen dan Kaprodi di program studi Anda.' ?></p>
  </div>
</div>

<?php if (has_role('admin')): ?>
<div class="card">
  <div class="card-header">
    <h2>Peran dalam sistem</h2>
  </div>
  <div class="card-body">
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Peran</th>
            <th>Tugas dalam alur kerja</th>
          </tr>
        </thead>
        <tbody>
          <tr><td><strong>Administrator Universitas</strong></td><td>Mengelola fakultas, jurusan, program studi, MK Universitas/Fakultas, dan seluruh akun.</td></tr>
          <tr><td><strong>Admin Prodi</strong></td><td>Satu akun per program studi: mengelola dosen, mahasiswa, mata kuliah, CPL/CPMK/Sub-CPMK dan relasinya, kelas dan peserta, serta akun Dosen &amp; Kaprodi di prodinya sendiri.</td></tr>
          <tr><td><strong>Dosen</strong></td><td>Menyusun RPS miliknya sendiri, mengajukan, merevisi, menandatangani secara digital, serta mengisi kontrak, presensi, nilai per CPMK, dan portofolio kelas yang diampunya.</td></tr>
          <tr><td><strong>GKM</strong></td><td>Perwakilan <strong>jurusan</strong>. Verifikasi tahap 1: meneruskan RPS ke GPM atau mengembalikan ke dosen untuk revisi. Menyusun Laporan EPBM.</td></tr>
          <tr><td><strong>GPM</strong></td><td>Perwakilan <strong>fakultas</strong>. Verifikasi tahap 2 setelah GKM: menyetujui atau mengembalikan langsung ke dosen untuk revisi; mengarsipkan RPS yang sudah ditandatangani; memantau capaian dan portofolio.</td></tr>
          <tr><td><strong>Kaprodi</strong></td><td>Menandatangani RPS secara digital setelah lolos verifikasi GKM &amp; GPM, mengelola CPL/CPMK dan relasinya, membuka kelas, dan memantau prodinya. Kaprodi yang mengajar juga menyusun RPS dan mengisi kelas yang diampunya.</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2>Tambah Pengguna</h2>
  </div>
  <div class="card-body">
    <form method="post" action="<?= site_url('users/store') ?>" autocomplete="off">
      <?= csrf_field() ?>
      <div class="form-grid form-grid-3">
        <div class="field-group">
          <label class="field-label" for="nama">Nama lengkap</label>
          <input type="text" id="nama" name="nama" class="field-input" required>
        </div>
        <div class="field-group">
          <label class="field-label" for="username">Username</label>
          <input type="text" id="username" name="username" class="field-input" pattern="[a-z0-9._-]{3,30}" placeholder="huruf kecil/angka" required autocapitalize="none">
        </div>
        <div class="field-group">
          <label class="field-label" for="password">Password awal (min. 8 karakter)</label>
          <input type="text" id="password" name="password" class="field-input" minlength="8" required>
        </div>
      </div>
      <?= $this->include('users/_lingkup') ?>
      <p class="form-hint">Pengguna baru wajib mengganti password saat login pertama. <?= has_role('admin') ? 'Data dosen diisi oleh Admin Prodi.' : 'Buat dulu data dosen di menu Dosen bila belum ada.' ?></p>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Tambah Pengguna</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Daftar Pengguna</h2>
  </div>
  <div class="card-body">
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Peran</th>
            <th>Lingkup</th>
            <th>Data dosen</th>
            <th>Status</th>
            <th>Login terakhir</th>
            <th></th>
          </tr>
        </thead>
        <tbody class="stagger-children">
        <?php foreach ($users as $u): $self = (int) $u['id'] === (int) session()->get('user_id'); ?>
          <tr>
            <td><?= esc($u['nama']) ?><?= $self ? ' <span class="muted small">(Anda)</span>' : '' ?></td>
            <td class="mono"><?= esc($u['username']) ?></td>
            <td><?= esc($semuaPeran[$u['role']] ?? $u['role']) ?></td>
            <td><?= esc($prodiById[$u['prodi_id']]['nama'] ?? $jurusanById[$u['jurusan_id']]['nama'] ?? $fakultasById[$u['fakultas_id']]['nama'] ?? '—') ?></td>
            <td><?= esc($dosenById[$u['dosen_id']]['nama'] ?? '—') ?></td>
            <td>
              <?= $u['aktif'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-neutral">Nonaktif</span>' ?>
              <?= $u['wajib_ganti_password'] ? '<span class="badge badge-warning" title="Belum mengganti password awal">Password sementara</span>' : '' ?>
            </td>
            <td class="muted small"><?= $u['last_login'] ? esc(date('d M Y H:i', strtotime($u['last_login']))) : 'belum pernah' ?></td>
            <td style="white-space:nowrap">
              <a class="btn btn-sm btn-ghost" href="<?= site_url('users/edit/' . $u['id']) ?>">Ubah</a>
              <form method="post" action="<?= site_url('users/reset/' . $u['id']) ?>" style="display:inline" data-confirm="Buat password sementara baru untuk pengguna ini?"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-ghost btn-link" style="padding:var(--space-2) var(--space-3);font-size:var(--text-xs);">Reset password</button></form>
              <?php if (! $self): ?> <?= delete_form(site_url('users/delete/' . $u['id']), 'Hapus', 'Hapus pengguna ini?') ?><?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
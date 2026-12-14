<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Laporan EPBM</h1>
    <p>Evaluasi Proses Belajar Mengajar per jurusan per semester, disusun oleh Gugus Kendali Mutu (GKM). Data kelas, nilai, kehadiran, dan capaian CPMK direkap otomatis.</p>
  </div>
</div>

<?php if ($canEdit): ?>
<div class="card">
  <div class="card-header">
    <h2>Buat Laporan Baru</h2>
  </div>
  <div class="card-body">
    <form method="post" action="<?= site_url('epbm/store') ?>">
      <?= csrf_field() ?>
      <div class="form-grid form-grid-2">
        <div class="field-group">
          <label class="field-label" for="fakultas">Fakultas</label>
          <input type="text" id="fakultas" name="fakultas" list="daftar-fakultas" class="field-input" required value="<?= esc($fakultas[0] ?? '') ?>">
          <datalist id="daftar-fakultas"><?php foreach ($fakultas as $f): ?><option value="<?= esc($f) ?>"><?php endforeach; ?></datalist>
        </div>
        <div class="field-group">
          <label class="field-label" for="jurusan">Jurusan</label>
          <input type="text" id="jurusan" name="jurusan" list="daftar-jurusan" class="field-input" required value="<?= esc($jurusan[0] ?? '') ?>">
          <datalist id="daftar-jurusan"><?php foreach ($jurusan as $j): ?><option value="<?= esc($j) ?>"><?php endforeach; ?></datalist>
          <p class="form-hint">Harus sama dengan isian jurusan pada data Program Studi agar kelasnya terekap.</p>
        </div>
        <div class="field-group">
          <label class="field-label" for="semester">Semester</label>
          <select name="semester" id="semester" class="field-select">
            <option>Ganjil</option>
            <option>Genap</option>
          </select>
        </div>
        <div class="field-group">
          <label class="field-label" for="tahun_akademik">Tahun Akademik</label>
          <input type="text" id="tahun_akademik" name="tahun_akademik" class="field-input" placeholder="mis. 2026/2027" pattern="\d{4}/\d{4}" required>
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" data-loading-text="Membuat...">Buat Laporan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2>Daftar Laporan</h2>
  </div>
  <div class="card-body">
    <?php if (empty($epbmAll)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada laporan EPBM.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Fakultas</th>
              <th>Jurusan</th>
              <th>Semester</th>
              <th>Diperbarui</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($epbmAll as $e): ?>
            <tr>
              <td><?= esc($e['fakultas']) ?></td>
              <td><?= esc($e['jurusan']) ?></td>
              <td><?= esc($e['semester'] . ' ' . $e['tahun_akademik']) ?></td>
              <td><?= esc(tanggal_id($e['updated_at'] ?? $e['created_at'])) ?></td>
              <td style="white-space:nowrap">
                <a class="btn btn-sm btn-ghost" href="<?= site_url('epbm/' . $e['id']) ?>"><?= $canEdit ? 'Isi / Ubah' : 'Lihat' ?></a>
                <a class="btn btn-sm btn-ghost" target="_blank" href="<?= site_url('laporan/epbm/' . $e['id']) ?>">Cetak</a>
                <?php if ($canEdit): ?><form method="post" action="<?= site_url('epbm/' . $e['id'] . '/delete') ?>" style="display:inline"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-ghost btn-danger" data-confirm="Hapus laporan EPBM ini?">Hapus</button></form><?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
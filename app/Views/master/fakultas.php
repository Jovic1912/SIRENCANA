<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Fakultas &amp; Jurusan</h1>
    <p>Data induk struktur akademik. Program studi menginduk ke jurusan; GKM bertugas per jurusan dan GPM per fakultas.</p>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Tambah Fakultas</h2>
  </div>
  <div class="card-body">
    <form method="post" action="<?= site_url('fakultas/store') ?>">
      <?= csrf_field() ?>
      <div class="form-grid form-grid-2">
        <div class="field-group">
          <label class="field-label" for="nama">Nama Fakultas</label>
          <input type="text" id="nama" name="nama" class="field-input" placeholder="mis. Fakultas Teknik dan Teknologi Kemaritiman" required>
        </div>
        <div class="field-group">
          <label class="field-label" for="kode">Singkatan</label>
          <input type="text" id="kode" name="kode" class="field-input" placeholder="FTTK">
        </div>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" data-loading-text="Menambah...">Tambah Fakultas</button>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Tambah Jurusan</h2>
  </div>
  <div class="card-body">
    <?php if (empty($fakultas)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Tambahkan fakultas terlebih dahulu.</p>
      </div>
    <?php else: ?>
      <form method="post" action="<?= site_url('fakultas/jurusan/store') ?>">
        <?= csrf_field() ?>
        <div class="field-group">
          <label class="field-label" for="fakultas_id">Fakultas</label>
          <select name="fakultas_id" id="fakultas_id" class="field-select" required>
            <option value="">— pilih fakultas —</option>
            <?php foreach ($fakultas as $f): ?>
              <option value="<?= $f['id'] ?>"><?= esc($f['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field-group">
          <label class="field-label" for="nama">Nama Jurusan</label>
          <input type="text" id="nama" name="nama" class="field-input" placeholder="mis. Teknik Informatika" required>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" data-loading-text="Menambah...">Tambah Jurusan</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php foreach ($fakultas as $f): ?>
<div class="card">
  <div class="card-header">
    <h2><?= esc($f['nama']) ?></h2>
  </div>
  <div class="card-body">
    <?php $daftar = $jurusanByFakultas[$f['id']] ?? []; ?>
    <?php if (! $daftar): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada jurusan.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Jurusan</th>
              <th>Fakultas induk</th>
              <th>Jumlah Prodi</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($daftar as $j): ?>
            <tr>
              <td><?= esc($j['nama']) ?></td>
              <td><?= esc($jurusanFakultasById[$j['id']]['nama'] ?? $f['nama']) ?></td>
              <td class="num"><?= $prodiCount[$j['id']] ?? 0 ?></td>
              <td style="white-space:nowrap">
                <form method="post" action="<?= site_url('fakultas/jurusan/update/' . $j['id']) ?>" style="display:inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-ghost">Simpan</button>
                </form>
                <form method="post" action="<?= site_url('fakultas/jurusan/delete/' . $j['id']) ?>" style="display:inline" data-confirm='Hapus jurusan ini?'>
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-sm btn-ghost btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endforeach; ?>

<?= $this->endSection() ?>
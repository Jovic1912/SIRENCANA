<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php $narasi = \App\Controllers\EpbmController::NARASI; ?>

<div class="pagehead">
  <div>
    <a class="btn btn-sm btn-ghost" href="<?= site_url('epbm') ?>">← Daftar laporan EPBM</a>
    <h1 style="margin-top:var(--space-4)">EPBM Jurusan <?= esc($epbm['jurusan']) ?></h1>
    <p>Semester <?= esc($epbm['semester'] . ' ' . $epbm['tahun_akademik']) ?> · <?= count($prodiList) ?> program studi · <?= count($kelasRows) ?> kelas terekap</p>
  </div>
  <div>
    <a class="btn btn-sm btn-primary" target="_blank" href="<?= site_url('laporan/epbm/' . $epbm['id']) ?>">Cetak Laporan EPBM</a>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Rekap Otomatis Kelas</h2>
  </div>
  <div class="card-body">
    <?php if (empty($kelasRows)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada kelas pada semester ini untuk jurusan "<?= esc($epbm['jurusan']) ?>".</p>
        <p class="form-hint">Pastikan semester &amp; tahun akademik kelas serta nama jurusan pada data Program Studi sama persis.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Mata Kuliah</th>
              <th>Kelas</th>
              <th>Dosen</th>
              <th class="num">Peserta</th>
              <th class="num">Rata-rata</th>
              <th class="num">% Lulus</th>
              <th class="num">Kehadiran</th>
              <th class="num">CPMK tercapai</th>
              <th>Portofolio</th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($kelasRows as $r): ?>
            <tr>
              <td><span class="mono muted"><?= esc($r['mk']['kode']) ?></span> <?= esc($r['mk']['nama']) ?></td>
              <td><?= esc($r['kelas']['label']) ?></td>
              <td><?= esc(implode(', ', $r['dosen']) ?: '—') ?></td>
              <td class="num"><?= $r['peserta'] ?></td>
              <td class="num"><?= $r['rata'] ?? '—' ?></td>
              <td class="num"><?= $r['persenLulus'] !== null ? $r['persenLulus'] . '%' : '—' ?></td>
              <td class="num"><?= $r['hadir'] !== null ? $r['hadir'] . '%' : '—' ?></td>
              <td class="num"><?= $r['cpmkTercapai'] ?>/<?= $r['cpmkTotal'] ?></td>
              <td><?= esc($r['kelengkapan']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<form method="post" action="<?= site_url('epbm/' . $epbm['id'] . '/update') ?>">
  <?= csrf_field() ?>
  <fieldset <?= $canEdit ? '' : 'disabled' ?> style="border:0;padding:0;margin:0">
    <div class="card">
      <div class="card-header">
        <h2>Identitas &amp; Tim GKM</h2>
      </div>
      <div class="card-body">
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="fakultas">Fakultas</label>
            <input type="text" id="fakultas" name="fakultas" class="field-input" value="<?= esc($epbm['fakultas']) ?>" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="jurusan">Jurusan</label>
            <input type="text" id="jurusan" name="jurusan" class="field-input" value="<?= esc($epbm['jurusan']) ?>" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="semester">Semester</label>
            <select name="semester" id="semester" class="field-select">
              <?php foreach (['Ganjil', 'Genap'] as $s): ?><option <?= $epbm['semester'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="field-group">
            <label class="field-label" for="tahun_akademik">Tahun Akademik</label>
            <input type="text" id="tahun_akademik" name="tahun_akademik" class="field-input" value="<?= esc($epbm['tahun_akademik']) ?>" required>
          </div>
        </div>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="ketua_gkm">Ketua GKM</label>
            <input type="text" id="ketua_gkm" name="ketua_gkm" class="field-input" value="<?= esc($epbm['ketua_gkm'] ?? '') ?>">
          </div>
          <div class="field-group">
            <label class="field-label" for="anggota_gkm">Anggota GKM (satu nama per baris)</label>
            <textarea id="anggota_gkm" name="anggota_gkm" class="field-textarea" rows="3"><?= esc($epbm['anggota_gkm'] ?? '') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2>Isi Laporan</h2>
      </div>
      <div class="card-body">
        <?php foreach ($narasi as $k => [$label, $ph]): ?>
          <div class="field-group">
            <label class="field-label"><?= esc($label) ?></label>
            <textarea name="<?= $k ?>" class="field-textarea" rows="4" placeholder="<?= esc($ph) ?>"><?= esc($epbm[$k] ?? '') ?></textarea>
          </div>
        <?php endforeach; ?>
        <p class="form-hint">Jumlah mahasiswa per prodi, tabel evaluasi mata kuliah, dan tabel kinerja dosen dicantumkan otomatis pada laporan cetak.</p>
      </div>
    </div>

    <?php if ($canEdit): ?>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Laporan EPBM</button>
      </div>
    <?php endif; ?>
  </fieldset>
</form>

<?= $this->endSection() ?>
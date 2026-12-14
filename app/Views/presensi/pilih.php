<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Presensi &amp; Nilai</h1>
    <p>Input kehadiran per pertemuan dan nilai mentah per jenis penilaian untuk satu kelas.</p>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="get" action="">
      <div class="field-group">
        <label class="field-label" for="kelas">Pilih Kelas</label>
        <select name="kelas" id="kelas" class="field-select" data-goto="<?= site_url('presensi') ?>/">
          <option value="">— pilih kelas —</option>
          <?php foreach ($kelasAll as $k): $m = $mkById[$k['mk_id']] ?? null; ?>
            <option value="<?= $k['id'] ?>"><?= esc(($m['kode'] ?? '') . ' — ' . ($m['nama'] ?? '') . ' — ' . $k['label'] . ' (' . $k['tahun_akademik'] . ')') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
</div>
<?php if (empty($kelasAll)): ?>
<div class="card">
  <div class="card-body">
    <div class="empty-state">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      <p>Belum ada kelas yang Anda ampu.</p>
    </div>
  </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
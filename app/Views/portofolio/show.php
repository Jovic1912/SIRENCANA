<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $narasi   = \App\Controllers\PortofolioController::NARASI;
  $tautan   = \App\Controllers\PortofolioController::TAUTAN;
  $realisasi = $portofolio['realisasi_tatap_muka'] ?? null;
?>

<div class="pagehead">
  <div>
    <a class="btn btn-sm btn-ghost" href="<?= site_url('portofolio') ?>">← Pilih kelas lain</a>
    <h1 style="margin-top:var(--space-4)"><?= esc(($mk['kode'] ?? '') . ' — ' . ($mk['nama'] ?? 'Mata kuliah tidak ditemukan')) ?> — Kelas <?= esc($kelas['label']) ?></h1>
    <p><?= esc(gabung_teks([$kelas['semester'], $kelas['tahun_akademik']])) ?> · <?= $jumlahPeserta ?> peserta · RPS: <?= $rps ? status_badge($rps['status']) : '—' ?></p>
  </div>
  <div>
    <a class="btn btn-sm btn-primary" target="_blank" href="<?= site_url('laporan/portofolio/' . $kelas['id']) ?>">Cetak Portofolio (format UMRAH)</a>
  </div>
</div>

<form method="post" action="<?= site_url('portofolio/' . $kelas['id'] . '/narasi') ?>">
  <?= csrf_field() ?>
  <fieldset <?= $canWrite ? '' : 'disabled' ?> style="border:0;padding:0;margin:0">

  <div class="grid-2-col">
    <div>
      <div class="card">
        <div class="card-header">
          <h2>Daftar Kelengkapan Portofolio</h2>
        </div>
        <div class="card-body">
          <p class="form-hint">Centang otomatis ditebak dari data sistem sampai Anda menyimpannya sendiri.</p>
          <div class="checklist">
            <?php foreach (kelengkapan_portofolio() as $k => $label): ?>
              <label class="check-line">
                <input type="checkbox" name="kelengkapan[<?= $k ?>]" value="1" <?= ! empty($kelengkapan[$k]) ? 'checked' : '' ?>> <?= esc($label) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h2>Tautan Dokumen &amp; Realisasi</h2>
        </div>
        <div class="card-body">
          <?php foreach ($tautan as $k => $label): ?>
            <div class="field-group">
              <label class="field-label"><?= esc($label) ?></label>
              <input type="url" name="<?= $k ?>" class="field-input" placeholder="https://..." value="<?= esc($portofolio[$k] ?? '') ?>">
            </div>
          <?php endforeach; ?>
          <div class="field-group">
            <label class="field-label" for="realisasi_tatap_muka">Realisasi tatap muka dosen (kali)</label>
            <input type="number" id="realisasi_tatap_muka" min="0" max="99" name="realisasi_tatap_muka" class="field-input" value="<?= esc($realisasi ?? '') ?>" placeholder="<?= $terlaksana ?>">
            <p class="form-hint">Kosongkan untuk memakai jumlah pertemuan yang tercatat di presensi (<?= $terlaksana ?> dari <?= (int) ($kelas['jumlah_pertemuan'] ?? 16) ?>).</p>
          </div>
        </div>
      </div>
    </div>

    <div>
      <div class="card">
        <div class="card-header">
          <h2>Narasi Portofolio Mata Kuliah</h2>
        </div>
        <div class="card-body">
          <?php foreach ($narasi as $k => [$label, $ph]): ?>
            <div class="field-group">
              <label class="field-label"><?= esc($label) ?></label>
              <textarea name="<?= $k ?>" class="field-textarea" rows="4" placeholder="<?= esc($ph) ?>"><?= esc($portofolio[$k] ?? '') ?></textarea>
            </div>
          <?php endforeach; ?>
          <p class="form-hint">Bagian 9 (Distribusi Nilai) dan 10 (Kesimpulan ketercapaian) dihitung otomatis dari nilai mahasiswa.</p>
        </div>
      </div>
    </div>
  </div>

  <?php if ($canWrite): ?>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Portofolio</button>
    </div>
  <?php else: ?>
    <p class="form-hint" style="margin-bottom:var(--space-4)">Anda hanya dapat melihat portofolio ini.</p>
  <?php endif; ?>
  </fieldset>
</form>

<?= view('capaian/_body', ['rows' => $rows, 'cpmkList' => $cpmkList, 'summary' => $summary]) ?>

<?= $this->endSection() ?>
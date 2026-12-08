<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>
<h1>Verifikasi Dokumen</h1>
<div class="sub">SIRENCANA · Kode <span class="mono"><?= esc($kode) ?></span></div>

<?php if (! $rps): ?>
  <div class="alert error">Kode verifikasi tidak dikenal. Dokumen ini tidak tercatat sebagai dokumen bertanda tangan digital di SIRENCANA.</div>
<?php else: ?>
  <div class="alert success">Dokumen tercatat dan asli.</div>
  <dl class="kv">
    <dt>Dokumen</dt><dd>Rencana Pembelajaran Semester (RPS)</dd>
    <dt>Mata Kuliah</dt><dd><?= esc(($mk['kode'] ?? '') . ' — ' . ($mk['nama'] ?? '')) ?></dd>
    <dt>Program Studi</dt><dd><?= esc($prodi['nama'] ?? '—') ?></dd>
    <dt>Tahun Akademik</dt><dd><?= esc($rps['tahun_akademik']) ?></dd>
    <dt>Pengembang</dt><dd><?= esc($pengembang) ?></dd>
    <dt>Verifikasi GKM</dt><dd><?= $rps['verif_gkm_at'] ? esc($rps['verif_gkm_oleh'] . ', ' . tanggal_id($rps['verif_gkm_at'])) : '—' ?></dd>
    <dt>Verifikasi GPM</dt><dd><?= $rps['verif_gpm_at'] ? esc($rps['verif_gpm_oleh'] . ', ' . tanggal_id($rps['verif_gpm_at'])) : '—' ?></dd>
    <dt>TTD Dosen</dt><dd><?= $ttdDosen ? esc($ttdDosen . ', ' . date('d-m-Y H:i', strtotime($rps['ttd_dosen_at']))) : 'Belum' ?></dd>
    <dt>TTD Kaprodi</dt><dd><?= $ttdKaprodi ? esc($ttdKaprodi . ', ' . date('d-m-Y H:i', strtotime($rps['ttd_kaprodi_at']))) : 'Belum' ?></dd>
    <dt>Status</dt><dd><?= status_badge($rps['status']) ?></dd>
  </dl>
<?php endif; ?>
<?= $this->endSection() ?>

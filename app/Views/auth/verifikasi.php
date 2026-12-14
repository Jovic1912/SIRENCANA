<?= $this->extend('layout/auth') ?>
<?= $this->section('content') ?>
<h1 style="font-size:var(--text-2xl); margin-bottom:var(--space-1);">Verifikasi Dokumen</h1>
<div class="sub" style="margin-bottom:var(--space-6);">SIRENCANA · Kode <span class="mono"><?= esc($kode) ?></span></div>

<?php if (! $rps): ?>
  <div class="alert alert-error" role="alert">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
    Kode verifikasi tidak dikenal. Dokumen ini tidak tercatat sebagai dokumen bertanda tangan digital di SIRENCANA.
  </div>
<?php else: ?>
  <div class="alert alert-success" role="alert">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
    Dokumen tercatat dan asli.
  </div>
  <dl class="kv" style="display:grid; grid-template-columns:max-content 1fr; gap:var(--space-2) var(--space-4); font-size:var(--text-sm);">
    <dt style="color:var(--color-text-secondary); font-weight:500;">Dokumen</dt><dd style="color:var(--color-text-primary);">Rencana Pembelajaran Semester (RPS)</dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">Mata Kuliah</dt><dd style="color:var(--color-text-primary);"><?= esc(($mk['kode'] ?? '') . ' — ' . ($mk['nama'] ?? '')) ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">Program Studi</dt><dd style="color:var(--color-text-primary);"><?= esc($prodi['nama'] ?? '—') ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">Tahun Akademik</dt><dd style="color:var(--color-text-primary);"><?= esc($rps['tahun_akademik']) ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">Pengembang</dt><dd style="color:var(--color-text-primary);"><?= esc($pengembang) ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">Verifikasi GKM</dt><dd style="color:var(--color-text-primary);"><?= $rps['verif_gkm_at'] ? esc($rps['verif_gkm_oleh'] . ', ' . tanggal_id($rps['verif_gkm_at'])) : '—' ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">Verifikasi GPM</dt><dd style="color:var(--color-text-primary);"><?= $rps['verif_gpm_at'] ? esc($rps['verif_gpm_oleh'] . ', ' . tanggal_id($rps['verif_gpm_at'])) : '—' ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">TTD Dosen</dt><dd style="color:var(--color-text-primary);"><?= $ttdDosen ? esc($ttdDosen . ', ' . date('d-m-Y H:i', strtotime($rps['ttd_dosen_at']))) : 'Belum' ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">TTD Kaprodi</dt><dd style="color:var(--color-text-primary);"><?= $ttdKaprodi ? esc($ttdKaprodi . ', ' . date('d-m-Y H:i', strtotime($rps['ttd_kaprodi_at']))) : 'Belum' ?></dd>
    <dt style="color:var(--color-text-secondary); font-weight:500;">Status</dt><dd><?= status_badge($rps['status']) ?></dd>
  </dl>
<?php endif; ?>
<?= $this->endSection() ?>
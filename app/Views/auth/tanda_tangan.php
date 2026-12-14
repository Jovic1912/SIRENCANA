<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Tanda Tangan Digital</h1>
    <p>Dipakai saat Anda menandatangani RPS. Setiap dokumen menyimpan salinan tanda tangan, waktu penandatanganan, dan kode verifikasi yang dapat dicek keasliannya.</p>
  </div>
</div>

<div class="grid-2-col">
  <div class="card">
    <div class="card-header">
      <h2>Tanda tangan saat ini</h2>
    </div>
    <div class="card-body">
      <?php if ($ttd): ?>
        <div class="ttd-box" style="text-align:center">
          <img src="<?= esc($ttd, 'attr') ?>" alt="Tanda tangan" style="max-width:100%;max-height:140px">
        </div>
        <form method="post" action="<?= site_url('tanda-tangan/hapus') ?>" style="margin-top:var(--space-3)" data-confirm="Hapus tanda tangan digital?">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-sm btn-ghost btn-danger">Hapus tanda tangan</button>
        </form>
      <?php else: ?>
        <div class="empty-state">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path><circle cx="11" cy="11" r="2"></circle></svg>
          <p>Belum ada tanda tangan digital. Buat di panel sebelah.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2>Buat / ganti tanda tangan</h2>
    </div>
    <div class="card-body">
      <form method="post" action="<?= site_url('tanda-tangan') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <p class="form-hint">Gambar langsung dengan mouse/jari pada kotak di bawah:</p>
        <canvas data-signature-pad="ttdData" width="520" height="180" style="width:100%;max-width:520px;height:auto;aspect-ratio:520/180;border:1px solid var(--color-border-medium);border-radius:var(--radius-md);background:#fff;touch-action:none;cursor:crosshair"></canvas>
        <input type="hidden" name="ttd_data" id="ttdData">
        <div class="flex items-center gap-2" style="margin:var(--space-2) 0 var(--space-4)">
          <button type="button" class="btn btn-sm btn-ghost" data-signature-clear>Bersihkan</button>
        </div>
        <div class="field-group">
          <label class="field-label" for="ttd_file">…atau unggah gambar tanda tangan (PNG/JPG, maks. 300 KB, latar putih/transparan)</label>
          <input type="file" id="ttd_file" name="ttd_file" accept="image/png,image/jpeg">
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Tanda Tangan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

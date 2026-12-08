<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead"><div><h1>Tanda Tangan Digital</h1><p>Dipakai saat Anda menandatangani RPS. Setiap dokumen menyimpan salinan tanda tangan, waktu penandatanganan, dan kode verifikasi yang dapat dicek keasliannya.</p></div></div>

<div class="two-col">
  <div class="panel">
    <h2>Tanda tangan saat ini</h2>
    <?php if ($ttd): ?>
      <div style="border:1px dashed var(--line);border-radius:8px;padding:12px;background:#fff;text-align:center">
        <img src="<?= esc($ttd, 'attr') ?>" alt="Tanda tangan" style="max-width:100%;max-height:140px">
      </div>
      <form method="post" action="<?= site_url('tanda-tangan/hapus') ?>" style="margin-top:10px" onsubmit="return confirm('Hapus tanda tangan digital?')">
        <?= csrf_field() ?>
        <button type="submit" class="btn ghost sm">Hapus tanda tangan</button>
      </form>
    <?php else: ?>
      <div class="empty">Belum ada tanda tangan digital. Buat di panel sebelah.</div>
    <?php endif; ?>
  </div>

  <div class="panel">
    <h2>Buat / ganti tanda tangan</h2>
    <form method="post" action="<?= site_url('tanda-tangan') ?>" enctype="multipart/form-data" id="formTtd">
      <?= csrf_field() ?>
      <p class="hint">Gambar langsung dengan mouse/jari pada kotak di bawah:</p>
      <canvas id="padTtd" width="520" height="180" style="width:100%;max-width:520px;height:auto;aspect-ratio:520/180;border:1px solid var(--line);border-radius:8px;background:#fff;touch-action:none;cursor:crosshair"></canvas>
      <input type="hidden" name="ttd_data" id="ttdData">
      <div style="display:flex;gap:8px;margin:8px 0 14px">
        <button type="button" class="btn ghost sm" id="hapusPad">Bersihkan</button>
      </div>
      <div class="field"><label>…atau unggah gambar tanda tangan (PNG/JPG, maks. 300 KB, latar putih/transparan)</label><input type="file" name="ttd_file" accept="image/png,image/jpeg"></div>
      <button type="submit" class="btn">Simpan Tanda Tangan</button>
    </form>
  </div>
</div>

<script>
(function () {
  var c = document.getElementById('padTtd'), ctx = c.getContext('2d'), gambar = false, ada = false;
  ctx.lineWidth = 2.4; ctx.lineCap = 'round'; ctx.lineJoin = 'round'; ctx.strokeStyle = '#0b1f5c';
  function pos(e) { var r = c.getBoundingClientRect(); return [(e.clientX - r.left) * c.width / r.width, (e.clientY - r.top) * c.height / r.height]; }
  c.addEventListener('pointerdown', function (e) { gambar = true; ada = true; c.setPointerCapture(e.pointerId); var p = pos(e); ctx.beginPath(); ctx.moveTo(p[0], p[1]); });
  c.addEventListener('pointermove', function (e) { if (!gambar) return; var p = pos(e); ctx.lineTo(p[0], p[1]); ctx.stroke(); });
  ['pointerup', 'pointerleave', 'pointercancel'].forEach(function (ev) { c.addEventListener(ev, function () { gambar = false; }); });
  document.getElementById('hapusPad').addEventListener('click', function () { ctx.clearRect(0, 0, c.width, c.height); ada = false; });
  document.getElementById('formTtd').addEventListener('submit', function (e) {
    var file = this.querySelector('[name=ttd_file]').files.length;
    if (ada) document.getElementById('ttdData').value = c.toDataURL('image/png');
    if (!ada && !file) { e.preventDefault(); alert('Gambar tanda tangan pada kotak atau unggah file gambar.'); }
  });
})();
</script>

<?= $this->endSection() ?>

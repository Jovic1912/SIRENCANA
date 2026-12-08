<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead"><div><h1>Kurikulum &amp; CPMK</h1><p>CPL, CPMK, dan Sub-CPMK ditetapkan oleh program studi. RPS dosen mengambil data ini secara otomatis — dosen tidak perlu menulis ulang.</p></div></div>

<?php if (count($prodiList) > 1): ?>
<div class="panel">
  <form method="get" action="<?= site_url('kurikulum') ?>">
    <div class="field"><label>1. Pilih Program Studi</label>
      <select name="prodi" onchange="this.form.submit()">
        <option value="">— pilih program studi —</option>
        <?php foreach ($prodiList as $p): ?>
          <option value="<?= $p['id'] ?>" <?= ($prodi && $prodi['id'] == $p['id']) ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>
</div>
<?php endif; ?>

<?php if (! $prodi): ?>
  <div class="empty">Pilih program studi untuk mengelola CPL dan Mata Kuliah.</div>
<?php else: ?>
<div class="two-col">
  <div>
    <div class="panel">
      <h2>CPL — <?= esc($prodi['nama']) ?></h2>
      <?php if ($canWrite): ?>
      <form method="post" action="<?= site_url('kurikulum/cpl/store') ?>">
<?= csrf_field() ?>
        <input type="hidden" name="prodi_id" value="<?= $prodi['id'] ?>">
        <div class="field-row">
          <div class="field"><label>Kode</label><input type="text" name="kode" placeholder="CPL-1" required></div>
          <div class="field"><label>Deskripsi</label><input type="text" name="deskripsi" placeholder="Rumusan capaian pembelajaran lulusan"></div>
        </div>
        <button type="submit" class="btn">Tambah CPL</button>
      </form>
      <?php endif; ?>
      <div class="divider"></div>
      <?php if (empty($cplList)): ?>
        <div class="empty">Belum ada CPL.</div>
      <?php else: ?>
        <table><thead><tr><th>Kode</th><th>Deskripsi</th><th></th></tr></thead><tbody>
        <?php foreach ($cplList as $c): ?>
          <tr>
            <td class="mono"><?= esc($c['kode']) ?></td>
            <td><?= esc($c['deskripsi']) ?></td>
            <td><?php if ($canWrite): ?><?= delete_form(site_url('kurikulum/cpl/delete/' . $c['id']), 'Hapus', 'Hapus CPL ini?') ?><?php endif; ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody></table>
      <?php endif; ?>
    </div>

    <div class="panel">
      <h2>Mata Kuliah — <?= esc($prodi['nama']) ?></h2>
      <p class="hint">Mata kuliah baru ditambahkan Admin Prodi di menu <strong>Mata Kuliah</strong>. Pilih salah satu untuk mengelola CPMK-nya.</p>
      <?php if (empty($mkList)): ?>
        <div class="empty">Belum ada mata kuliah pada prodi ini.</div>
      <?php else: ?>
        <table><thead><tr><th>Kode</th><th>Nama</th><th>Sifat</th><th class="num">SKS</th><th>Smt</th><th class="num">CPMK</th></tr></thead><tbody>
        <?php foreach ($mkList as $m): ?>
          <tr>
            <td class="mono"><?= esc($m['kode']) ?></td>
            <td><a class="link" href="<?= site_url('kurikulum') ?>?prodi=<?= $prodi['id'] ?>&mk=<?= $m['id'] ?>"><?= esc($m['nama']) ?></a></td>
            <td><?= esc($m['sifat_mk']) ?></td>
            <td class="num"><?= $m['sks'] ?></td>
            <td><?= esc($m['semester']) ?></td>
            <td class="num"><?= $cpmkCountByMk[$m['id']] ?? 0 ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody></table>
      <?php endif; ?>
    </div>
  </div>

  <div>
    <?php if (! $mk): ?>
      <div class="panel"><div class="empty">Pilih mata kuliah di sebelah kiri untuk mengelola CPMK.</div></div>
    <?php else: ?>
      <div class="panel">
        <h2>CPMK — <?= esc($mk['kode']) ?> <?= esc($mk['nama']) ?></h2>
        <?php if ($canWrite): ?>
        <form method="post" action="<?= site_url('kurikulum/cpmk/store') ?>">
<?= csrf_field() ?>
          <input type="hidden" name="mk_id" value="<?= $mk['id'] ?>">
          <input type="hidden" name="prodi_id" value="<?= $prodi['id'] ?>">
          <div class="field-row">
            <div class="field"><label>Kode</label><input type="text" name="kode" placeholder="CPMK-1" required></div>
            <div class="field"><label>Deskripsi</label><input type="text" name="deskripsi" placeholder="Rumusan capaian pembelajaran mata kuliah"></div>
          </div>
          <button type="submit" class="btn">Tambah CPMK</button>
        </form>
        <?php endif; ?>
        <div class="divider"></div>
        <?php if (empty($cpmkList)): ?>
          <div class="empty">Belum ada CPMK.</div>
        <?php else: ?>
          <?php foreach ($cpmkList as $cp): ?>
            <div id="cpmk-<?= $cp['id'] ?>" style="margin-bottom:14px;padding-bottom:12px;border-bottom:1px solid var(--line)">
              <div style="display:flex;justify-content:space-between;gap:10px">
                <div><span class="mono" style="font-weight:600"><?= esc($cp['kode']) ?></span> — <?= esc($cp['deskripsi']) ?></div>
                <?php if ($canWrite): ?><?= delete_form(site_url('kurikulum/cpmk/delete/' . $cp['id']), 'Hapus', 'Hapus CPMK ini beserta Sub-CPMK-nya?') ?><?php endif; ?>
              </div>

              <div class="hint" style="margin-top:8px">Sub-CPMK (turunan <?= esc($cp['kode']) ?>):</div>
              <?php $subs = $subByCpmk[$cp['id']] ?? []; ?>
              <?php if ($subs): ?>
                <table><tbody>
                <?php foreach ($subs as $sb): ?>
                  <tr>
                    <td style="width:110px" class="mono"><?= esc($sb['kode']) ?></td>
                    <td><?= esc($sb['deskripsi']) ?></td>
                    <td style="width:60px"><?php if ($canWrite): ?><?= delete_form(site_url('kurikulum/sub-cpmk/delete/' . $sb['id']), 'Hapus', 'Hapus Sub-CPMK ini?') ?><?php endif; ?></td>
                  </tr>
                <?php endforeach; ?>
                </tbody></table>
              <?php else: ?>
                <p class="muted small">Belum ada Sub-CPMK.</p>
              <?php endif; ?>
              <?php if ($canWrite): ?>
                <form method="post" action="<?= site_url('kurikulum/sub-cpmk/store') ?>" style="display:flex;gap:6px;align-items:center;margin:6px 0 10px">
                  <?= csrf_field() ?>
                  <input type="hidden" name="cpmk_id" value="<?= $cp['id'] ?>">
                  <input type="text" name="kode" placeholder="Sub-CPMK <?= count($subs) + 1 ?>" style="width:130px" required>
                  <input type="text" name="deskripsi" placeholder="Kemampuan akhir yang diharapkan">
                  <button type="submit" class="btn ghost sm">Tambah</button>
                </form>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="panel" id="relasi">
        <h2>Relasi CPMK – CPL</h2>
        <p class="hint">CPMK dan CPL berdiri sendiri: nomor yang sama tidak berarti terkait. Centang CPL yang terkait dengan tiap CPMK; bobot (%) dicantumkan pada Silabus dan RPS.</p>
        <?php if (empty($cpmkList) || empty($cplList)): ?>
          <div class="empty">Tambahkan CPMK dan CPL terlebih dahulu.</div>
        <?php else: ?>
        <form method="post" action="<?= site_url('kurikulum/relasi') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="mk_id" value="<?= $mk['id'] ?>">
          <div class="tbl-wrap"><table>
            <thead><tr><th>CPMK</th><?php foreach ($cplList as $c): ?><th title="<?= esc($c['deskripsi'], 'attr') ?>"><?= esc($c['kode']) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php foreach ($cpmkList as $cp): ?>
              <tr>
                <td class="mono" title="<?= esc($cp['deskripsi'], 'attr') ?>"><?= esc($cp['kode']) ?></td>
                <?php foreach ($cplList as $c):
                    $terkait = isset($bobotCplByCpmk[$cp['id']][$c['id']]);
                    $n = 'relasi[' . $cp['id'] . '][' . $c['id'] . ']'; ?>
                  <td class="relasi-sel">
                    <input type="checkbox" name="<?= $n ?>[terkait]" value="1" <?= $terkait ? 'checked' : '' ?> aria-label="<?= esc($cp['kode'] . ' terkait ' . $c['kode'], 'attr') ?>">
                    <input class="matrix-input" type="number" min="0" max="100" step="0.01" name="<?= $n ?>[bobot]" placeholder="%" value="<?= $terkait && (float) $bobotCplByCpmk[$cp['id']][$c['id']] > 0 ? (float) $bobotCplByCpmk[$cp['id']][$c['id']] : '' ?>" <?= $terkait ? '' : 'disabled' ?> aria-label="Bobot <?= esc($cp['kode'] . ' ke ' . $c['kode'], 'attr') ?> (%)">
                  </td>
                <?php endforeach; ?>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table></div>
          <button type="submit" class="btn sm" style="margin-top:10px">Simpan Relasi</button>
        </form>
        <script>
        document.querySelectorAll('.relasi-sel input[type=checkbox]').forEach(function (cb) {
          cb.addEventListener('change', function () {
            var bobot = cb.parentNode.querySelector('.matrix-input');
            bobot.disabled = !cb.checked;
            if (cb.checked) bobot.focus(); else bobot.value = '';
          });
        });
        </script>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

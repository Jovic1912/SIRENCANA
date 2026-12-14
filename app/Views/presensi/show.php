<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <a class="btn btn-sm btn-ghost" href="<?= site_url('presensi') ?>">← Pilih kelas lain</a>
    <h1 style="margin-top:var(--space-4)"><?= esc(($mk['kode'] ?? '') . ' — ' . ($mk['nama'] ?? '')) ?> — Kelas <?= esc($kelas['label']) ?></h1>
  </div>
</div>

<?php if (empty($peserta)): ?>
<div class="card">
  <div class="card-body">
    <div class="empty-state">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      <p>Kelas ini belum memiliki peserta. Tambahkan peserta di menu Kelas.</p>
    </div>
  </div>
</div>
<?php else: ?>

<div class="tabs">
  <a class="tab-btn<?= $mode==='presensi' ? ' active' : '' ?>" href="?mode=presensi&minggu=<?= $minggu ?>">Presensi</a>
  <a class="tab-btn<?= $mode==='nilai' ? ' active' : '' ?>" href="?mode=nilai">Nilai</a>
</div>

<?php if ($mode === 'presensi'): ?>
<div class="card">
  <div class="card-body">
    <form method="get" action="" style="max-width:260px;margin-bottom:var(--space-4)">
      <input type="hidden" name="mode" value="presensi">
      <div class="field-group">
        <label class="field-label" for="minggu">Pertemuan ke-</label>
        <select name="minggu" id="minggu" class="field-select" data-autosubmit>
          <?php for ($m = 1; $m <= ($kelas['jumlah_pertemuan'] ?? 16); $m++): ?>
            <option value="<?= $m ?>" <?= $minggu == $m ? 'selected' : '' ?>>Pertemuan <?= $m ?><?= $m===8?' (UTS)':'' ?><?= $m===16?' (UAS)':'' ?></option>
          <?php endfor; ?>
        </select>
      </div>
    </form>
    <?php if (! $canWrite): ?>
      <div class="alert alert-info"><span class="sr-only">Info</span>Anda hanya dapat melihat presensi kelas ini.</div>
    <?php endif; ?>
    <?php if ($canWrite): ?>
    <form method="post" action="<?= site_url('presensi/' . $kelas['id'] . '/simpan') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="minggu" value="<?= $minggu ?>">
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>NIM</th>
              <th>Nama</th>
              <th style="width:220px">Status</th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($peserta as $p): $m = $mhsById[$p['mahasiswa_id']] ?? null; $st = $presensiMinggu[$p['id']] ?? ''; ?>
            <tr>
              <td class="mono"><?= esc($m['nim'] ?? '—') ?></td>
              <td><?= esc($m['nama'] ?? '—') ?></td>
              <td>
                <select name="status[<?= $p['id'] ?>]" class="field-select">
                  <option value="" <?= $st===''?'selected':'' ?>>— belum diisi —</option>
                  <option value="H" <?= $st==='H'?'selected':'' ?>>Hadir</option>
                  <option value="I" <?= $st==='I'?'selected':'' ?>>Izin</option>
                  <option value="S" <?= $st==='S'?'selected':'' ?>>Sakit</option>
                  <option value="A" <?= $st==='A'?'selected':'' ?>>Tanpa Keterangan (TK)</option>
                </select>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-sm btn-primary" data-loading-text="Menyimpan...">Simpan Presensi Pertemuan <?= $minggu ?></button>
      </div>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php else: ?>
<div class="card">
  <div class="card-body">
    <p class="form-hint">Setiap jenis penilaian diisi <strong>per CPMK</strong> sesuai Matriks Penilaian RPS (mis. UTS → CPMK-1, CPMK-2). Nilai jenis penilaian dan capaian tiap CPMK dihitung otomatis. Jenis penilaian yang belum dipetakan ke CPMK diisi satu nilai utuh.</p>
    <?php if (! $canWrite): ?>
      <div class="alert alert-info"><span class="sr-only">Info</span>Anda hanya dapat melihat nilai kelas ini.</div>
    <?php endif; ?>
    <?php if ($canWrite): ?>
    <form method="post" action="<?= site_url('presensi/' . $kelas['id'] . '/nilai') ?>">
      <?= csrf_field() ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr><th rowspan="2">NIM</th><th rowspan="2">Nama</th>
              <?php foreach ($jenisPenilaian as $j): $kol = $sel[$j['id']] ?? []; ?>
                <th class="num" colspan="<?= max(1, count($kol)) ?>" <?= $kol ? '' : 'rowspan="2"' ?> style="text-align:center"><?= esc($j['nama']) ?> (<?= $j['bobot'] ?>%)</th>
              <?php endforeach; ?>
            </tr>
            <tr>
              <?php foreach ($jenisPenilaian as $j): foreach ($sel[$j['id']] ?? [] as $cid => $b): ?>
                <th class="num small" title="Bobot <?= $b ?>%"><?= esc($cpmkById[$cid]['kode'] ?? 'CPMK') ?></th>
              <?php endforeach; endforeach; ?>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($peserta as $p): $m = $mhsById[$p['mahasiswa_id']] ?? null; $rec = $nilaiPeserta[$p['id']]; ?>
            <tr>
              <td class="mono"><?= esc($m['nim'] ?? '—') ?></td>
              <td><?= esc($m['nama'] ?? '—') ?></td>
              <?php foreach ($jenisPenilaian as $j): $kol = $sel[$j['id']] ?? [0 => 0]; ?>
                <?php foreach ($kol as $cid => $b): $val = $cid ? ($rec['byCell'][$j['id']][$cid] ?? $rec['legacy'][$j['id']] ?? '') : ($rec['legacy'][$j['id']] ?? ''); ?>
                  <td class="num"><input class="matrix-input field-input" type="number" min="0" max="100" step="0.01" name="nilai[<?= $p['id'] ?>][<?= $j['id'] ?>][<?= $cid ?>]" value="<?= $val ?>"></td>
                <?php endforeach; ?>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="form-actions">
        <button type="submit" class="btn btn-sm btn-primary" data-loading-text="Menyimpan...">Simpan Nilai</button>
      </div>
    </form>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
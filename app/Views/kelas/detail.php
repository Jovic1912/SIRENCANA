<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
    $namaMk    = $mk['nama'] ?? 'Mata kuliah tidak ditemukan';
    $kodeMk    = $mk['kode'] ?? '';
    $sudahTtd  = ! empty($kontrak['ttd']);
    $isiAtau   = fn ($v) => trim((string) $v) !== '' ? esc($v) : '<span class="muted">Belum diisi</span>';
?>

<div class="pagehead">
  <div>
    <a class="btn btn-sm btn-ghost" href="<?= site_url('kelas') ?>">← Kembali ke daftar kelas</a>
    <h1 style="margin-top:var(--space-4)">
      <?php if ($kodeMk !== ''): ?><span class="mono muted"><?= esc($kodeMk) ?></span> <?php endif; ?>
      <?= esc($namaMk) ?> — Kelas <?= esc($kelas['label']) ?>
    </h1>
    <p>
      <?= esc(gabung_teks([$kelas['semester'], $kelas['tahun_akademik']])) ?>
      · Pengampu: <?= esc(implode(', ', $dosenNama) ?: '—') ?>
    </p>
  </div>
  <div style="display:flex;gap:var(--space-2);flex-wrap:wrap">
    <?php if (\App\Libraries\Access::can('laporan')): ?>
    <a class="btn btn-sm btn-ghost" target="_blank" href="<?= site_url('laporan/kontrak/' . $kelas['id']) ?>">Cetak Kontrak Kuliah</a>
    <a class="btn btn-sm btn-ghost" target="_blank" href="<?= site_url('laporan/portofolio/' . $kelas['id']) ?>">Cetak Portofolio</a>
    <?php endif; ?>
  </div>
</div>

<div class="grid-2-col">
  <div>
    <div class="card">
      <div class="card-header">
        <h2>
          Kontrak Kuliah
          <?= $sudahTtd
              ? '<span class="badge badge-success">Disepakati</span>'
              : '<span class="badge badge-neutral">Belum disepakati</span>' ?>
        </h2>
      </div>
      <div class="card-body">
        <?php if ($canKontrak): ?>
          <form method="post" action="<?= site_url('kelas/' . $kelas['id'] . '/kontrak') ?>">
            <?= csrf_field() ?>
            <div class="form-grid form-grid-3">
              <div class="field-group">
                <label class="field-label" for="jadwal_ruang">Ruang</label>
                <input type="text" id="jadwal_ruang" name="jadwal_ruang" class="field-input" placeholder="mis. R. 301" value="<?= esc($kontrak['jadwal_ruang'] ?? '') ?>">
              </div>
              <div class="field-group">
                <label class="field-label" for="jadwal_hari">Hari</label>
                <input type="text" id="jadwal_hari" name="jadwal_hari" class="field-input" placeholder="mis. Senin" value="<?= esc($kontrak['jadwal_hari'] ?? '') ?>">
              </div>
              <div class="field-group">
                <label class="field-label" for="jadwal_jam">Jam</label>
                <input type="text" id="jadwal_jam" name="jadwal_jam" class="field-input" placeholder="mis. 08.00–10.30" value="<?= esc($kontrak['jadwal_jam'] ?? '') ?>">
              </div>
            </div>
            <div class="field-group">
              <label class="field-label" for="koordinator_kelas">Koordinator Kelas (perwakilan mahasiswa yang menandatangani)</label>
              <input type="text" id="koordinator_kelas" name="koordinator_kelas" class="field-input" list="daftar-peserta" placeholder="Ketik atau pilih nama peserta" value="<?= esc($kontrak['koordinator_kelas'] ?? '') ?>">
              <datalist id="daftar-peserta">
                <?php foreach ($peserta as $p): $m = $mhsById[$p['mahasiswa_id']] ?? null; if (! $m) continue; ?>
                  <option value="<?= esc($m['nama']) ?>"><?= esc($m['nim']) ?></option>
                <?php endforeach; ?>
              </datalist>
            </div>
            <div class="field-group">
              <label class="field-label" for="klausa">Klausa &amp; Tata Tertib Tambahan</label>
              <textarea id="klausa" name="klausa" class="field-textarea" rows="8" placeholder="Tuliskan kesepakatan tambahan, satu poin per baris."><?= esc($kontrak['klausa'] ?? '') ?></textarea>
              <p class="form-hint">16 poin tata tertib standar, hak &amp; kewajiban dosen, tabel nilai, dan bobot penilaian dari RPS otomatis dicantumkan pada dokumen kontrak. Isi di sini hanya kesepakatan tambahan.</p>
            </div>
            <div class="form-actions">
              <label class="check-line">
                <input type="checkbox" name="ttd" value="1" <?= $sudahTtd ? 'checked' : '' ?>> Disepakati &amp; ditandatangani oleh dosen dan perwakilan mahasiswa
              </label>
              <?php if ($sudahTtd && ! empty($kontrak['tgl_ttd'])): ?>
                <p class="form-hint">Ditandatangani pada <?= esc(tanggal_id($kontrak['tgl_ttd'])) ?></p>
              <?php endif; ?>
              <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Simpan Kontrak</button>
            </div>
          </form>
        <?php else: ?>
          <dl class="kv">
            <dt>Ruang</dt><dd><?= $isiAtau($kontrak['jadwal_ruang'] ?? '') ?></dd>
            <dt>Hari</dt><dd><?= $isiAtau($kontrak['jadwal_hari'] ?? '') ?></dd>
            <dt>Jam</dt><dd><?= $isiAtau($kontrak['jadwal_jam'] ?? '') ?></dd>
            <dt>Koordinator Kelas</dt><dd><?= $isiAtau($kontrak['koordinator_kelas'] ?? '') ?></dd>
            <dt>Klausa</dt>
            <dd class="prewrap"><?= $isiAtau($kontrak['klausa'] ?? '') ?></dd>
            <?php if ($sudahTtd && ! empty($kontrak['tgl_ttd'])): ?>
              <dt>Ditandatangani</dt><dd><?= esc(tanggal_id($kontrak['tgl_ttd'])) ?></dd>
            <?php endif; ?>
          </dl>
          <p class="form-hint">Anda hanya dapat melihat kontrak kelas ini.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div>
    <div class="card">
      <div class="card-header">
        <h2>Peserta Kelas <span class="muted">(<?= count($peserta) ?> mahasiswa)</span></h2>
      </div>
      <div class="card-body">
        <?php if ($canPeserta): ?>
          <form method="post" action="<?= site_url('kelas/' . $kelas['id'] . '/peserta/add') ?>">
            <?= csrf_field() ?>
            <div class="form-grid form-grid-2" style="align-items:end">
              <div class="field-group">
                <label class="field-label" for="mahasiswa_id">Tambah Peserta</label>
                <select name="mahasiswa_id" id="mahasiswa_id" class="field-select" <?= empty($eligibleMhs) ? 'disabled' : '' ?>>
                  <?php if (empty($eligibleMhs)): ?>
                    <option value="">Tidak ada kandidat tersedia</option>
                  <?php endif; ?>
                  <?php foreach ($eligibleMhs as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= esc($m['nim'] . ' — ' . $m['nama']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="field-group">
                <button type="submit" class="btn btn-sm btn-primary" style="width:100%" <?= empty($eligibleMhs) ? 'disabled' : '' ?>>+ Tambah</button>
              </div>
            </div>
          </form>
        <?php endif; ?>

        <?php if (empty($peserta)): ?>
          <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <p>Belum ada peserta di kelas ini.</p>
          </div>
        <?php else: ?>
          <div class="table-wrapper" style="max-height:400px; overflow-y:auto">
            <table class="table">
              <thead>
                <tr>
                  <th class="num">No</th>
                  <th>NIM</th>
                  <th>Nama</th>
                  <?php if ($canPeserta): ?><th></th><?php endif; ?>
                </tr>
              </thead>
              <tbody class="stagger-children">
              <?php foreach ($peserta as $i => $p): $m = $mhsById[$p['mahasiswa_id']] ?? null; ?>
                <tr>
                  <td class="num"><?= $i + 1 ?></td>
                  <td class="mono"><?= esc($m['nim'] ?? '—') ?></td>
                  <td><?= esc($m['nama'] ?? '—') ?></td>
                  <?php if ($canPeserta): ?>
                    <td><?= delete_form(site_url('kelas/' . $kelas['id'] . '/peserta/delete/' . $p['id']), 'Keluarkan', 'Keluarkan peserta ini?') ?></td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
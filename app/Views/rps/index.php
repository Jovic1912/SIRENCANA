<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1><?= esc($judul) ?></h1>
    <p><?= esc($keterangan) ?></p>
  </div>
</div>

<?php if ($canCreate): ?>
  <?php if (has_role('kaprodi')): ?>
    <details class="rencana">
      <summary><strong>Susun RPS mata kuliah yang saya ampu</strong></summary>
  <?php endif; ?>
  <div class="card">
    <div class="card-header">
      <h2>Susun RPS Baru</h2>
    </div>
    <div class="card-body">
      <form method="post" action="<?= site_url('rps/store') ?>">
        <?= csrf_field() ?>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="mk_id">Mata Kuliah</label>
            <select name="mk_id" id="mk_id" class="field-select" required>
              <?php if (empty($mkList)): ?>
                <option value="">Belum ada MK — hubungi Admin Prodi</option>
              <?php else: ?>
                <?php foreach ($mkList as $m): ?>
                  <option value="<?= $m['id'] ?>"><?= esc($m['kode'] . ' — ' . $m['nama']) ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>
          <div class="field-group">
            <label class="field-label" for="tahun_akademik">Tahun Akademik</label>
            <input type="text" id="tahun_akademik" name="tahun_akademik" class="field-input" placeholder="2026/2027 Ganjil" required>
          </div>
        </div>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="pengembang_id">Pengembang RPS (Dosen)</label>
            <input type="text" id="pengembang_id" class="field-input" value="<?= esc($myDosen['nama'] ?? 'Akun belum ditautkan ke data dosen') ?>" disabled>
          </div>
          <div class="field-group">
            <label class="field-label" for="koor_prodi_id">Koordinator Program Studi</label>
            <select name="koor_prodi_id" id="koor_prodi_id" class="field-select">
              <?php foreach ($koorList as $d): ?>
                <option value="<?= $d['id'] ?>"><?= esc($d['nama']) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if ($koorFallback): ?>
              <p class="form-hint">Belum ada akun Kaprodi; menampilkan semua dosen.</p>
            <?php endif; ?>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" data-loading-text="Membuat...">Buat Draf RPS</button>
        </div>
        <p class="form-hint">CPL, CPMK, dan Sub-CPMK diambil otomatis dari Kurikulum prodi untuk mata kuliah terpilih.</p>
      </form>
    </div>
  </div>
  <?php if (has_role('kaprodi')): ?></details><?php endif; ?>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2>Daftar RPS</h2>
  </div>
  <div class="card-body">
    <?php if (empty($rpsAll)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        <p>Belum ada RPS disusun.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Mata Kuliah</th>
              <th>Tahun Akademik</th>
              <th>Pengembang</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($rpsAll as $r): $m = $mkById[$r['mk_id']] ?? null; ?>
            <tr>
              <td><?= esc(($m['kode'] ?? '—') . ' — ' . ($m['nama'] ?? '—')) ?></td>
              <td><?= esc($r['tahun_akademik']) ?></td>
              <td><?= esc($dosenById[$r['pengembang_id']]['nama'] ?? '—') ?></td>
              <td>
                <?= status_badge($r['status']) ?>
                <?= in_array($r['id'], $perluAksi) ? '<span class="badge badge-warning">Perlu tindakan Anda</span>' : '' ?>
              </td>
              <td><a class="btn btn-sm btn-ghost" href="<?= site_url('rps/' . $r['id']) ?>">Buka</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
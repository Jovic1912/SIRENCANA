<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Dosen</h1>
    <p>Data induk dosen — dipakai sebagai pengembang RPS, koordinator prodi, dan pengampu kelas.</p>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Tambah Dosen</h2>
  </div>
  <div class="card-body">
    <?php if ($canWrite): ?>
      <form method="post" action="<?= site_url('dosen/store') ?>">
        <?= csrf_field() ?>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="nama">Nama Dosen</label>
            <input type="text" id="nama" name="nama" class="field-input" placeholder="mis. Dr. Ahmad Fauzi, S.Kom., M.T." required>
          </div>
          <div class="field-group">
            <label class="field-label" for="nidn">NIDN</label>
            <input type="text" id="nidn" name="nidn" class="field-input" placeholder="mis. 1012039001">
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" data-loading-text="Menambah...">Tambah Dosen</button>
        </div>
      </form>
    <?php else: ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada dosen.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Daftar Dosen</h2>
  </div>
  <div class="card-body">
    <?php if (empty($dosen)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada dosen.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>NIDN</th>
              <th>Prodi</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($dosen as $d): ?>
            <tr>
              <td><?= esc($d['nama']) ?></td>
              <td class="mono"><?= esc($d['nidn']) ?></td>
              <td><?= esc($prodiById[$d['prodi_id']]['nama'] ?? '—') ?></td>
              <td style="white-space:nowrap">
                <?php if ($canWrite && (int) $d['prodi_id'] === \App\Libraries\Access::prodiId()): ?>
                  <form method="post" action="<?= site_url('dosen/delete/' . $d['id']) ?>" style="display:inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-ghost btn-danger" data-confirm="Hapus dosen ini?">Hapus</button>
                  </form>
                <?php else: ?>
                  <span class="muted">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
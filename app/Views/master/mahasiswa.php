<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Mahasiswa</h1>
    <p>Data induk mahasiswa — dipakai sebagai peserta kelas.</p>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Tambah Mahasiswa</h2>
  </div>
  <div class="card-body">
    <?php if ($canWrite): ?>
      <form method="post" action="<?= site_url('mahasiswa/store') ?>">
        <?= csrf_field() ?>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="nim">NIM</label>
            <input type="text" id="nim" name="nim" class="field-input" placeholder="mis. 2301020030" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="nama">Nama</label>
            <input type="text" id="nama" name="nama" class="field-input" placeholder="Nama lengkap" required>
          </div>
          <div class="field-group" style="grid-column:span 2;">
            <label class="field-label" for="prodi_id">Program Studi</label>
            <select name="prodi_id" id="prodi_id" class="field-select" required>
              <option value="">— pilih prodi —</option>
              <?php foreach ($prodiList as $p): ?>
                <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Tambah Mahasiswa</button>
        </div>
      </form>
    <?php else: ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada mahasiswa.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Daftar Mahasiswa</h2>
  </div>
  <div class="card-body">
    <?php if (empty($mahasiswa)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada mahasiswa.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>NIM</th>
              <th>Nama</th>
              <th>Prodi</th>
              <th class="num">Aksi</th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($mahasiswa as $m): ?>
            <tr>
              <td class="mono"><?= esc($m['nim']) ?></td>
              <td><?= esc($m['nama']) ?></td>
              <td><?= esc($prodiById[$m['prodi_id']]['nama'] ?? '—') ?></td>
              <td style="white-space:nowrap">
                <?php if ($canWrite && (int) $m['prodi_id'] === \App\Libraries\Access::prodiId()): ?>
                  <form method="post" action="<?= site_url('mahasiswa/delete/' . $m['id']) ?>" style="display:inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-ghost btn-danger" data-confirm="Hapus mahasiswa ini?">Hapus</button>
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
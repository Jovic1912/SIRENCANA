<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<?php
  $opsiJurusan = static function (array $jurusanList, array $fakultasById, $terpilih = null): string {
      $html = '';
      foreach ($jurusanList as $j) {
          $fak = $fakultasById[$j['fakultas_id']] ?? null;
          $html .= '<option value="' . $j['id'] . '"' . ((int) $terpilih === (int) $j['id'] ? ' selected' : '') . '>'
              . esc($j['nama'] . ' — ' . ($fak['kode'] ?: ($fak['nama'] ?? ''))) . '</option>';
      }
      return $html;
  };
?>

<div class="pagehead">
  <div>
    <h1>Program Studi</h1>
    <p>Program studi menginduk ke jurusan dan fakultas (dikelola di menu Fakultas &amp; Jurusan).</p>
  </div>
</div>

<?php if ($canWrite): ?>
<div class="card">
  <div class="card-header">
    <h2>Tambah Program Studi</h2>
  </div>
  <div class="card-body">
    <?php if (empty($jurusanList)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada jurusan. Tambahkan dulu di menu <a class="link" href="<?= site_url('fakultas') ?>">Fakultas &amp; Jurusan</a>.</p>
      </div>
    <?php else: ?>
      <form method="post" action="<?= site_url('prodi/store') ?>">
        <?= csrf_field() ?>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="nama">Nama Program Studi</label>
            <input type="text" id="nama" name="nama" class="field-input" placeholder="mis. Informatika" required>
          </div>
          <div class="field-group">
            <label class="field-label" for="jurusan_id">Jurusan — Fakultas</label>
            <select name="jurusan_id" id="jurusan_id" class="field-select" required>
              <option value="">— pilih jurusan —</option>
              <?= $opsiJurusan($jurusanList, $fakultasById) ?>
            </select>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Tambah Program Studi</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2>Daftar Program Studi</h2>
  </div>
  <div class="card-body">
    <?php if (empty($prodi)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Belum ada program studi.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Prodi</th>
              <th>Jurusan</th>
              <th>Fakultas</th>
              <?php if ($canWrite): ?><th style="width:150px"></th><?php endif; ?>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($prodi as $p): ?>
            <tr>
              <?php if ($canWrite): ?>
                <form method="post" action="<?= site_url('prodi/update/' . $p['id']) ?>" style="display:contents;">
                  <?= csrf_field() ?>
                  <td>
                    <input type="text" name="nama" value="<?= esc($p['nama']) ?>" class="field-input" required>
                  </td>
                  <td>
                    <select name="jurusan_id" class="field-select" required>
                      <?php if (! $p['jurusan_id']): ?><option value="">— pilih jurusan —</option><?php endif; ?>
                      <?= $opsiJurusan($jurusanList, $fakultasById, $p['jurusan_id']) ?>
                    </select>
                  </td>
                  <td><?= esc($p['fakultas']) ?></td>
                  <td style="white-space:nowrap">
                    <button type="submit" class="btn btn-sm btn-ghost">Simpan</button>
                    <button type="submit" class="btn btn-sm btn-ghost btn-danger" formaction="<?= site_url('prodi/delete/' . $p['id']) ?>" formnovalidate data-confirm="Hapus program studi ini?">Hapus</button>
                  </td>
                </form>
              <?php else: ?>
                <td><strong><?= esc($p['nama']) ?></strong></td>
                <td><?= esc($p['jurusan']) ?></td>
                <td><?= esc($p['fakultas']) ?></td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
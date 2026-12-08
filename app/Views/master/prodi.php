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

<div class="pagehead"><div><h1>Program Studi</h1><p>Program studi menginduk ke jurusan dan fakultas (dikelola di menu Fakultas &amp; Jurusan).</p></div></div>

<?php if ($canWrite): ?>
<div class="panel">
  <h2>Tambah Program Studi</h2>
  <?php if (empty($jurusanList)): ?>
    <div class="empty">Belum ada jurusan. Tambahkan dulu di menu <a class="link" href="<?= site_url('fakultas') ?>">Fakultas &amp; Jurusan</a>.</div>
  <?php else: ?>
  <form method="post" action="<?= site_url('prodi/store') ?>">
    <?= csrf_field() ?>
    <div class="field-row">
      <div class="field"><label>Nama Program Studi</label><input type="text" name="nama" placeholder="mis. Informatika" required></div>
      <div class="field"><label>Jurusan — Fakultas</label><select name="jurusan_id" required><?= $opsiJurusan($jurusanList, $fakultasById) ?></select></div>
    </div>
    <button type="submit" class="btn">Tambah Program Studi</button>
  </form>
  <?php endif; ?>
</div>
<?php endif; ?>

<div class="panel">
  <h2>Daftar Program Studi</h2>
  <?php if (empty($prodi)): ?>
    <div class="empty">Belum ada program studi.</div>
  <?php else: ?>
    <div class="tbl-wrap"><table>
      <thead><tr><th>Prodi</th><th>Jurusan</th><th>Fakultas</th><?php if ($canWrite): ?><th style="width:150px"></th><?php endif; ?></tr></thead>
      <tbody>
      <?php foreach ($prodi as $p): $form = 'prodi-' . $p['id']; ?>
        <tr>
          <?php if ($canWrite): ?>
            <td><input form="<?= $form ?>" type="text" name="nama" value="<?= esc($p['nama']) ?>" required></td>
            <td><select form="<?= $form ?>" name="jurusan_id" required>
              <?php if (! $p['jurusan_id']): ?><option value="">— pilih jurusan —</option><?php endif; ?>
              <?= $opsiJurusan($jurusanList, $fakultasById, $p['jurusan_id']) ?>
            </select></td>
            <td><?= esc($p['fakultas']) ?></td>
            <td style="white-space:nowrap">
              <form id="<?= $form ?>" method="post" action="<?= site_url('prodi/update/' . $p['id']) ?>" style="display:inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn ghost sm">Simpan</button>
                <button type="submit" class="iconbtn" formaction="<?= site_url('prodi/delete/' . $p['id']) ?>" formnovalidate onclick="return confirm('Hapus program studi ini?')">Hapus</button>
              </form>
            </td>
          <?php else: ?>
            <td><strong><?= esc($p['nama']) ?></strong></td>
            <td><?= esc($p['jurusan']) ?></td>
            <td><?= esc($p['fakultas']) ?></td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

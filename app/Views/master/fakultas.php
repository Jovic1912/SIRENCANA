<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead"><div><h1>Fakultas &amp; Jurusan</h1><p>Data induk struktur akademik. Program studi menginduk ke jurusan; GKM bertugas per jurusan dan GPM per fakultas.</p></div></div>

<div class="two-col">
  <div class="panel">
    <h2>Tambah Fakultas</h2>
    <form method="post" action="<?= site_url('fakultas/store') ?>">
      <?= csrf_field() ?>
      <div class="field-row">
        <div class="field"><label>Nama Fakultas</label><input type="text" name="nama" placeholder="mis. Fakultas Teknik dan Teknologi Kemaritiman" required></div>
        <div class="field" style="max-width:140px"><label>Singkatan</label><input type="text" name="kode" placeholder="FTTK"></div>
      </div>
      <button type="submit" class="btn">Tambah Fakultas</button>
    </form>
  </div>
  <div class="panel">
    <h2>Tambah Jurusan</h2>
    <?php if (empty($fakultas)): ?>
      <div class="empty">Tambahkan fakultas terlebih dahulu.</div>
    <?php else: ?>
    <form method="post" action="<?= site_url('fakultas/jurusan/store') ?>">
      <?= csrf_field() ?>
      <div class="field-row">
        <div class="field"><label>Fakultas</label>
          <select name="fakultas_id" required><?php foreach ($fakultas as $f): ?><option value="<?= $f['id'] ?>"><?= esc($f['nama']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="field"><label>Nama Jurusan</label><input type="text" name="nama" placeholder="mis. Teknik Informatika" required></div>
      </div>
      <button type="submit" class="btn">Tambah Jurusan</button>
    </form>
    <?php endif; ?>
  </div>
</div>

<?php if (empty($fakultas)): ?>
  <div class="empty">Belum ada fakultas.</div>
<?php endif; ?>
<?php foreach ($fakultas as $f): ?>
  <div class="panel">
    <form method="post" action="<?= site_url('fakultas/update/' . $f['id']) ?>" style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap">
      <?= csrf_field() ?>
      <div class="field" style="flex:1;min-width:220px;margin:0"><label>Fakultas</label><input type="text" name="nama" value="<?= esc($f['nama']) ?>" required></div>
      <div class="field" style="width:120px;margin:0"><label>Singkatan</label><input type="text" name="kode" value="<?= esc($f['kode'] ?? '') ?>"></div>
      <button type="submit" class="btn ghost sm">Simpan</button>
      <button type="submit" class="iconbtn" formaction="<?= site_url('fakultas/delete/' . $f['id']) ?>" onclick="return confirm('Hapus fakultas ini?')">Hapus</button>
    </form>
    <div class="divider"></div>
    <?php $daftar = $jurusanByFakultas[$f['id']] ?? []; ?>
    <?php if (! $daftar): ?>
      <div class="empty">Belum ada jurusan.</div>
    <?php else: ?>
      <div class="tbl-wrap"><table>
        <thead><tr><th>Jurusan</th><th style="width:240px">Fakultas induk</th><th class="num" style="width:70px">Prodi</th><th style="width:150px"></th></tr></thead>
        <tbody>
        <?php foreach ($daftar as $j): $form = 'jur-' . $j['id']; ?>
          <tr>
            <td><input form="<?= $form ?>" type="text" name="nama" value="<?= esc($j['nama']) ?>" required></td>
            <td>
              <select form="<?= $form ?>" name="fakultas_id">
                <?php foreach ($fakultas as $opt): ?><option value="<?= $opt['id'] ?>" <?= $opt['id'] == $j['fakultas_id'] ? 'selected' : '' ?>><?= esc($opt['kode'] ?: $opt['nama']) ?></option><?php endforeach; ?>
              </select>
            </td>
            <td class="num"><?= $prodiCount[$j['id']] ?? 0 ?></td>
            <td style="white-space:nowrap">
              <form id="<?= $form ?>" method="post" action="<?= site_url('fakultas/jurusan/update/' . $j['id']) ?>" style="display:inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn ghost sm">Simpan</button>
                <button type="submit" class="iconbtn" formaction="<?= site_url('fakultas/jurusan/delete/' . $j['id']) ?>" onclick="return confirm('Hapus jurusan ini?')">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php endif; ?>
  </div>
<?php endforeach; ?>

<?= $this->endSection() ?>

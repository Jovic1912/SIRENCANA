<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1><?= has_role('admin') ? 'MK Universitas &amp; Fakultas' : 'Mata Kuliah' ?></h1>
    <p>Data induk mata kuliah — kategori, sifat, bobot SKS, dan deskripsi.</p>
  </div>
</div>

<?php if ($canWrite): ?>
<div class="card">
  <div class="card-header">
    <h2>Tambah Mata Kuliah</h2>
  </div>
  <div class="card-body">
    <form method="post" action="<?= site_url('mata-kuliah/store') ?>">
      <?= csrf_field() ?>
      <div class="form-grid form-grid-3">
        <div class="field-group">
          <label class="field-label" for="kode">Kode MK</label>
          <input type="text" id="kode" name="kode" class="field-input" placeholder="IF301" required>
        </div>
        <div class="field-group">
          <label class="field-label" for="nama">Nama MK</label>
          <input type="text" id="nama" name="nama" class="field-input" placeholder="Rekayasa Perangkat Lunak" required>
        </div>
        <div class="field-group">
          <label class="field-label" for="tingkat_mk">Kategori MK</label>
          <select name="tingkat_mk" id="tingkat_mk" class="field-select" data-toggle-target="#prodiField" data-toggle-value="Prodi">
            <?php if (! has_role('admin')): ?>
            <option value="Prodi">MK Program Studi</option>
            <?php else: ?>
            <option value="Fakultas">MK Fakultas</option>
            <option value="Universitas">MK Universitas</option>
            <?php endif; ?>
          </select>
        </div>
      </div>
      <div class="form-grid form-grid-4">
        <div class="field-group" id="prodiField">
          <label class="field-label" for="prodi_id">Program Studi</label>
          <select name="prodi_id" id="prodi_id" class="field-select">
            <?php if (has_role('admin')): ?><option value="">— tidak terikat prodi tertentu —</option><?php endif; ?>
            <?php foreach ($prodiList as $p): ?>
              <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field-group">
          <label class="field-label" for="rumpun_mk">Rumpun MK</label>
          <input type="text" id="rumpun_mk" name="rumpun_mk" class="field-input" placeholder="mis. Rekayasa Perangkat Lunak">
        </div>
        <div class="field-group">
          <label class="field-label" for="sifat_mk">Sifat MK</label>
          <select name="sifat_mk" id="sifat_mk" class="field-select">
            <option value="Wajib">Wajib</option>
            <option value="Pilihan">Pilihan</option>
          </select>
        </div>
        <div class="field-group">
          <label class="field-label" for="sks">Bobot SKS</label>
          <select name="sks" id="sks" class="field-select">
            <?php for ($n = 1; $n <= 6; $n++): ?>
              <option value="<?= $n ?>" <?= $n === 3 ? 'selected' : '' ?>><?= $n ?> SKS</option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="field-group" style="grid-column:span 1;">
          <label class="field-label" for="semester">Semester</label>
          <select name="semester" id="semester" class="field-select">
            <option value="Ganjil">Ganjil</option>
            <option value="Genap">Genap</option>
          </select>
        </div>
      </div>
      <div class="field-group">
        <label class="field-label" for="deskripsi">Deskripsi Mata Kuliah</label>
        <textarea name="deskripsi" id="deskripsi" class="field-textarea" placeholder="Ringkasan isi dan tujuan mata kuliah…" rows="3"></textarea>
      </div>
      <?php if (has_role('admin')): ?>
        <p class="form-hint">MK Fakultas/Universitas berlaku lintas program studi. Pilih satu program studi bila kurikulum (CPMK) mata kuliah ini dikelola prodi tersebut.</p>
      <?php endif; ?>
      <div class="form-actions">
        <button type="submit" class="btn btn-primary" data-loading-text="Menyimpan...">Tambah Mata Kuliah</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2>Daftar Mata Kuliah</h2>
  </div>
  <div class="card-body">
    <?php if (empty($mk)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
        <p>Belum ada mata kuliah.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Nama</th>
              <th>Kategori</th>
              <th>Prodi</th>
              <th>Rumpun</th>
              <th>Sifat</th>
              <th class="num">SKS</th>
              <th>Semester</th>
              <th>Deskripsi</th>
              <th class="num">CPMK</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($mk as $m):
            $badgeMap = ['Universitas' => 'badge-info', 'Fakultas' => 'badge-warning', 'Prodi' => 'badge-success'];
            $tb = $badgeMap[$m['tingkat_mk']] ?? 'badge-success';
            $desk = $m['deskripsi'] ?? '';
            $preview = mb_strlen($desk) > 50 ? mb_substr($desk, 0, 50) . '…' : $desk;
          ?>
            <tr>
              <td class="mono"><?= esc($m['kode']) ?></td>
              <td><?= esc($m['nama']) ?></td>
              <td><span class="badge <?= $tb ?>">MK <?= esc($m['tingkat_mk']) ?></span></td>
              <td><?= esc($prodiById[$m['prodi_id']]['nama'] ?? '—') ?></td>
              <td><?= esc($m['rumpun_mk'] ?? '—') ?></td>
              <td><span class="badge <?= $m['sifat_mk'] === 'Wajib' ? 'badge-primary' : 'badge-secondary' ?>"><?= esc($m['sifat_mk']) ?></span></td>
              <td class="num"><?= $m['sks'] ?></td>
              <td><?= esc($m['semester']) ?></td>
              <td title="<?= esc($desk) ?>"><?= $preview ? esc($preview) : '<span class="muted">—</span>' ?></td>
              <td class="num"><?= $cpmkCount[$m['id']] ?? 0 ?></td>
              <td><?php if ($canWrite): ?><?= delete_form(site_url('mata-kuliah/delete/' . $m['id']), 'Hapus', 'Hapus mata kuliah ini?') ?><?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
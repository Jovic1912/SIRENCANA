<?php
/**
 * Field peran + lingkup akun (dipakai form tambah & ubah pengguna).
 * @var array      $roles, $dosenList, $prodiList, $jurusanList, $fakultasList
 * @var array|null $user
 */
$u = $user ?? ['role' => array_key_first($roles), 'dosen_id' => null, 'prodi_id' => null, 'jurusan_id' => null, 'fakultas_id' => null];
$pilih = static fn ($a, $b) => (int) $a === (int) $b ? 'selected' : '';
?>
<div class="form-grid form-grid-4" data-lingkup>
  <div class="field-group">
    <label class="field-label" for="role">Peran</label>
    <select name="role" id="role" class="field-select" data-role data-toggle-target="[data-for]" data-toggle-value="dosen kaprodi">
      <?php foreach ($roles as $k => $v): ?>
        <option value="<?= $k ?>" <?= $u['role'] === $k ? 'selected' : '' ?>><?= esc($v) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="field-group" data-for="dosen kaprodi">
    <label class="field-label" for="dosen_id">Tautkan ke data dosen</label>
    <select name="dosen_id" id="dosen_id" class="field-select">
      <option value="">— tidak ditautkan —</option>
      <?php foreach ($dosenList as $d): ?>
        <option value="<?= $d['id'] ?>" <?= $pilih($u['dosen_id'], $d['id']) ?>><?= esc($d['nama']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <?php if (has_role('admin')): ?>
    <div class="field-group" data-for="admin_prodi kaprodi dosen">
      <label class="field-label" for="prodi_id">Program Studi</label>
      <select name="prodi_id" id="prodi_id" class="field-select">
        <option value="">— pilih prodi —</option>
        <?php foreach ($prodiList as $p): ?>
          <option value="<?= $p['id'] ?>" <?= $pilih($u['prodi_id'], $p['id']) ?>><?= esc($p['nama']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field-group" data-for="gkm">
      <label class="field-label" for="jurusan_id">Jurusan (GKM)</label>
      <select name="jurusan_id" id="jurusan_id" class="field-select">
        <option value="">— pilih jurusan —</option>
        <?php foreach ($jurusanList as $j): ?>
          <option value="<?= $j['id'] ?>" <?= $pilih($u['jurusan_id'], $j['id']) ?>><?= esc($j['nama']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field-group" data-for="gpm">
      <label class="field-label" for="fakultas_id">Fakultas (GPM)</label>
      <select name="fakultas_id" id="fakultas_id" class="field-select">
        <option value="">— pilih fakultas —</option>
        <?php foreach ($fakultasList as $f): ?>
          <option value="<?= $f['id'] ?>" <?= $pilih($u['fakultas_id'], $f['id']) ?>><?= esc($f['nama']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php endif; ?>
</div>
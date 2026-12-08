<?php
/**
 * Field peran + lingkup akun (dipakai form tambah & ubah pengguna).
 * @var array      $roles, $dosenList, $prodiList, $jurusanList, $fakultasList
 * @var array|null $user
 */
$u = $user ?? ['role' => array_key_first($roles), 'dosen_id' => null, 'prodi_id' => null, 'jurusan_id' => null, 'fakultas_id' => null];
$pilih = static fn ($a, $b) => (int) $a === (int) $b ? 'selected' : '';
?>
<div class="field-row" data-lingkup>
  <div class="field"><label>Peran</label>
    <select name="role" data-role>
      <?php foreach ($roles as $k => $v): ?><option value="<?= $k ?>" <?= $u['role'] === $k ? 'selected' : '' ?>><?= esc($v) ?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="field" data-for="dosen kaprodi"><label>Tautkan ke data dosen</label>
    <select name="dosen_id"><option value="">— tidak ditautkan —</option>
      <?php foreach ($dosenList as $d): ?><option value="<?= $d['id'] ?>" <?= $pilih($u['dosen_id'], $d['id']) ?>><?= esc($d['nama']) ?></option><?php endforeach; ?>
    </select>
  </div>
  <?php if (has_role('admin')): ?>
    <div class="field" data-for="admin_prodi kaprodi dosen"><label>Program Studi</label>
      <select name="prodi_id"><option value="">— pilih prodi —</option>
        <?php foreach ($prodiList as $p): ?><option value="<?= $p['id'] ?>" <?= $pilih($u['prodi_id'], $p['id']) ?>><?= esc($p['nama']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field" data-for="gkm"><label>Jurusan (GKM)</label>
      <select name="jurusan_id"><option value="">— pilih jurusan —</option>
        <?php foreach ($jurusanList as $j): ?><option value="<?= $j['id'] ?>" <?= $pilih($u['jurusan_id'], $j['id']) ?>><?= esc($j['nama']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="field" data-for="gpm"><label>Fakultas (GPM)</label>
      <select name="fakultas_id"><option value="">— pilih fakultas —</option>
        <?php foreach ($fakultasList as $f): ?><option value="<?= $f['id'] ?>" <?= $pilih($u['fakultas_id'], $f['id']) ?>><?= esc($f['nama']) ?></option><?php endforeach; ?>
      </select>
    </div>
  <?php endif; ?>
</div>
<script>
document.querySelectorAll('[data-lingkup]').forEach(function (row) {
  var role = row.querySelector('[data-role]');
  function sync() {
    row.querySelectorAll('[data-for]').forEach(function (f) {
      f.style.display = f.dataset.for.split(' ').indexOf(role.value) >= 0 ? '' : 'none';
    });
  }
  role.addEventListener('change', sync);
  sync();
});
</script>

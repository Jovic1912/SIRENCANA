<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Kurikulum &amp; CPMK</h1>
    <p>CPL, CPMK, dan Sub-CPMK ditetapkan oleh program studi. RPS dosen mengambil data ini secara otomatis — dosen tidak perlu menulis ulang.</p>
  </div>
</div>

<?php if (count($prodiList) > 1): ?>
<div class="card">
  <div class="card-body">
    <form method="get" action="<?= site_url('kurikulum') ?>">
      <div class="field-group">
        <label class="field-label">1. Pilih Program Studi</label>
        <select name="prodi" class="field-select" data-autosubmit>
          <option value="">— pilih program studi —</option>
          <?php foreach ($prodiList as $p): ?>
            <option value="<?= $p['id'] ?>" <?= ($prodi && $prodi['id'] == $p['id']) ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if (! $prodi): ?>
<div class="card">
  <div class="card-body">
    <div class="empty-state">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      <p>Pilih program studi untuk mengelola CPL dan Mata Kuliah.</p>
    </div>
  </div>
</div>
<?php else: ?>
<div class="grid-2-col">
  <div>
    <div class="card">
      <div class="card-header">
        <h2>CPL — <?= esc($prodi['nama']) ?></h2>
      </div>
      <div class="card-body">
        <?php if ($canWrite): ?>
        <form method="post" action="<?= site_url('kurikulum/cpl/store') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="prodi_id" value="<?= $prodi['id'] ?>">
          <div class="form-grid form-grid-2">
            <div class="field-group">
              <label class="field-label" for="kode">Kode</label>
              <input type="text" id="kode" name="kode" class="field-input" placeholder="CPL-1" required>
            </div>
            <div class="field-group">
              <label class="field-label" for="deskripsi">Deskripsi</label>
              <input type="text" id="deskripsi" name="deskripsi" class="field-input" placeholder="Rumusan capaian pembelajaran lulusan">
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn btn-primary" data-loading-text="Menambah...">Tambah CPL</button>
          </div>
        </form>
        <hr class="divider">
        <?php endif; ?>
        <?php if (empty($cplList)): ?>
          <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <p>Belum ada CPL.</p>
          </div>
        <?php else: ?>
          <div class="table-wrapper">
            <table class="table">
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>Deskripsi</th>
                  <th></th>
                </tr>
              </thead>
              <tbody class="stagger-children">
              <?php foreach ($cplList as $c): ?>
                <tr>
                  <td class="mono"><?= esc($c['kode']) ?></td>
                  <td><?= esc($c['deskripsi']) ?></td>
                  <td><?php if ($canWrite): ?><?= delete_form(site_url('kurikulum/cpl/delete/' . $c['id']), 'Hapus', 'Hapus CPL ini?') ?><?php endif; ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2>Mata Kuliah — <?= esc($prodi['nama']) ?></h2>
      </div>
      <div class="card-body">
        <p class="form-hint">Mata kuliah baru ditambahkan Admin Prodi di menu <strong>Mata Kuliah</strong>. Pilih salah satu untuk mengelola CPMK-nya.</p>
        <?php if (empty($mkList)): ?>
          <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <p>Belum ada mata kuliah pada prodi ini.</p>
          </div>
        <?php else: ?>
          <div class="table-wrapper">
            <table class="table">
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>Nama</th>
                  <th>Sifat</th>
                  <th class="num">SKS</th>
                  <th>Smt</th>
                  <th class="num">CPMK</th>
                </tr>
              </thead>
              <tbody class="stagger-children">
              <?php foreach ($mkList as $m): ?>
                <tr>
                  <td class="mono"><?= esc($m['kode']) ?></td>
                  <td><a class="link" href="<?= site_url('kurikulum') ?>?prodi=<?= $prodi['id'] ?>&mk=<?= $m['id'] ?>"><?= esc($m['nama']) ?></a></td>
                  <td><?= esc($m['sifat_mk']) ?></td>
                  <td class="num"><?= $m['sks'] ?></td>
                  <td><?= esc($m['semester']) ?></td>
                  <td class="num"><?= $cpmkCountByMk[$m['id']] ?? 0 ?></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div>
    <?php if (! $mk): ?>
      <div class="card">
        <div class="card-body">
          <div class="empty-state">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
            <p>Pilih mata kuliah di sebelah kiri untuk mengelola CPMK.</p>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="card">
        <div class="card-header">
          <h2>CPMK — <?= esc($mk['kode']) ?> <?= esc($mk['nama']) ?></h2>
        </div>
        <div class="card-body">
          <?php if ($canWrite): ?>
          <form method="post" action="<?= site_url('kurikulum/cpmk/store') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="mk_id" value="<?= $mk['id'] ?>">
            <input type="hidden" name="prodi_id" value="<?= $prodi['id'] ?>">
            <div class="form-grid form-grid-2">
              <div class="field-group">
                <label class="field-label" for="kode">Kode</label>
                <input type="text" id="kode" name="kode" class="field-input" placeholder="CPMK-1" required>
              </div>
              <div class="field-group">
                <label class="field-label" for="deskripsi">Deskripsi</label>
                <input type="text" id="deskripsi" name="deskripsi" class="field-input" placeholder="Rumusan capaian pembelajaran mata kuliah">
              </div>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn btn-primary" data-loading-text="Menambah...">Tambah CPMK</button>
            </div>
          </form>
          <hr class="divider">
          <?php endif; ?>
          <?php if (empty($cpmkList)): ?>
            <div class="empty-state">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
              <p>Belum ada CPMK.</p>
            </div>
          <?php else: ?>
            <?php foreach ($cpmkList as $cp): ?>
            <div class="card card-hover" style="margin-bottom:var(--space-4);" id="cpmk-<?= $cp['id'] ?>">
              <div class="card-body">
                <div style="display:flex;justify-content:space-between;gap:var(--space-3);margin-bottom:var(--space-3)">
                  <div><span class="mono" style="font-weight:600"><?= esc($cp['kode']) ?></span> — <?= esc($cp['deskripsi']) ?></div>
                  <?php if ($canWrite): ?><?= delete_form(site_url('kurikulum/cpmk/delete/' . $cp['id']), 'Hapus', 'Hapus CPMK ini beserta Sub-CPMK-nya?') ?><?php endif; ?>
                </div>

                <p class="form-hint" style="margin-top:var(--space-2)">Sub-CPMK (turunan <?= esc($cp['kode']) ?>):</p>
                <?php $subs = $subByCpmk[$cp['id']] ?? []; ?>
                <?php if ($subs): ?>
                  <div class="table-wrapper">
                    <table class="table">
                      <tbody>
                      <?php foreach ($subs as $sb): ?>
                        <tr>
                          <td style="width:110px" class="mono"><?= esc($sb['kode']) ?></td>
                          <td><?= esc($sb['deskripsi']) ?></td>
                          <td style="width:60px"><?php if ($canWrite): ?><?= delete_form(site_url('kurikulum/sub-cpmk/delete/' . $sb['id']), 'Hapus', 'Hapus Sub-CPMK ini?') ?><?php endif; ?></td>
                        </tr>
                      <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                <?php else: ?>
                  <p class="muted small">Belum ada Sub-CPMK.</p>
                <?php endif; ?>
                <?php if ($canWrite): ?>
                  <form method="post" action="<?= site_url('kurikulum/sub-cpmk/store') ?>" style="display:flex;gap:var(--space-2);align-items:center;margin-top:var(--space-3);flex-wrap:wrap">
                    <?= csrf_field() ?>
                    <input type="hidden" name="cpmk_id" value="<?= $cp['id'] ?>">
                    <input type="text" name="kode" class="field-input" placeholder="Sub-CPMK <?= count($subs) + 1 ?>" style="width:130px" required>
                    <input type="text" name="deskripsi" class="field-input" placeholder="Kemampuan akhir yang diharapkan" style="flex:1;min-width:200px">
                    <button type="submit" class="btn btn-sm btn-ghost">Tambah</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="card" id="relasi">
        <div class="card-header">
          <h2>Relasi CPMK – CPL</h2>
        </div>
        <div class="card-body">
          <p class="form-hint">CPMK dan CPL berdiri sendiri: nomor yang sama tidak berarti terkait. Centang CPL yang terkait dengan tiap CPMK; bobot (%) dicantumkan pada Silabus dan RPS.</p>
          <?php if (empty($cpmkList) || empty($cplList)): ?>
            <div class="empty-state">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
              <p>Tambahkan CPMK dan CPL terlebih dahulu.</p>
            </div>
          <?php else: ?>
          <form method="post" action="<?= site_url('kurikulum/relasi') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="mk_id" value="<?= $mk['id'] ?>">
            <div class="table-wrapper">
              <table class="table">
                <thead>
                  <tr>
                    <th>CPMK</th>
                    <?php foreach ($cplList as $c): ?>
                      <th title="<?= esc($c['deskripsi'], 'attr') ?>"><?= esc($c['kode']) ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($cpmkList as $cp): ?>
                  <tr>
                    <td class="mono" title="<?= esc($cp['deskripsi'], 'attr') ?>"><?= esc($cp['kode']) ?></td>
                    <?php foreach ($cplList as $c):
                        $terkait = isset($bobotCplByCpmk[$cp['id']][$c['id']]);
                        $n = 'relasi[' . $cp['id'] . '][' . $c['id'] . ']'; ?>
                      <td class="relasi-sel">
                        <label class="check-line">
                          <input type="checkbox" name="<?= $n ?>[terkait]" value="1" <?= $terkait ? 'checked' : '' ?> aria-label="<?= esc($cp['kode'] . ' terkait ' . $c['kode'], 'attr') ?>" data-toggle-target=".matrix-input" data-toggle-value="1">
                          <span class="sr-only"><?= esc($cp['kode'] . ' terkait ' . $c['kode']) ?></span>
                        </label>
                        <input class="matrix-input field-input" type="number" min="0" max="100" step="0.01" name="<?= $n ?>[bobot]" placeholder="%" value="<?= $terkait && (float) $bobotCplByCpmk[$cp['id']][$c['id']] > 0 ? (float) $bobotCplByCpmk[$cp['id']][$c['id']] : '' ?>" <?= $terkait ? '' : 'disabled' ?> aria-label="Bobot <?= esc($cp['kode'] . ' ke ' . $c['kode'], 'attr') ?> (%)">
                      </td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn btn-sm btn-primary" data-loading-text="Menyimpan...">Simpan Relasi</button>
            </div>
          </form>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
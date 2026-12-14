<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1><?= has_role('dosen') ? 'Kelas &amp; Kontrak Kuliah' : 'Kelas &amp; Peserta' ?></h1>
    <p><?= has_role('dosen') ? 'Kelas yang Anda ampu: lengkapi kontrak kuliah dan peserta.' : 'Buka kelas dari RPS yang sudah diarsipkan, tetapkan pengampu, lalu kelola peserta.' ?></p>
  </div>
</div>

<?php if ($canCreate): ?>
<div class="card">
  <div class="card-header">
    <h2>Buka Kelas Baru</h2>
  </div>
  <div class="card-body">
    <?php if (empty($rpsSiap)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        <p>Belum ada RPS berstatus "Diarsipkan" yang bisa dipakai membuka kelas.</p>
        <p class="form-hint">Selesaikan alur persetujuan RPS terlebih dahulu.</p>
      </div>
    <?php else: ?>
      <form method="post" action="<?= site_url('kelas/store') ?>">
        <?= csrf_field() ?>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="rps_id">RPS (sudah diarsipkan)</label>
            <select name="rps_id" id="rps_id" class="field-select" required>
              <?php foreach ($rpsSiap as $r): $m = $mkById[$r['mk_id']] ?? null; ?>
                <option value="<?= $r['id'] ?>">
                  <?= esc(gabung_teks([$m['kode'] ?? '', $m['nama'] ?? 'MK tidak ditemukan', $r['tahun_akademik']], ' — ')) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field-group">
            <label class="field-label" for="label">Label Kelas</label>
            <input type="text" id="label" name="label" class="field-input" placeholder="mis. A, B, atau Pagi" required>
          </div>
        </div>
        <div class="form-grid form-grid-2">
          <div class="field-group">
            <label class="field-label" for="semester">Semester</label>
            <select name="semester" id="semester" class="field-select">
              <option value="Ganjil">Ganjil</option>
              <option value="Genap">Genap</option>
            </select>
          </div>
          <div class="field-group">
            <label class="field-label" for="tahun_akademik">Tahun Akademik</label>
            <input type="text" id="tahun_akademik" name="tahun_akademik" class="field-input" placeholder="mis. 2026/2027" pattern="\d{4}/\d{4}" title="Format: 2026/2027">
          </div>
        </div>
        <div class="field-group">
          <label class="field-label">Dosen Pengampu</label>
          <div class="checklist" style="margin-top:var(--space-2)">
            <?php foreach ($dosenList as $d): ?>
              <label class="check-line">
                <input type="checkbox" name="dosen_ids[]" value="<?= $d['id'] ?>"> <?= esc($d['nama']) ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" data-loading-text="Membuka...">Buka Kelas</button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <h2>Daftar Kelas</h2>
  </div>
  <div class="card-body">
    <?php if (empty($kelasAll)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
        <p>Belum ada kelas yang dibuka.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Kode</th>
              <th>Mata Kuliah</th>
              <th>Kelas</th>
              <th>Semester</th>
              <th class="num">Peserta</th>
              <th>Kontrak</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($kelasAll as $k):
              $m       = $mkById[$k['mk_id']] ?? null;
              $kontrak = $kontrakByKelas[$k['id']] ?? null;
          ?>
            <tr>
              <td class="mono"><?= esc($m['kode'] ?? '—') ?></td>
              <td><?= $m ? esc($m['nama']) : '<span class="muted">Mata kuliah tidak ditemukan</span>' ?></td>
              <td><?= esc($k['label']) ?></td>
              <td><?= esc(gabung_teks([$k['semester'], $k['tahun_akademik']])) ?></td>
              <td class="num"><?= $pesertaCount[$k['id']] ?? 0 ?></td>
              <td>
                <?= ! empty($kontrak['ttd'])
                    ? '<span class="badge badge-success">Disepakati</span>'
                    : '<span class="badge badge-neutral">Belum</span>' ?>
              </td>
              <td><a class="btn btn-sm btn-ghost" href="<?= site_url('kelas/' . $k['id']) ?>">Buka</a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
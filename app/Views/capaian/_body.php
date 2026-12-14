<?php if (empty($rows)): ?>
  <div class="card">
    <div class="card-body">
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
        <p>Kelas ini belum memiliki peserta.</p>
      </div>
    </div>
  </div>
<?php elseif (empty($cpmkList)): ?>
<div class="card">
  <div class="card-body">
    <div class="empty-state">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
      <p>RPS kelas ini belum memiliki CPMK.</p>
    </div>
  </div>
</div>
<?php else: ?>
<div class="card">
  <div class="card-header">
    <h2>Ringkasan per CPMK</h2>
  </div>
  <div class="card-body">
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>CPMK</th>
            <th class="num">Sangat Baik</th>
            <th class="num">Baik</th>
            <th class="num">Cukup</th>
            <th class="num">Kurang</th>
            <th class="num">Tidak Lulus</th>
            <th class="num">% Kelulusan</th>
          </tr>
        </thead>
        <tbody class="stagger-children">
        <?php foreach ($summary as $s): ?>
          <tr>
            <td class="mono"><?= esc($s['cpmk']['kode']) ?></td>
            <td class="num"><?= $s['sb'] ?></td>
            <td class="num"><?= $s['b'] ?></td>
            <td class="num"><?= $s['c'] ?></td>
            <td class="num"><?= $s['k'] ?></td>
            <td class="num"><?= $s['tidakLulus'] ?></td>
            <td class="num"><strong><?= $s['persenLulus'] ?>%</strong></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Capaian per Mahasiswa</h2>
  </div>
  <div class="card-body">
    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th class="num">Kehadiran</th>
            <?php foreach ($cpmkList as $c): ?><th class="num"><?= esc($c['kode']) ?></th><?php endforeach; ?>
          </tr>
        </thead>
        <tbody class="stagger-children">
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="mono"><?= esc($r['mhs']['nim'] ?? '—') ?></td>
            <td><?= esc($r['mhs']['nama'] ?? '—') ?></td>
            <td class="num"><?= $r['pres']['skor'] ?>% <?= $r['pres']['eligible'] ? '' : '<span class="badge badge-neutral">Tidak bisa UAS</span>' ?></td>
            <?php foreach ($r['capaian'] as $c): ?>
              <td class="num"><?= $c['nilai'] !== null ? esc($c['nilai']) . ' <span class="badge badge-neutral">' . esc($c['skala']) . '</span>' : '<span class="muted">—</span>' ?></td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>
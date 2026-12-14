<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <h1>Dasbor</h1>
    <p><?= esc(role_label(session()->get('role'))) ?></p>
  </div>
</div>

<div class="stats-grid stagger-children">
  <?php foreach ($stats as [$label, $jumlah, $url]): ?>
    <a class="stat-card card-hover" href="<?= site_url($url) ?>">
      <div class="stat-value"><?= $jumlah ?></div>
      <div class="stat-label"><?= esc($label) ?></div>
    </a>
  <?php endforeach; ?>
</div>

<?php if ($lihatRps): ?>
<div class="card">
  <div class="card-header">
    <h2>RPS menunggu tindakan Anda</h2>
  </div>
  <div class="card-body">
    <?php if (empty($perluAksi)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:48px;height:48px;margin-bottom:var(--space-3);opacity:0.4;"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <p>Tidak ada RPS yang menunggu tindakan Anda.</p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>Mata Kuliah</th>
              <th>Tahun Akademik</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody class="stagger-children">
          <?php foreach ($perluAksi as $r): $m = $mkById[$r['mk_id']] ?? null; ?>
            <tr>
              <td><?= esc(($m['kode'] ?? '—') . ' — ' . ($m['nama'] ?? '—')) ?></td>
              <td><?= esc($r['tahun_akademik']) ?></td>
              <td><?= status_badge($r['status']) ?></td>
              <td><a class="btn btn-sm btn-ghost" href="<?= site_url('rps/' . $r['id']) ?>">Buka</a></td>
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
    <h2>Distribusi status RPS</h2>
  </div>
  <div class="card-body">
    <div class="table-wrapper">
      <table class="table">
        <tbody>
        <?php foreach ($statusOrder as $s): $pct = $jumlahRps ? round($statusCount[$s] / $jumlahRps * 100) : 0; ?>
          <tr>
            <td style="width:200px"><?= status_badge($s) ?></td>
            <td>
              <div class="progress" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" style="height:6px;">
                <div class="progress-bar" style="width:<?= $pct ?>%; background:var(--color-brand-500);"></div>
              </div>
            </td>
            <td class="num" style="width:40px; font-variant-numeric:tabular-nums;"><?= $statusCount[$s] ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
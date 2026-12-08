<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead"><div><h1>Dasbor</h1><p><?= esc(role_label(session()->get('role'))) ?></p></div></div>

<div class="grid-stats">
  <?php foreach ($stats as [$label, $jumlah, $url]): ?>
    <a class="stat" href="<?= site_url($url) ?>"><div class="n"><?= $jumlah ?></div><div class="l"><?= esc($label) ?></div></a>
  <?php endforeach; ?>
</div>

<?php if ($lihatRps): ?>
<div class="panel">
  <h2>RPS menunggu tindakan Anda</h2>
  <?php if (empty($perluAksi)): ?>
    <div class="empty">Tidak ada RPS yang menunggu tindakan Anda.</div>
  <?php else: ?>
    <div class="tbl-wrap"><table>
      <thead><tr><th>Mata Kuliah</th><th>Tahun Akademik</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($perluAksi as $r): $m = $mkById[$r['mk_id']] ?? null; ?>
        <tr>
          <td><?= esc(($m['kode'] ?? '—') . ' — ' . ($m['nama'] ?? '—')) ?></td>
          <td><?= esc($r['tahun_akademik']) ?></td>
          <td><?= status_badge($r['status']) ?></td>
          <td><a class="link" href="<?= site_url('rps/' . $r['id']) ?>">Buka →</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<div class="panel">
  <h2>Distribusi status RPS</h2>
  <div class="tbl-wrap"><table><tbody>
  <?php foreach ($statusOrder as $s): $pct = $jumlahRps ? round($statusCount[$s] / $jumlahRps * 100) : 0; ?>
    <tr>
      <td style="width:200px"><?= status_badge($s) ?></td>
      <td><div style="background:var(--line);height:6px;border-radius:4px;overflow:hidden"><div style="width:<?= $pct ?>%;height:100%;background:var(--teal)"></div></div></td>
      <td class="num" style="width:40px"><?= $statusCount[$s] ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

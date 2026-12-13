<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'SIRENCANA') ?> — SIRENCANA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>
<div id="shell">
  <aside id="sidebar">
    <div id="brand">
      <div class="mark">SIRENCANA</div>
      <div class="sub">Sistem Perancangan &amp; Penjaminan Mutu Pembelajaran OBE</div>
    </div>
    <nav>
      <?php $u = uri_string(); $on = static fn (string $p) => str_starts_with($u, $p) ? 'active' : ''; ?>
      <a href="<?= site_url('/') ?>" class="<?= $u === '' ? 'active' : '' ?>">Dasbor</a>
      <?php foreach (\App\Libraries\Access::menu() as $kelompok => $tautan): ?>
        <div class="group-label"><?= esc($kelompok) ?></div>
        <?php foreach ($tautan as $url => $label): ?>
          <a href="<?= site_url($url) ?>" class="<?= $on($url) ?>"><?= esc($label) ?></a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div id="sidebar-foot">
      <div style="color:#e8eef6;font-weight:600;font-size:.8rem"><?= esc(user_name()) ?></div>
      <div style="margin-bottom:8px"><?= esc(role_label(session()->get('role'))) ?></div>
      <?php if (\App\Libraries\Access::can('rps_ttd')): ?><a href="<?= site_url('tanda-tangan') ?>" style="color:#b9c0d4;font-size:.74rem;text-decoration:none;padding:0;display:block">Tanda tangan digital</a><?php endif; ?>
      <a href="<?= site_url('ganti-password') ?>" style="color:#b9c0d4;font-size:.74rem;text-decoration:none;padding:0">Ganti password</a>
      <form method="post" action="<?= site_url('logout') ?>" style="margin-top:6px"><?= csrf_field() ?>
        <button type="submit" style="background:none;border:none;color:#b9c0d4;font:inherit;font-size:.74rem;cursor:pointer;padding:0">Keluar</button>
      </form>
    </div>
  </aside>
  <main id="main">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
  </main>
</div>
<script src="<?= base_url('assets/app.js') ?>" defer></script>
</body>
</html>

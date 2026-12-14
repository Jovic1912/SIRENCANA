<!DOCTYPE html>
<html lang="id" data-theme="light">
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
  <!-- Mobile Sidebar Toggle (hamburger) -->
  <button type="button" id="sidebar-toggle" class="icon-btn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="sidebar" data-action="sidebar-toggle">
    <svg class="menu-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
    <svg class="close-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
  </button>

  <!-- Sidebar Overlay for Mobile -->
  <div id="sidebar-overlay" data-action="sidebar-close"></div>

  <aside id="sidebar" role="navigation" aria-label="Navigasi utama">
    <div id="brand">
      <div class="logo">
        <img src="<?= base_url('assets/logo/umrah-logo.svg') ?>" alt="UMRAH" class="logo-img">
        <div class="logo-fallback" style="display:none; width:36px; height:36px; border-radius:50%; background:var(--color-brand-500); color:white; align-items:center; justify-content:center; font-weight:700; font-size:14px;">U</div>
        <div>
          <div class="mark">SIRENCANA</div>
          <div class="sub">Sistem Perancangan &amp; Penjaminan Mutu Pembelajaran OBE</div>
        </div>
      </div>
    </div>
    <nav>
      <?php $currentUri = uri_string(); $isActive = static fn(string $uri): string => ($uri === '' ? $currentUri === '' : str_starts_with($currentUri, $uri)) ? 'active' : ''; ?>
      <a href="<?= site_url('/') ?>" class="<?= $isActive('') ?>" data-icon="home">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
        Dasbor
      </a>
      <?php foreach (\App\Libraries\Access::menu() as $groupLabel => $items): ?>
        <div class="group-label"><?= esc($groupLabel) ?></div>
        <?php foreach ($items as $url => $label): ?>
          <?php   $iconMap = [
              'fakultas' => 'clipboard',
              'prodi' => 'list',
              'mata-kuliah' => 'book-open',
              'master/mata_kuliah' => 'book-open',
              'master/cpl' => 'target',
              'master/cpmk' => 'list',
              'dosen' => 'users',
              'mahasiswa' => 'graduation-cap',
              'kurikulum' => 'target',
              'kelas' => 'clipboard',
              'rps' => 'file-text',
              'rps/buat' => 'plus-square',
              'presensi' => 'check-square',
              'capaian' => 'target',
              'portofolio' => 'file-text',
              'epbm' => 'bar-chart-2',
              'notulensi' => 'clipboard',
              'bimbingan' => 'message-square',
              'penilaian' => 'check-square',
              'users' => 'users',
              'laporan' => 'bar-chart-2',
              'tanda-tangan' => 'pen-tool',
              'ganti-password' => 'lock',
            ];
                $icon = $iconMap[$url] ?? 'chevron-right';
          ?>
          <a href="<?= site_url($url) ?>" class="<?= $isActive($url) ?>" data-icon="<?= $icon ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="nav-icon">
              <?php if ($icon === 'book-open'): ?><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
              <?php elseif ($icon === 'target'): ?><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle>
              <?php elseif ($icon === 'list'): ?><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line>
              <?php elseif ($icon === 'users'): ?><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              <?php elseif ($icon === 'graduation-cap'): ?><path d="M21.42 10.922a1.123 1.123 0 0 0-.155-.757l-1.292-3.635a.63.63 0 0 0-.565-.122H5.59a.63.63 0 0 0-.565.122l-1.292 3.635a1.123 1.123 0 0 0 .201 1.37l5.27 2.537a.63.63 0 0 0 .748 0l5.27-2.537a1.123 1.123 0 0 0 .155-.757z"></path><path d="M22 10v6"></path><path d="M6 12.5V16a6 6 0 0 0 12 0v-3.5"></path>
              <?php elseif ($icon === 'file-text'): ?><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline>
              <?php elseif ($icon === 'plus-square'): ?><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line>
              <?php elseif ($icon === 'clipboard'): ?><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
              <?php elseif ($icon === 'message-square'): ?><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
              <?php elseif ($icon === 'check-square'): ?><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
              <?php elseif ($icon === 'bar-chart-2'): ?><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>
              <?php elseif ($icon === 'pen-tool'): ?><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path><circle cx="11" cy="11" r="2"></circle>
              <?php elseif ($icon === 'lock'): ?><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
              <?php elseif ($icon === 'chevron-right'): ?><polyline points="9 18 15 12 9 6"></polyline>
              <?php endif; ?>
            </svg>
            <?= esc($label) ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
    <div id="sidebar-foot">
      <div class="user-info">
        <div class="user-name"><?= esc(user_name()) ?></div>
        <div class="user-role"><?= esc(role_label(session()->get('role'))) ?></div>
      </div>
      <?php if (\App\Libraries\Access::can('rps_ttd')): ?>
        <a href="<?= site_url('tanda-tangan') ?>" class="footer-link" data-icon="pen-tool">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path><circle cx="11" cy="11" r="2"></circle></svg>
          Tanda tangan digital
        </a>
      <?php endif; ?>
      <a href="<?= site_url('ganti-password') ?>" class="footer-link" data-icon="lock">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        Ganti password
      </a>
      <form method="post" action="<?= site_url('logout') ?>" class="logout-form"><?= csrf_field() ?>
        <button type="submit" class="footer-link logout-btn" data-icon="log-out">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
          Keluar
        </button>
      </form>

      <!-- Theme Toggle -->
      <button type="button" class="theme-toggle" id="theme-toggle" aria-label="Ganti tema" data-action="theme-toggle">
        <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
        <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
      </button>
    </div>
  </aside>

  <main id="main" role="main">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <?= esc(session()->getFlashdata('success')) ?>
      </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-error" role="alert">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
  </main>
</div>
<script src="<?= base_url('assets/app.js') ?>" defer></script>
</body>
</html>

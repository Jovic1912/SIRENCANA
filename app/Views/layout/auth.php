<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'Masuk') ?> — SIRENCANA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,400;8..60,600;8..60,700&family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card card-hover">
    <div class="auth-brand">
      <div class="logo" style="justify-content:center; margin-bottom:var(--space-4);">
        <img src="<?= base_url('assets/logo/umrah-logo.svg') ?>" alt="UMRAH" class="logo-img" style="width:48px;height:48px;">
        <div class="logo-fallback" style="display:none; width:48px; height:48px; border-radius:50%; background:var(--color-brand-500); color:white; align-items:center; justify-content:center; font-weight:700; font-size:18px;">U</div>
        <div>
          <div class="mark" style="font-size:var(--text-2xl);">SIRENCANA</div>
          <div class="sub">Sistem Perancangan &amp; Penjaminan Mutu Pembelajaran OBE</div>
        </div>
      </div>
    </div>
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
    <h1 style="font-size:var(--text-2xl); margin-bottom:var(--space-1);">Masuk</h1>
    <div class="sub" style="margin-bottom:var(--space-6);">Masuk dengan akun akademis Anda</div>
    <?= $this->renderSection('content') ?>
    <div class="auth-foot" style="margin-top:var(--space-6); padding-top:var(--space-4); border-top:1px solid var(--color-border-light); font-size:var(--text-sm); color:var(--color-text-tertiary); text-align:center;">
      &copy; <?= date('Y') ?> SIRENCANA — Sistem Akademik UMRAH
    </div>
  </div>
</div>
<script src="<?= base_url('assets/app.js') ?>" defer></script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'Masuk') ?> — SIRENCANA</title>
<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
<style {csp-style-nonce}>
  .auth-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;background:var(--navy)}
  .auth-card{width:100%;max-width:420px;background:var(--paper);border:1px solid var(--line);border-radius:var(--radius);padding:36px 30px}
  .auth-brand{text-align:center;margin-bottom:24px}
  .auth-brand .mark{font-family:'Source Serif 4',serif; font-size:1.75rem; font-weight:700; color:var(--navy); margin:0}
  .auth-brand .sub{color:var(--ink-soft);font-size:.78rem;margin-top:4px;letter-spacing:.04em}
  .auth-card h1{font-size:1.5rem;margin-bottom:2px}
  .auth-card .sub{color:var(--ink-soft);font-size:.82rem;margin-bottom:22px}
  .auth-foot{margin-top:24px;padding-top:16px;border-top:1px solid var(--line);font-size:.78rem;color:var(--ink-soft);text-align:center}
  .auth-foot a{color:var(--blue);text-decoration:none;font-weight:600}
  .auth-foot a:hover{text-decoration:underline}
</style>
</head>
<body>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-brand">
      <div class="mark">SIRENCANA</div>
      <div class="sub">Sistem Perancangan &amp; Penjaminan Mutu Pembelajaran OBE</div>
    </div>
    <?php if (session()->getFlashdata('success')): ?><div class="alert success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert error"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
    <h1>Masuk</h1>
    <div class="sub">Masuk dengan akun akademis Anda</div>
    <?= $this->renderSection('content') ?>
    <div class="auth-foot">
      &copy; <?= date('Y') ?> SIRENCANA — Sistem Akademik UMRAH
    </div>
  </div>
</div>
</body>
</html>

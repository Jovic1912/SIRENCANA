<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="pagehead">
  <div>
    <a class="btn btn-sm btn-ghost" href="<?= site_url('capaian') ?>">← Pilih kelas lain</a>
    <h1 style="margin-top:var(--space-4)"><?= esc(($mk['kode'] ?? '') . ' — ' . ($mk['nama'] ?? '')) ?> — Kelas <?= esc($kelas['label']) ?></h1>
  </div>
</div>

<?= view('capaian/_body', ['rows' => $rows, 'cpmkList' => $cpmkList, 'summary' => $summary]) ?>

<?= $this->endSection() ?>
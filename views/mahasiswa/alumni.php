<div style="margin-bottom:24px">
  <h1 class="page-title">Alumni Network</h1>
  <p class="page-subtitle">Jejaring mahasiswa dan alumni yang sedang atau telah menyelesaikan program magang</p>
</div>

<div class="grid grid-3">
  <?php if (count($alumni) > 0): ?>
    <?php foreach ($alumni as $item): ?>
      <article class="card">
        <div class="card-body">
          <h3 class="card-title"><?= e($item['nama_mahasiswa']) ?></h3>
          <p class="card-desc"><?= e($item['program_studi'] ?? '-') ?> • <?= e($item['universitas']) ?></p>
          <div class="company-meta" style="margin-top:10px">
            <strong><?= e($item['posisi']) ?></strong><br>
            <?= e($item['nama_perusahaan']) ?> (<?= e($item['industri']) ?>)
          </div>
          <div style="margin-top:12px">
            <span class="badge <?= e(status_badge_class($item['status'])) ?>"><?= e($item['status']) ?></span>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  <?php else: ?>
    <article class="card"><div class="card-body"><p>Belum ada data alumni magang.</p></div></article>
  <?php endif; ?>
</div>

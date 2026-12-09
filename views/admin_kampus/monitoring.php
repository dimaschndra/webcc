<article class="card">
  <div class="card-head">
    <h3 class="card-title">Monitoring Magang Mahasiswa</h3>
    <p class="card-desc">Pantau progres mahasiswa yang sedang dan telah melaksanakan magang</p>
  </div>
  <div class="card-body">
    <?php if (count($interns) > 0): ?>
      <?php foreach ($interns as $intern): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($intern['nama_mahasiswa']) ?></strong> (<?= e($intern['nim'] ?? '-') ?>)</p>
            <small><?= e($intern['posisi']) ?> di <?= e($intern['nama_perusahaan']) ?></small>
            <small>Periode: <?= e($intern['tanggal_mulai']) ?> s/d <?= e($intern['tanggal_selesai']) ?> • Progres: <?= (int) $intern['progres'] ?>%</small>
          </div>
          <span class="badge <?= e(status_badge_class($intern['status'])) ?>"><?= e($intern['status']) ?></span>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada data magang aktif.</p>
    <?php endif; ?>
  </div>
</article>

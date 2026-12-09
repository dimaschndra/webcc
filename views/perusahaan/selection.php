<article class="card">
  <div class="card-head">
    <h3 class="card-title">Hasil Seleksi Kandidat</h3>
    <p class="card-desc">Daftar pelamar yang telah diputuskan diterima atau ditolak</p>
  </div>
  <div class="card-body">
    <?php if (count($results) > 0): ?>
      <?php foreach ($results as $res): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($res['nama_mahasiswa']) ?></strong></p>
            <small><?= e($res['posisi']) ?> • <?= e($res['universitas']) ?></small>
            <small>Tanggal Apply: <?= e($res['tanggal_apply']) ?></small>
          </div>
          <span class="badge <?= e(status_badge_class($res['status'])) ?>"><?= e($res['status']) ?></span>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada hasil seleksi yang tercatat.</p>
    <?php endif; ?>
  </div>
</article>

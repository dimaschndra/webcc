<article class="card">
  <div class="card-head">
    <h3 class="card-title">Riwayat Lamaran Saya</h3>
    <p class="card-desc">Pantau status pengajuan magang Anda dari verifikasi kampus hingga seleksi perusahaan</p>
  </div>
  <div class="card-body">
    <?php if (count($applications) > 0): ?>
      <?php foreach ($applications as $app): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($app['posisi']) ?></strong></p>
            <small><?= e($app['nama_perusahaan']) ?> • <?= e($app['lokasi']) ?> (<?= e($app['durasi']) ?>)</small>
            <small>Tanggal Apply: <?= e($app['tanggal_apply']) ?></small>
          </div>
          <span class="badge <?= e(status_badge_class($app['status'])) ?>"><?= e($app['status']) ?></span>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Anda belum pernah mengirim lamaran. <a href="<?= e(url('/mahasiswa/search')) ?>">Cari lowongan sekarang</a>.</p>
    <?php endif; ?>
  </div>
</article>

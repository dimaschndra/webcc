<article class="card">
  <div class="card-head">
    <h3 class="card-title">Verifikasi Lamaran Mahasiswa</h3>
    <p class="card-desc">Setujui atau tolak pengajuan magang sebelum diteruskan ke perusahaan mitra</p>
  </div>
  <div class="card-body">
    <?php if (count($applications) > 0): ?>
      <?php foreach ($applications as $app): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($app['nama_mahasiswa']) ?></strong> (<?= e($app['nim'] ?? '-') ?>)</p>
            <small><?= e($app['posisi']) ?> — <?= e($app['nama_perusahaan']) ?></small>
            <small>Tanggal Apply: <?= e($app['tanggal_apply']) ?></small>
          </div>
          <div style="display:flex;gap:8px;align-items:center">
            <span class="badge <?= e(status_badge_class($app['status'])) ?>"><?= e($app['status']) ?></span>
            <?php if (in_array($app['status'], ['pending', 'university_review'], true)): ?>
              <form method="POST" action="<?= e(url('/admin-kampus/verifikasi/' . $app['id'] . '/decide')) ?>" style="display:inline">
                <input type="hidden" name="decision" value="company_review">
                <button class="btn btn-mini" type="submit">Setujui</button>
              </form>
              <form method="POST" action="<?= e(url('/admin-kampus/verifikasi/' . $app['id'] . '/decide')) ?>" style="display:inline">
                <input type="hidden" name="decision" value="rejected">
                <button class="btn btn-mini btn-red" type="submit">Tolak</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada lamaran mahasiswa.</p>
    <?php endif; ?>
  </div>
</article>

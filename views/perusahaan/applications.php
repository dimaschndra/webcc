<article class="card">
  <div class="card-head">
    <h3 class="card-title">Daftar Pelamar Magang</h3>
    <p class="card-desc">Tinjau kandidat yang melamar ke lowongan perusahaan Anda</p>
  </div>
  <div class="card-body">
    <?php if (count($applications) > 0): ?>
      <?php foreach ($applications as $app): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($app['nama_mahasiswa']) ?></strong> (<?= e($app['nim'] ?? '-') ?>)</p>
            <small><?= e($app['posisi']) ?> • <?= e($app['universitas']) ?> (<?= e($app['program_studi'] ?? '-') ?>)</small>
            <small>Tanggal Apply: <?= e($app['tanggal_apply']) ?></small>
          </div>
          <div style="display:flex;gap:8px;align-items:center">
            <span class="badge <?= e(status_badge_class($app['status'])) ?>"><?= e($app['status']) ?></span>
            <?php if (in_array($app['status'], ['company_review', 'university_approved'], true)): ?>
              <form method="POST" action="<?= e(url('/perusahaan/applications/' . $app['id'] . '/decide')) ?>" style="display:inline">
                <input type="hidden" name="decision" value="accepted">
                <button class="btn btn-mini" type="submit">Terima</button>
              </form>
              <form method="POST" action="<?= e(url('/perusahaan/applications/' . $app['id'] . '/decide')) ?>" style="display:inline">
                <input type="hidden" name="decision" value="rejected">
                <button class="btn btn-mini btn-red" type="submit">Tolak</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada pelamar masuk.</p>
    <?php endif; ?>
  </div>
</article>

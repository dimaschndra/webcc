<article class="card">
  <div class="card-head">
    <h3 class="card-title">Kelola Perusahaan Mitra</h3>
    <p class="card-desc">Verifikasi status kemitraan perusahaan yang bekerja sama dengan kampus</p>
  </div>
  <div class="card-body">
    <?php if (count($companies) > 0): ?>
      <?php foreach ($companies as $comp): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($comp['nama_perusahaan']) ?></strong></p>
            <small><?= e($comp['industri']) ?> • <?= e($comp['lokasi']) ?></small>
          </div>
          <div style="display:flex;gap:8px;align-items:center">
            <span class="badge <?= $comp['is_verified'] ? 'badge-green' : 'badge-blue' ?>">
              <?= $comp['is_verified'] ? 'Terverifikasi' : 'Menunggu Verifikasi' ?>
            </span>
            <form method="POST" action="<?= e(url('/admin-kampus/mitra/' . $comp['id'] . '/toggle')) ?>" style="display:inline">
              <button class="btn btn-mini btn-soft" type="submit">
                <?= $comp['is_verified'] ? 'Cabut Verifikasi' : 'Verifikasi' ?>
              </button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada perusahaan terdaftar.</p>
    <?php endif; ?>
  </div>
</article>

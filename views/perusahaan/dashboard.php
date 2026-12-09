<article class="card hero-company" style="margin-bottom:26px">
  <div class="card-body">
    <div class="hero-flex">
      <div>
        <h1>Selamat Datang, <?= e($profile['nama_perusahaan']) ?></h1>
        <p>Kelola lowongan magang, tinjau daftar pelamar, periksa dokumen, dan kirim hasil seleksi melalui dashboard perusahaan mitra.</p>
        <div class="hero-actions-inline">
          <a class="btn btn-white" href="<?= e(url('/perusahaan/postings/create')) ?>">+ Buat Lowongan Baru</a>
          <a class="btn btn-outline" href="<?= e(url('/perusahaan/applications')) ?>">Lihat Lamaran Masuk</a>
        </div>
      </div>
    </div>
    <div class="summary-strip">
      <div class="mini-stat"><strong><?= (int) $total_lowongan ?></strong><span>Lowongan aktif</span></div>
      <div class="mini-stat"><strong><?= (int) $total_lamaran ?></strong><span>Lamaran baru</span></div>
      <div class="mini-stat"><strong><?= (int) $total_pelamar ?></strong><span>Total pelamar</span></div>
      <div class="mini-stat"><strong><?= (int) $total_diterima ?></strong><span>Kandidat diterima</span></div>
    </div>
  </div>
</article>

<div class="grid grid-4" style="margin-bottom:26px">
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Lowongan Aktif</span><span class="metric-icon">▦</span></div><div class="stats-num"><?= (int) $total_lowongan ?></div><p class="card-desc">Posisi terbuka</p></div></article>
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Lamaran Baru</span><span class="metric-icon">▤</span></div><div class="stats-num"><?= (int) $total_lamaran ?></div><p class="card-desc">Menunggu review</p></div></article>
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Total Pelamar</span><span class="metric-icon">☷</span></div><div class="stats-num"><?= (int) $total_pelamar ?></div><p class="card-desc">Semua pelamar</p></div></article>
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Hasil Seleksi</span><span class="metric-icon">✓</span></div><div class="stats-num"><?= (int) $total_diterima ?></div><p class="card-desc">Sudah diterima</p></div></article>
</div>

<div class="grid grid-2" style="align-items:start">
  <article class="card"><div class="card-head"><h3 class="card-title">Lamaran Terbaru</h3><p class="card-desc">Aktivitas pelamar yang perlu segera ditinjau</p></div><div class="card-body">
    <?php if (count($recent_apps) > 0): ?>
        <?php foreach ($recent_apps as $app): ?>
        <div class="activity-row">
            <div>
                <p><strong><?= e($app['nama_mahasiswa']) ?></strong></p>
                <small><?= e($app['posisi']) ?></small>
                <small>Masuk: <?= e($app['tanggal_apply']) ?></small>
            </div>
            <span class="badge <?= e(status_badge_class($app['status'])) ?>"><?= e($app['status']) ?></span>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Belum ada pelamar.</p>
    <?php endif; ?>
  </div></article>
</div>

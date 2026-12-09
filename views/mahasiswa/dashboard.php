<div style="margin-bottom:28px">
  <h1 class="page-title">Selamat Datang, <?= e($profile['nama']) ?></h1>
  <p class="page-subtitle">Kelola aktivitas magang Anda melalui NextIntern</p>
</div>
<div class="grid grid-4" style="margin-bottom:26px">
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Lowongan Aktif</span><span>▣</span></div><div class="stats-num"><?= (int) $total_lowongan ?></div><p class="card-desc">Posisi tersedia</p></div></article>
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Lamaran Saya</span><span>▤</span></div><div class="stats-num"><?= (int) $total_lamaran ?></div><p class="card-desc">Total lamaran</p></div></article>
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Status Aktif</span><span>↗</span></div><div class="stats-num"><?= (int) $total_aktif ?></div><p class="card-desc">Sedang diproses</p></div></article>
  <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Sertifikat</span><span>◇</span></div><div class="stats-num"><?= (int) $total_sertifikat ?></div><p class="card-desc">Sertifikat diterima</p></div></article>
</div>

<article class="card">
  <div class="card-head"><h3 class="card-title">Aktivitas Terbaru</h3><p class="card-desc">Status lamaran dan update terkini</p></div>
  <div class="card-body">
    <?php if (count($recent_activities) > 0): ?>
        <?php foreach ($recent_activities as $act): ?>
        <div class="activity-row">
            <div>
                <p><strong><?= e($act['posisi']) ?></strong></p>
                <small><?= e($act['nama_perusahaan']) ?></small>
                <small>Dilamar: <?= e($act['tanggal_apply']) ?></small>
            </div>
            <span class="badge <?= e(status_badge_class($act['status'])) ?>"><?= e($act['status']) ?></span>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Belum ada aktivitas lamaran.</p>
    <?php endif; ?>
  </div>
</article>

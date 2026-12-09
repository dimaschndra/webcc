<div style="margin-bottom:28px">
    <h1 class="page-title">Selamat Datang, <?= e($profile['nama']) ?></h1>
    <p class="page-subtitle">Pantau proses magang mahasiswa, verifikasi pengajuan, dan kelola perusahaan mitra resmi kampus</p>
</div>
<div class="grid grid-4" style="margin-bottom:26px">
    <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Menunggu Verifikasi</span><span>✓</span></div><div class="stats-num"><?= (int) $total_verifikasi ?></div><p class="card-desc">Lamaran perlu ditinjau</p></div></article>
    <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Magang Aktif</span><span>↗</span></div><div class="stats-num"><?= (int) $total_aktif ?></div><p class="card-desc">Mahasiswa sedang magang</p></div></article>
    <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Mitra Terdaftar</span><span>▦</span></div><div class="stats-num"><?= (int) $total_mitra ?></div><p class="card-desc">Perusahaan aktif</p></div></article>
    <article class="card stats-card"><div class="card-body"><div class="stats-top"><span class="stats-title">Selesai</span><span>◇</span></div><div class="stats-num"><?= (int) $total_selesai ?></div><p class="card-desc">Program selesai</p></div></article>
</div>

<div class="grid grid-2">
    <article class="card"><div class="card-head"><h3 class="card-title">Aktivitas Terbaru</h3><p class="card-desc">Update proses magang dari sistem</p></div><div class="card-body">
        <?php foreach ($recent_activities as $act): ?>
        <div class="activity-row">
            <div>
                <p><strong><?= e($act['nama_mahasiswa']) ?></strong></p>
                <small><?= e($act['posisi']) ?></small>
                <small><?= e($act['nama_perusahaan']) ?></small>
            </div>
            <span class="badge <?= e(status_badge_class($act['status'])) ?>"><?= e($act['status']) ?></span>
        </div>
        <?php endforeach; ?>
    </div></article>

    <article class="card"><div class="card-head"><h3 class="card-title">Ringkasan Mitra</h3><p class="card-desc">Status kerja sama perusahaan</p></div><div class="card-body metric-list">
        <div class="metric-row"><span>Mitra aktif</span><strong><?= (int) $total_mitra ?></strong></div>
        <div class="metric-row"><span>Menunggu validasi</span><strong><?= (int) $mitra_menunggu ?></strong></div>
        <div class="metric-row"><span>Lowongan aktif</span><strong><?= (int) $lowongan_aktif ?></strong></div>
    </div></article>
</div>

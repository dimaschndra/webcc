<article class="card">
  <div class="card-head">
    <h3 class="card-title">Ringkasan Laporan Magang</h3>
    <p class="card-desc">Statistik keseluruhan pelaksanaan program magang universitas</p>
  </div>
  <div class="card-body metric-list">
    <div class="metric-row"><span>Total Lamaran Masuk</span><strong><?= (int) $summary['total_lamaran'] ?></strong></div>
    <div class="metric-row"><span>Menunggu Verifikasi Kampus</span><strong><?= (int) $summary['menunggu_univ'] ?></strong></div>
    <div class="metric-row"><span>Lamaran Diterima Perusahaan</span><strong><?= (int) $summary['diterima'] ?></strong></div>
    <div class="metric-row"><span>Lamaran Ditolak</span><strong><?= (int) $summary['ditolak'] ?></strong></div>
    <div class="metric-row"><span>Mahasiswa Magang Aktif</span><strong><?= (int) $summary['magang_aktif'] ?></strong></div>
    <div class="metric-row"><span>Program Magang Selesai</span><strong><?= (int) $summary['magang_selesai'] ?></strong></div>
    <div class="metric-row"><span>Perusahaan Mitra Terverifikasi</span><strong><?= (int) $summary['mitra_verified'] ?></strong></div>
  </div>
</article>

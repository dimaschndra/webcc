<div class="grid grid-4">
  <div class="card stat"><div class="stat-row"><div><div class="stat-title">Total Pengguna</div><div class="stat-number"><?= e($stats['total_pengguna']) ?></div><small>Akun aktif</small></div></div></div>
  <div class="card stat"><div class="stat-row"><div><div class="stat-title">Status Sistem</div><div class="stat-number text-green">Online</div><small>100% uptime</small></div></div></div>
  <div class="card stat"><div class="stat-row"><div><div class="stat-title">Database</div><div class="stat-number">Normal</div><small>Semua berjalan baik</small></div></div></div>
  <div class="card stat"><div class="stat-row"><div><div class="stat-title">Keamanan</div><div class="stat-number text-green">Aman</div><small>Tidak ada ancaman</small></div></div></div>
</div>

<div class="grid grid-4" style="margin-top:18px">
  <div class="card stat"><div class="stat-title">Perusahaan</div><div class="stat-number"><?= e($stats['total_perusahaan']) ?></div><small>Mitra terdaftar</small></div>
  <div class="card stat"><div class="stat-title">Lowongan</div><div class="stat-number"><?= e($stats['total_lowongan']) ?></div><small>Data lowongan</small></div>
  <div class="card stat"><div class="stat-title">Lamaran</div><div class="stat-number"><?= e($stats['total_lamaran']) ?></div><small>Pengajuan magang</small></div>
  <div class="card stat"><div class="stat-title">Magang Aktif</div><div class="stat-number"><?= e($stats['magang_aktif']) ?></div><small>Sedang berjalan</small></div>
</div>

<div class="card" style="margin-top:22px">
  <div class="card-head"><h3>Lamaran Terbaru</h3><p>Aktivitas pendaftaran magang terbaru di sistem</p></div>
  <div class="table-wrap"><table class="table"><thead><tr><th>Mahasiswa</th><th>Posisi</th><th>Perusahaan</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
    <?php foreach ($recent as $row): ?>
      <tr><td><?= e($row['nama_mahasiswa']) ?></td><td><?= e($row['posisi']) ?></td><td><?= e($row['nama_perusahaan']) ?></td><td><span class="badge <?= e(status_badge_class($row['status'])) ?>"><?= e($row['status']) ?></span></td><td><?= e($row['tanggal_apply']) ?></td></tr>
    <?php endforeach; ?>
  </tbody></table></div>
</div>

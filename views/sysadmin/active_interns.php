<div class="card">
  <div class="card-head"><h3>Data Magang Aktif</h3><p>Mahasiswa yang sedang menjalani atau telah menyelesaikan magang</p></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Mahasiswa</th><th>Perusahaan</th><th>Posisi</th><th>Periode</th><th>Progres</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($interns as $row): ?>
          <tr>
            <td><?= e($row['nama_mahasiswa']) ?></td>
            <td><?= e($row['nama_perusahaan']) ?></td>
            <td><?= e($row['posisi']) ?></td>
            <td><?= e($row['tanggal_mulai']) ?> s/d <?= e($row['tanggal_selesai']) ?></td>
            <td><?= (int) $row['progres'] ?>%</td>
            <td><span class="badge <?= e(status_badge_class($row['status'])) ?>"><?= e($row['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

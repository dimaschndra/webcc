<div class="card">
  <div class="card-head"><h3>Data Sertifikat</h3><p>Daftar sertifikat magang mahasiswa</p></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Nomor Sertifikat</th><th>Mahasiswa</th><th>Posisi</th><th>Perusahaan</th><th>Tanggal Terbit</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($certificates as $cert): ?>
          <tr>
            <td><?= e($cert['nomor_sertifikat']) ?></td>
            <td><?= e($cert['nama_mahasiswa']) ?></td>
            <td><?= e($cert['posisi']) ?></td>
            <td><?= e($cert['nama_perusahaan']) ?></td>
            <td><?= e($cert['tanggal_terbit'] ?? '-') ?></td>
            <td><span class="badge <?= e(status_badge_class($cert['status'])) ?>"><?= e($cert['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

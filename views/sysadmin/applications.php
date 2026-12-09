<div class="card">
  <div class="card-head"><h3>Data Lamaran Magang</h3><p>Seluruh pengajuan lamaran mahasiswa</p></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Mahasiswa</th><th>Posisi</th><th>Perusahaan</th><th>Status</th><th>Tanggal Apply</th></tr></thead>
      <tbody>
        <?php foreach ($applications as $a): ?>
          <tr>
            <td><?= e($a['nama_mahasiswa']) ?></td>
            <td><?= e($a['posisi']) ?></td>
            <td><?= e($a['nama_perusahaan']) ?></td>
            <td><span class="badge <?= e(status_badge_class($a['status'])) ?>"><?= e($a['status']) ?></span></td>
            <td><?= e($a['tanggal_apply']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

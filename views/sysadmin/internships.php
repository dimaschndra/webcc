<div class="card">
  <div class="card-head"><h3>Data Lowongan Magang</h3><p>Semua lowongan dari perusahaan mitra</p></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Posisi</th><th>Perusahaan</th><th>Lokasi</th><th>Durasi</th><th>Kuota</th><th>Deadline</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($internships as $i): ?>
          <tr>
            <td><?= e($i['posisi']) ?></td>
            <td><?= e($i['nama_perusahaan']) ?></td>
            <td><?= e($i['lokasi']) ?></td>
            <td><?= e($i['durasi']) ?></td>
            <td><?= (int) $i['kuota'] ?></td>
            <td><?= e($i['deadline']) ?></td>
            <td><span class="badge <?= e(status_badge_class($i['status'])) ?>"><?= e($i['status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

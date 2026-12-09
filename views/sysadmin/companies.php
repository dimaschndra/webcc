<div class="card">
  <div class="card-head"><h3>Data Perusahaan Mitra</h3><p>Seluruh perusahaan yang terdaftar pada NextIntern</p></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Nama Perusahaan</th><th>Industri</th><th>Lokasi</th><th>Verifikasi</th><th>Status Kemitraan</th></tr></thead>
      <tbody>
        <?php foreach ($companies as $c): ?>
          <tr>
            <td><?= e($c['nama_perusahaan']) ?></td>
            <td><?= e($c['industri']) ?></td>
            <td><?= e($c['lokasi']) ?></td>
            <td><span class="badge <?= $c['is_verified'] ? 'badge-green' : 'badge-blue' ?>"><?= $c['is_verified'] ? 'Verified' : 'Pending' ?></span></td>
            <td><span class="badge <?= e(status_badge_class($c['partnership_status'])) ?>"><?= e($c['partnership_status']) ?></span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

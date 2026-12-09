<article class="card">
  <div class="card-head">
    <h3 class="card-title">Sertifikat Magang</h3>
    <p class="card-desc">Daftar sertifikat resmi setelah menyelesaikan program magang</p>
  </div>
  <div class="card-body">
    <?php if (count($certificates) > 0): ?>
      <?php foreach ($certificates as $cert): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($cert['posisi']) ?></strong> — <?= e($cert['nama_perusahaan']) ?></p>
            <small>No. Sertifikat: <?= e($cert['nomor_sertifikat']) ?></small>
            <small>Tanggal Terbit: <?= e($cert['tanggal_terbit'] ?? '-') ?></small>
          </div>
          <span class="badge <?= e(status_badge_class($cert['status'])) ?>"><?= e($cert['status']) ?></span>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada sertifikat yang diterbitkan untuk akun Anda.</p>
    <?php endif; ?>
  </div>
</article>

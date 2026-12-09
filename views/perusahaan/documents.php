<article class="card">
  <div class="card-head">
    <h3 class="card-title">Dokumen Pelamar</h3>
    <p class="card-desc">Berkas pendukung yang diunggah oleh kandidat</p>
  </div>
  <div class="card-body">
    <?php if (count($documents) > 0): ?>
      <?php foreach ($documents as $doc): ?>
        <div class="activity-row">
          <div>
            <p><strong><?= e($doc['nama_file']) ?></strong> (<?= e($doc['tipe_dokumen']) ?>)</p>
            <small><?= e($doc['nama_mahasiswa']) ?> • <?= e($doc['posisi']) ?></small>
            <small>Diunggah: <?= e($doc['uploaded_at']) ?></small>
          </div>
          <span class="badge <?= e(status_badge_class($doc['application_status'])) ?>"><?= e($doc['application_status']) ?></span>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada dokumen pelamar yang diunggah.</p>
    <?php endif; ?>
  </div>
</article>

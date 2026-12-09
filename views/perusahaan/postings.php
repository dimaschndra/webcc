<div style="margin-bottom:24px"><h1 class="page-title">Membuka Lowongan Magang</h1><p class="page-subtitle">Tambah, edit, dan tutup informasi lowongan magang yang ditampilkan kepada mahasiswa.</p></div>

<article class="card filter-card" style="margin-bottom:22px">
  <div class="card-body">
    <form method="GET" action="<?= e(url('/perusahaan/postings')) ?>" class="grid grid-2" style="gap:12px">
      <div class="input-icon">
        <span class="prefix">⌕</span>
        <input class="input" name="q" value="<?= e($keyword ?? '') ?>" placeholder="Cari posisi atau bidang magang...">
      </div>
      <div style="display:flex;gap:10px">
        <select class="select" name="status">
          <option value="">Semua Status</option>
          <option value="active" <?= ($status ?? '') === 'active' ? 'selected' : '' ?>>Aktif</option>
          <option value="closed" <?= ($status ?? '') === 'closed' ? 'selected' : '' ?>>Ditutup</option>
          <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draf</option>
        </select>
        <button class="btn" type="submit">Filter</button>
      </div>
    </form>
  </div>
</article>

<div style="display:flex;justify-content:space-between;gap:14px;align-items:center;margin-bottom:18px;flex-wrap:wrap">
  <p class="muted" style="margin:0"><?= count($postings) ?> lowongan tersedia</p>
  <a class="btn" href="<?= e(url('/perusahaan/postings/create')) ?>">+ Tambah Lowongan</a>
</div>

<div class="grid grid-2">
  <?php foreach ($postings as $job): ?>
  <article class="card card-hover">
      <div class="card-head">
          <div style="display:flex;justify-content:space-between;gap:16px">
              <div>
                  <h3 class="card-title"><?= e($job['posisi']) ?></h3>
                  <p class="card-desc"><?= e(substr($job['deskripsi'], 0, 50)) ?>...</p>
              </div>
              <span class="badge <?= e(status_badge_class($job['status'])) ?>"><?= e($job['status']) ?></span>
          </div>
      </div>
      <div class="card-body">
          <div class="info-list">
              <div class="info-line">⌖ <?= e($job['lokasi']) ?></div>
              <div class="info-line">📅 Durasi: <?= e($job['durasi']) ?></div>
              <div class="info-line">▣ Kuota: <?= e($job['kuota']) ?> orang</div>
              <div class="info-line">📅 Deadline: <?= e($job['deadline']) ?></div>
          </div>
          <div class="actions-row" style="margin-top:18px">
              <a class="btn btn-mini btn-soft" href="<?= e(url('/perusahaan/postings/' . $job['id'] . '/edit')) ?>">Edit</a>
              <form method="POST" action="<?= e(url('/perusahaan/postings/' . $job['id'] . '/delete')) ?>" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?');">
                <button type="submit" class="btn btn-mini btn-red">Hapus</button>
              </form>
              <a class="btn btn-mini btn-gray" href="<?= e(url('/perusahaan/applications')) ?>">Lihat Pelamar</a>
          </div>
      </div>
  </article>
  <?php endforeach; ?>
</div>

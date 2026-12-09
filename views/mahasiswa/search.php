<article class="card filter-card" style="margin-bottom:22px">
  <div class="card-body">
    <form method="GET" action="<?= e(url('/mahasiswa/search')) ?>" class="grid grid-2" style="gap:12px">
      <div class="input-icon">
        <span class="prefix">⌕</span>
        <input class="input" name="q" value="<?= e($keyword ?? '') ?>" placeholder="Cari posisi, perusahaan, atau industri...">
      </div>
      <div style="display:flex;gap:10px">
        <input class="input" name="lokasi" value="<?= e($location ?? '') ?>" placeholder="Lokasi...">
        <button class="btn" type="submit">Cari</button>
      </div>
    </form>
  </div>
</article>

<p class="muted" style="margin:0 0 18px"><?= count($lowongan) ?> lowongan tersedia</p>

<div class="grid grid-3">
  <?php foreach ($lowongan as $job): ?>
  <a class="card card-hover company-card" href="<?= e(url('/mahasiswa/apply/' . $job['id'])) ?>">
    <div class="card-body">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:18px">
        <div class="iconbox square">▦</div><span class="chev">›</span>
      </div>
      <h3 class="card-title"><?= e($job['posisi']) ?></h3>
      <p class="card-desc"><?= e($job['nama_perusahaan']) ?> (<?= e($job['industri']) ?>)</p>
      <div class="company-meta">⌖ <?= e($job['lokasi']) ?> | 📅 <?= e($job['durasi']) ?></div>
      <div class="count-box"><strong><?= e($job['kuota']) ?></strong><span>Kuota Tersedia</span></div>
    </div>
  </a>
  <?php endforeach; ?>
</div>

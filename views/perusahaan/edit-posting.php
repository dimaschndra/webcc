<a class="btn btn-soft" href="<?= e(url('/perusahaan/postings')) ?>" style="margin-bottom:18px">← Batal & Kembali</a>
<div class="grid grid-2" style="align-items:start">
  <article class="card form-panel">
    <div class="card-head"><h3 class="card-title">Edit Lowongan Magang</h3><p class="card-desc">Perbarui informasi untuk lowongan <?= e($job['posisi']) ?></p></div>
    <div class="card-body">
      <form method="POST" action="<?= e(url('/perusahaan/postings/' . $job['id'] . '/edit')) ?>">
        <div class="form-row">
            <label class="label">Judul Posisi</label>
            <input class="input" name="posisi" value="<?= e($job['posisi']) ?>" required>
        </div>
        <div class="form-grid-2">
            <div class="form-row"><label class="label">Lokasi</label><input class="input" name="lokasi" value="<?= e($job['lokasi']) ?>" required></div>
            <div class="form-row"><label class="label">Durasi</label><input class="input" name="durasi" value="<?= e($job['durasi']) ?>" required></div>
        </div>
        <div class="form-grid-2">
            <div class="form-row"><label class="label">Kuota</label><input class="input" name="kuota" type="number" min="1" value="<?= e($job['kuota']) ?>" required></div>
            <div class="form-row"><label class="label">Deadline Pendaftaran</label><input class="input" name="deadline" type="date" value="<?= e($job['deadline']) ?>" required></div>
        </div>
        <div class="form-row">
            <label class="label">Status</label>
            <select name="status" class="select">
                <option value="active" <?= $job['status'] === 'active' ? 'selected' : '' ?>>Aktif (Terbuka)</option>
                <option value="closed" <?= $job['status'] === 'closed' ? 'selected' : '' ?>>Ditutup</option>
                <option value="draft" <?= $job['status'] === 'draft' ? 'selected' : '' ?>>Draf (Disembunyikan)</option>
            </select>
        </div>
        <div class="form-row">
            <label class="label">Deskripsi Lengkap & Persyaratan</label>
            <textarea class="textarea" name="deskripsi" rows="6" required><?= e($job['deskripsi']) ?></textarea>
        </div>
        <button class="btn btn-full" type="submit">Simpan Perubahan</button>
      </form>
    </div>
  </article>
</div>

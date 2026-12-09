<a class="btn btn-soft" href="<?= e(url('/perusahaan/postings')) ?>" style="margin-bottom:18px">← Kembali ke Lowongan</a>
<div class="grid grid-2" style="align-items:start">
  <article class="card form-panel">
    <div class="card-head"><h3 class="card-title">Buat Lowongan Magang Baru</h3><p class="card-desc">Lengkapi informasi agar mahasiswa memahami posisi yang ditawarkan.</p></div>
    <div class="card-body">
      <form method="POST" action="<?= e(url('/perusahaan/postings/create')) ?>">
        <div class="form-row"><label class="label">Judul Posisi</label><input class="input" name="posisi" placeholder="Contoh: Frontend Developer Intern" required></div>
        <div class="form-grid-2">
            <div class="form-row"><label class="label">Lokasi</label><input class="input" name="lokasi" placeholder="Jakarta" required></div>
            <div class="form-row"><label class="label">Durasi</label><input class="input" name="durasi" placeholder="6 bulan" required></div>
        </div>
        <div class="form-grid-2">
            <div class="form-row"><label class="label">Kuota</label><input class="input" name="kuota" type="number" min="1" value="1" required></div>
            <div class="form-row"><label class="label">Deadline Pendaftaran</label><input class="input" name="deadline" type="date" required></div>
        </div>
        <div class="form-row"><label class="label">Deskripsi Lengkap & Persyaratan</label><textarea class="textarea" name="deskripsi" rows="6" required></textarea></div>
        <button class="btn btn-full" type="submit">Simpan & Terbitkan Lowongan</button>
      </form>
    </div>
  </article>
  <aside class="card">
    <div class="card-head"><h3 class="card-title">Panduan Membuka Lowongan</h3><p class="card-desc">Informasi ini akan terlihat oleh mahasiswa setelah lowongan diterbitkan.</p></div>
    <div class="card-body">
      <ul class="check-list">
        <li>Tulis judul posisi dengan jelas dan sesuai kebutuhan perusahaan.</li>
        <li>Tambahkan durasi, lokasi, kuota, dan batas pendaftaran.</li>
        <li>Gunakan persyaratan yang spesifik agar kandidat lebih relevan.</li>
        <li>Lowongan aktif akan masuk ke halaman pencarian mahasiswa.</li>
      </ul>
      <div class="info-blue" style="margin-top:18px">💡 Setelah disimpan, lowongan akan langsung tersedia bagi mahasiswa untuk dilamar.</div>
    </div>
  </aside>
</div>

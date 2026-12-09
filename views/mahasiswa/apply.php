<a class="btn btn-soft" href="<?= e(url('/mahasiswa/search')) ?>" style="margin-bottom:18px">← Kembali ke Pencarian</a>

<?php if ($success): ?>
    <div style="padding:15px; background:#dcfce7; color:#166534; border-radius:8px; margin-bottom:20px;">
        Lamaran Anda berhasil dikirim dan sedang menunggu verifikasi Universitas! <a href="<?= e(url('/mahasiswa/dashboard')) ?>">Kembali ke Dashboard</a>
    </div>
<?php else: ?>
    <div class="grid grid-2" style="align-items:start">
        <article class="card">
            <div class="card-head"><h3 class="card-title">Form Pendaftaran</h3><p class="card-desc">Lengkapi data untuk melamar posisi ini</p></div>
            <div class="card-body">
                <form method="POST" action="<?= e(url('/mahasiswa/apply/' . $job['id'])) ?>">
                    <div class="form-row"><label class="label">Nama Lengkap</label><input class="input" value="<?= e($profile['nama']) ?>" disabled></div>
                    <div class="form-row"><label class="label">NIM</label><input class="input" value="<?= e($profile['nim']) ?>" disabled></div>
                    <div class="form-row"><label class="label">Program Studi</label><input class="input" value="<?= e($profile['program_studi']) ?>" disabled></div>
                    <div class="form-row">
                        <label class="label">Alasan Mendaftar</label>
                        <textarea class="textarea" name="alasan" rows="5" placeholder="Tuliskan motivasi Anda..." required></textarea>
                    </div>
                    <div class="upload-grid">
                        <div class="upload-box"><div class="upicon">⇧</div><strong>CV & Transkrip (Demo)</strong><p class="muted">Akan diambil dari profil</p></div>
                    </div>
                    <button class="btn btn-full" style="margin-top:18px" type="submit">Kirim Lamaran</button>
                </form>
            </div>
        </article>

        <aside class="card">
            <div class="card-head"><h3 class="card-title">Ringkasan Lowongan</h3></div>
            <div class="card-body">
                <h4 style="margin:0 0 4px"><?= e($job['posisi']) ?></h4>
                <p class="muted" style="margin-top:0"><?= e($job['nama_perusahaan']) ?></p>
                <div class="step-list">
                    <div class="step"><span class="num">1</span><p style="margin:0">Isi motivasi pendaftaran</p></div>
                    <div class="step"><span class="num">2</span><p style="margin:0">Lamaran diverifikasi oleh admin universitas (university_review)</p></div>
                    <div class="step"><span class="num">3</span><p style="margin:0">Lamaran masuk ke perusahaan untuk direview (company_review)</p></div>
                </div>
            </div>
        </aside>
    </div>
<?php endif; ?>

<section class="auth-card">
  <div class="auth-logo">🎓</div>
  <h1>Selamat Datang di NextIntern</h1>
  <p class="subtitle">Sistem Informasi Magang Terpadu</p>

  <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
  <?php endif; ?>

  <?php if (!empty($msg)): ?>
      <div class="alert alert-success"><?= e($msg) ?></div>
  <?php endif; ?>

  <form method="POST" action="<?= e(url('/login')) ?>">
    <div class="form-row">
      <label class="label" for="email">Email</label>
      <input class="input" id="email" name="email" type="email" placeholder="contoh@test.com" value="<?= e($old_email ?? '') ?>" required>
    </div>
    <div class="form-row">
      <label class="label" for="password">Password</label>
      <input class="input" id="password" name="password" type="password" placeholder="••••••••" required>
    </div>
    <button class="btn btn-full" type="submit">Masuk</button>
  </form>

  <p class="auth-link">Belum punya akun? <a href="<?= e(url('/register')) ?>">Daftar sekarang</a></p>

  <div class="demo-box" style="margin-top:20px;">
    <p style="margin-bottom:8px"><strong>Akun Demo (Password: password)</strong></p>
    <ul style="list-style:none; padding:0; margin:0; font-size:13px; color:#4b5563; line-height:1.6">
        <li><strong>Mahasiswa:</strong> mahasiswa@test.com</li>
        <li><strong>Perusahaan:</strong> perusahaan@test.com</li>
        <li><strong>Admin Univ:</strong> admin@test.com</li>
        <li><strong>Sysadmin:</strong> sysadmin@test.com</li>
    </ul>
  </div>

  <a href="<?= e(url('/setup')) ?>" class="btn-setup">🛠️ Update / Reset Database</a>
</section>

<section class="auth-card" style="width:min(560px,100%)">
  <div class="auth-logo">🎓</div>
  <h1>Buat Akun Mahasiswa</h1>
  <p class="subtitle">Daftarkan diri Anda untuk melamar magang</p>

  <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
  <?php endif; ?>
  <?php if (!empty($msg)): ?>
      <div class="alert alert-success"><?= e($msg) ?></div>
  <?php endif; ?>

  <form method="POST" action="<?= e(url('/register')) ?>">
    <div class="auth-grid">
      <div class="form-row">
        <label class="label" for="nama">Nama Lengkap</label>
        <input class="input" name="nama" id="nama" type="text" placeholder="Budi Santoso" value="<?= e($old_nama ?? '') ?>" required>
      </div>
      <div class="form-row">
        <label class="label" for="role">Role</label>
        <select class="select" id="role" disabled>
            <option selected>Mahasiswa</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <label class="label" for="email">Email</label>
      <input class="input" name="email" id="email" type="email" placeholder="mahasiswa@example.com" value="<?= e($old_email ?? '') ?>" required>
    </div>
    <div class="auth-grid">
      <div class="form-row">
        <label class="label" for="pass">Password</label>
        <input class="input" name="password" id="pass" type="password" placeholder="••••••••" required>
      </div>
      <div class="form-row">
        <label class="label" for="confirm">Konfirmasi Password</label>
        <input class="input" name="confirm" id="confirm" type="password" placeholder="••••••••" required>
      </div>
    </div>
    <button class="btn btn-full" type="submit">Daftar Sekarang</button>
  </form>

  <p class="auth-link">Sudah punya akun? <a href="<?= e(url('/login')) ?>">Masuk di sini</a></p>
</section>

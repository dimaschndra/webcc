<aside class="sidebar">
  <nav>
    <a class="nav-item <?= is_active_route('/mahasiswa/dashboard') ?>" href="<?= e(url('/mahasiswa/dashboard')) ?>"><span>⌂</span> Beranda</a>
    <a class="nav-item <?= is_active_route('/mahasiswa/search') ?>" href="<?= e(url('/mahasiswa/search')) ?>"><span>⌕</span> Cari Lowongan</a>
    <a class="nav-item <?= is_active_route('/mahasiswa/applications') ?>" href="<?= e(url('/mahasiswa/applications')) ?>"><span>▤</span> Lamaran Saya</a>
    <a class="nav-item <?= is_active_route('/mahasiswa/alumni') ?>" href="<?= e(url('/mahasiswa/alumni')) ?>"><span>☷</span> Alumni Network</a>
    <a class="nav-item <?= is_active_route('/mahasiswa/certificates') ?>" href="<?= e(url('/mahasiswa/certificates')) ?>"><span>◇</span> Sertifikat</a>
    <div class="nav-divider"></div>
    <a class="nav-item logout" href="<?= e(url('/logout')) ?>"><span>↩</span> Keluar</a>
  </nav>
</aside>

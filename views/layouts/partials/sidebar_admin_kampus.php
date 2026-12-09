<aside class="sidebar">
  <nav>
    <a class="nav-item <?= is_active_route('/admin-kampus/dashboard') ?>" href="<?= e(url('/admin-kampus/dashboard')) ?>"><span>⌂</span> Beranda</a>
    <a class="nav-item <?= is_active_route('/admin-kampus/verifikasi') ?>" href="<?= e(url('/admin-kampus/verifikasi')) ?>"><span>✓</span> Verifikasi Lamaran</a>
    <a class="nav-item <?= is_active_route('/admin-kampus/monitoring') ?>" href="<?= e(url('/admin-kampus/monitoring')) ?>"><span>↗</span> Monitor Magang</a>
    <a class="nav-item <?= is_active_route('/admin-kampus/mitra') ?>" href="<?= e(url('/admin-kampus/mitra')) ?>"><span>▦</span> Kelola Mitra</a>
    <a class="nav-item <?= is_active_route('/admin-kampus/laporan') ?>" href="<?= e(url('/admin-kampus/laporan')) ?>"><span>▤</span> Laporan</a>
    <div class="nav-divider"></div>
    <a class="nav-item logout" href="<?= e(url('/logout')) ?>"><span>↩</span> Keluar</a>
  </nav>
</aside>

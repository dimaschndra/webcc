<aside class="sidebar">
  <nav>
    <a class="nav-item <?= is_active_route('/perusahaan/dashboard') ?>" href="<?= e(url('/perusahaan/dashboard')) ?>"><span>⌂</span> Beranda</a>
    <a class="nav-item <?= is_active_route('/perusahaan/postings') ?>" href="<?= e(url('/perusahaan/postings')) ?>"><span>▦</span> Membuka Lowongan</a>
    <a class="nav-item <?= is_active_route('/perusahaan/applications') ?>" href="<?= e(url('/perusahaan/applications')) ?>"><span>▤</span> Daftar Pelamar</a>
    <a class="nav-item <?= is_active_route('/perusahaan/documents') ?>" href="<?= e(url('/perusahaan/documents')) ?>"><span>☷</span> Dokumen Pelamar</a>
    <a class="nav-item <?= is_active_route('/perusahaan/selection') ?>" href="<?= e(url('/perusahaan/selection')) ?>"><span>✓</span> Hasil Seleksi</a>
    <div class="nav-divider"></div>
    <a class="nav-item logout" href="<?= e(url('/logout')) ?>"><span>↩</span> Keluar</a>
  </nav>
</aside>

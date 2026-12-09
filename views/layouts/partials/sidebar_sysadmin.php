<aside class="sidebar">
  <div class="sidebar-header">
    <div class="brand-logo">🏆</div>
    <div class="brand-text"><strong>NextIntern</strong><span>SysAdmin</span></div>
  </div>
  <nav class="sidebar-nav">
    <a href="<?= e(url('/sysadmin/dashboard')) ?>" class="nav-item <?= is_active_route('/sysadmin/dashboard') ?>">⌂ Dashboard</a>
    <a href="<?= e(url('/sysadmin/users')) ?>" class="nav-item <?= is_active_route('/sysadmin/users') ?>">👥 Data Pengguna</a>
    <a href="<?= e(url('/sysadmin/companies')) ?>" class="nav-item <?= is_active_route('/sysadmin/companies') ?>">🏢 Data Perusahaan</a>
    <a href="<?= e(url('/sysadmin/internships')) ?>" class="nav-item <?= is_active_route('/sysadmin/internships') ?>">💼 Data Lowongan</a>
    <a href="<?= e(url('/sysadmin/applications')) ?>" class="nav-item <?= is_active_route('/sysadmin/applications') ?>">📄 Data Lamaran</a>
    <a href="<?= e(url('/sysadmin/active-interns')) ?>" class="nav-item <?= is_active_route('/sysadmin/active-interns') ?>">🚀 Magang Aktif</a>
    <a href="<?= e(url('/sysadmin/certificates')) ?>" class="nav-item <?= is_active_route('/sysadmin/certificates') ?>">🎓 Sertifikat</a>
    <div class="nav-divider"></div>
    <a href="<?= e(url('/logout')) ?>" class="nav-item text-red">↩ Keluar</a>
  </nav>
</aside>

<?php
$role = $_SESSION['user']['role'] ?? 'mahasiswa';
$cssFile = match ($role) {
    'mahasiswa'    => 'css/mahasiswa.css',
    'perusahaan'   => 'css/perusahaan.css',
    'admin_kampus' => 'css/admin_kampus.css',
    'admin_sistem' => 'css/sysadmin.css',
    default        => 'css/mahasiswa.css',
};
$roleLabel = match ($role) {
    'mahasiswa'    => 'Mahasiswa',
    'perusahaan'   => 'Perusahaan Mitra',
    'admin_kampus' => 'Admin Universitas',
    'admin_sistem' => 'Admin Sistem',
    default        => '',
};
$displayName = $profile['nama'] ?? ($profile['nama_perusahaan'] ?? 'Pengguna');
$avatarIcon = match ($role) {
    'mahasiswa'    => '👤',
    'perusahaan'   => '▦',
    'admin_kampus' => '🏛️',
    'admin_sistem' => strtoupper(substr($displayName, 0, 1)),
    default        => '👤',
};
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'NextIntern') ?></title>
  <link rel="stylesheet" href="<?= e(asset($cssFile)) ?>">
</head>
<body class="<?= $role === 'perusahaan' ? 'role-company' : '' ?>">
<?php if ($role === 'admin_sistem'): ?>
<div class="app-shell">
  <?php require __DIR__ . '/partials/sidebar_sysadmin.php'; ?>
  <main class="main-content">
    <header class="topbar">
      <div class="page-title">
        <h1><?= e($pageTitle ?? 'Dashboard Admin Sistem') ?></h1>
        <p><?= e($subtitle ?? 'Kelola sistem dari sisi teknis dan operasional') ?></p>
      </div>
      <div class="topbar-actions">
        <div class="user-menu">
          <div class="avatar"><?= e($avatarIcon) ?></div>
          <div class="user-info"><strong><?= e($displayName) ?></strong><span>Admin Sistem</span></div>
        </div>
      </div>
    </header>
    <div class="page-body">
      <?= $content ?>
    </div>
  </main>
</div>
<?php else: ?>
<div class="app-shell">
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand"><h1>NextIntern</h1><p><?= e($roleLabel) ?></p></div>
      <div class="top-actions">
        <button class="notif" aria-label="Notifikasi">⌕</button>
        <div class="user-pill">
          <div class="avatar"><?= e($avatarIcon) ?></div>
          <div><strong><?= e($displayName) ?></strong><span><?= e($role === 'admin_kampus' ? 'Biro Magang Kampus' : $roleLabel) ?></span></div>
        </div>
      </div>
    </div>
  </header>
  <div class="main-wrap">
    <?php
    $sidebarPartial = match ($role) {
        'perusahaan'   => __DIR__ . '/partials/sidebar_perusahaan.php',
        'admin_kampus' => __DIR__ . '/partials/sidebar_admin_kampus.php',
        default        => __DIR__ . '/partials/sidebar_mahasiswa.php',
    };
    require $sidebarPartial;
    ?>
    <main class="content">
      <section class="crumbbar">
        <div class="breadcrumbs">
          ⌂
          <?php foreach ($breadcrumbs ?? [] as $crumb): ?>
            ›
            <?php if (!empty($crumb['url'])): ?>
              <a href="<?= e(url($crumb['url'])) ?>"><?= e($crumb['label']) ?></a>
            <?php else: ?>
              <span><?= e($crumb['label']) ?></span>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <h2><?= e($pageTitle ?? 'Dashboard') ?></h2>
      </section>
      <section class="page-content">
        <div class="max">
          <?= $content ?>
        </div>
      </section>
    </main>
  </div>
</div>
<?php endif; ?>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>

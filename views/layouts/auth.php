<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'NextIntern') ?></title>
  <link rel="stylesheet" href="<?= e(asset('css/mahasiswa.css')) ?>">
  <style>
      .alert { padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 14px;}
      .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #f87171;}
      .alert-success { background: #dcfce7; color: #166534; border: 1px solid #4ade80;}
      .btn-setup { display: inline-block; width: 100%; text-align: center; margin-top: 15px; padding: 10px; background: #f3f4f6; color: #374151; text-decoration: none; border-radius: 6px; font-weight: 500; border: 1px solid #d1d5db;}
      .btn-setup:hover { background: #e5e7eb; }
      .auth-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
      @media (max-width: 480px) { .auth-grid { grid-template-columns: 1fr; gap: 0; } }
  </style>
</head>
<body>
  <main class="auth-page">
    <?= $content ?>
  </main>
</body>
</html>

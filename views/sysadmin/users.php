<div class="card">
  <div class="card-head"><h3>Data Pengguna</h3><p>Kelola status akun pengguna di seluruh peran</p></div>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= e($u['display_name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['role']) ?></td>
            <td><span class="badge <?= e(status_badge_class($u['status'])) ?>"><?= e($u['status']) ?></span></td>
            <td>
              <form method="POST" action="<?= e(url('/sysadmin/users/' . $u['id'] . '/toggle')) ?>" style="display:inline">
                <button type="submit" class="btn btn-sm"><?= $u['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
require __DIR__ . '/user_data.php';

$active = 'users.php';
$title = 'Users';
require __DIR__ . '/header.php';
?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
  <h1 class="mb-0">Users</h1>
  <a class="btn admin-primary" href="user_edit.php">Add user</a>
</div>
<p class="admin-muted">Manage demo users and assign their roles for this admin session.</p>
<?php adminNotice(); ?>
<div class="admin-panel">
  <h2 class="h5">User list</h2>
  <div class="table-responsive">
    <table class="table table-dark align-middle mb-0">
      <thead><tr><th scope="col">Full name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($users as $userId => $entry): ?>
          <tr>
            <th scope="row"><?= e($entry['name']) ?></th>
            <td><?= e($entry['email']) ?></td>
            <td><?= e($entry['role']) ?></td>
            <td><a class="btn btn-sm btn-outline-light" href="user_edit.php?edit=<?= rawurlencode($userId) ?>" aria-label="Edit <?= e($entry['name']) ?>">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>

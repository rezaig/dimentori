<?php
require __DIR__ . '/user_data.php';

$active = 'users.php';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = $isPost ? inputText($_POST, 'id') : inputText($_GET, 'edit');
if ($id !== '' && !isset($users[$id])) {
  http_response_code(404);
  exit('User not found.');
}
$user = $users[$id] ?? ['name' => '', 'email' => '', 'role' => 'Author'];

if ($isPost) {
  $user['name'] = inputText($_POST, 'name');
  $user['email'] = inputText($_POST, 'email');
  $user['role'] = inputText($_POST, 'role');
  $password = $_POST['password'] ?? '';

  if ($user['name'] === '' || strlen($user['name']) > 200 || strlen($user['email']) > 254
    || !filter_var($user['email'], FILTER_VALIDATE_EMAIL) || !in_array($user['role'], $roles, true)) {
    $error = 'Enter a full name, valid email address, and role.';
  } elseif (!is_string($password) || ($id === '' && $password === '') || strlen($password) > 72 || str_contains($password, "\0")) {
    $error = 'Enter a password of up to 72 bytes.';
  } else {
    foreach ($users as $existingId => $existingUser) {
      if ($existingId !== $id && strcasecmp($existingUser['email'], $user['email']) === 0) {
        $error = 'This email address is already in use.';
        break;
      }
    }
  }

  if (!isset($error)) {
    if ($password !== '') {
      $user['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
    }
    $users[$id === '' ? bin2hex(random_bytes(16)) : $id] = $user;
    notifyAdmin($id === '' ? 'User added.' : 'User updated.', 'users.php');
  }
}
$title = $id === '' ? 'Add user' : 'Edit user';
$showMockFormNotice = $id !== '';
require __DIR__ . '/header.php';
?>
<a class="d-inline-block mb-3" href="users.php"><span aria-hidden="true">←</span> Back to Users</a>
<h1 class="mb-4"><?= e($title) ?></h1>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
<div class="admin-panel">
  <form method="post" action="user_edit.php" class="row g-3">
    <?php tokenField(); ?>
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <label class="col-md-6">Full name
      <input class="form-control" name="name" value="<?= e($user['name']) ?>" maxlength="200" required>
    </label>
    <label class="col-md-6">Email
      <input class="form-control" type="email" name="email" value="<?= e($user['email']) ?>" maxlength="254" required>
    </label>
    <label class="col-md-6">Role
      <select class="form-select" name="role" required>
        <?php foreach ($roles as $role): ?>
          <option <?= $user['role'] === $role ? 'selected' : '' ?>><?= e($role) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="col-md-6">Password
      <input class="form-control" type="password" name="password" autocomplete="new-password" <?= $id === '' ? 'required' : 'aria-describedby="password-help"' ?>>
      <?php if ($id !== ''): ?><small id="password-help">Leave blank to keep the current password.</small><?php endif; ?>
    </label>
    <div class="col-12 d-flex gap-2">
      <button class="btn admin-primary"><?= $id === '' ? 'Add user' : 'Save changes' ?></button>
      <a class="btn btn-outline-light" href="users.php">Cancel</a>
    </div>
  </form>
</div>
<?php if ($id !== ''): ?>
  <details class="admin-panel mt-4">
    <summary>Danger zone</summary>
    <form method="post" data-mock-form class="mt-3">
      <button class="btn btn-outline-danger" type="submit"
        data-delete-confirm="Delete “<?= e($user['name']) ?>”?" data-delete-requires-text>Delete user</button>
    </form>
    <p class="alert alert-info mt-3 mb-0" role="status" data-mock-notice hidden></p>
  </details>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>

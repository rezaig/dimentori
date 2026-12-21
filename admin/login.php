<?php
require __DIR__ . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['logout'])) {
    unset($_SESSION['admin']);
    session_regenerate_id(true);
    go('login.php');
  }
  if (($_POST['email'] ?? '') === 'admin@dimentori.test' && ($_POST['password'] ?? '') === 'demo-admin') {
    session_regenerate_id(true);
    $_SESSION = ['admin' => true];
    go('index.php');
  }
  $error = 'Incorrect email or password.';
}
if (!empty($_SESSION['admin'])) {
  go('index.php');
}
$title = 'Log in';
require __DIR__ . '/header.php';
?>
<div class="admin-panel login-panel mx-auto">
  <h1 class="h3">Admin login</h1>
  <p class="admin-muted">Demo account <strong>admin@dimentori.test</strong> / <strong>demo-admin</strong></p>
  <?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="d-grid gap-3">
    <?php tokenField(); ?>
    <label>Email<input class="form-control" type="email" name="email" autocomplete="username" required></label>
    <label>Password<input class="form-control" type="password" name="password" autocomplete="current-password" required></label>
    <button class="btn admin-primary">Log in</button>
  </form>
  <a class="d-inline-block mt-4" href="../home.php">Back to the homepage</a>
</div>
<?php require __DIR__ . '/footer.php'; ?>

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
    $_SESSION['admin'] = true;
    go('index.php');
  }
  $error = 'Email atau kata sandi salah.';
}
if (!empty($_SESSION['admin'])) {
  go('index.php');
}
$title = 'Masuk';
require __DIR__ . '/header.php';
?>
<div class="admin-panel login-panel mx-auto">
  <h1 class="h3">Masuk ke admin</h1>
  <p class="admin-muted">Akun demo <strong>admin@dimentori.test</strong> / <strong>demo-admin</strong></p>
  <?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="d-grid gap-3">
    <?php tokenField(); ?>
    <label>Email<input class="form-control" type="email" name="email" autocomplete="username" required></label>
    <label>Kata sandi<input class="form-control" type="password" name="password" autocomplete="current-password" required></label>
    <button class="btn admin-primary">Masuk</button>
  </form>
  <a class="d-inline-block mt-4" href="../home.php">Kembali ke halaman depan</a>
</div>
<?php require __DIR__ . '/footer.php'; ?>

<?php
$pageTitle = $authHeading;
require __DIR__ . '/header.php';
?>

<main class="auth-layout">
  <div class="auth-brand">
    <a class="navbar-brand logo p-0 text-reset" href="home.php">
      <img src="assets/img/logo.png" alt="">
      Dimentori
    </a>
    <div class="auth-brand-copy">
      <p class="auth-tagline">Build skills.<br><span>Write better code.</span></p>
      <p class="mb-0">Learn by building, with practical programming courses you can take at your own pace.</p>
    </div>
    <p class="auth-copyright small mb-0">Copyright &copy; 2024 Dimentori</p>
  </div>
  <div class="auth-content">
    <section class="auth-panel" aria-labelledby="auth-heading">
      <a class="d-inline-block mb-3" href="home.php"><span aria-hidden="true">←</span> Back to home</a>
      <h1 id="auth-heading"><?= $authHeading ?></h1>
      <p class="auth-description"><?= $authDescription ?></p>

      <?php if ($authPage === 'login'): ?>
        <p>Demo account demo@dimentori.com / demo1234</p>
      <?php endif; ?>

      <form method="post" id="auth-form" class="auth-form">
        <?php if ($authPage === 'login'): ?>
          <input type="hidden" name="token" value="<?= accountEscape(accountToken()) ?>">
        <?php endif; ?>
        <?php if ($authPage === 'signup'): ?>
          <div>
            <label for="auth-name" class="form-label">Full name</label>
            <input id="auth-name" class="form-control" type="text" autocomplete="name" required>
          </div>
        <?php endif; ?>
        <div>
          <label for="auth-email" class="form-label">Email address</label>
          <input id="auth-email" class="form-control" type="email" autocomplete="email"<?= $authPage === 'login' ? ' name="email"' : '' ?> required>
        </div>
        <?php if ($authPage !== 'forgot_password'): ?>
          <div>
            <div class="auth-password-label">
              <label for="auth-password" class="form-label">Password</label>
              <?php if ($authPage === 'login'): ?>
                <a href="forgot_password.php">Forgot password?</a>
              <?php endif; ?>
            </div>
            <input id="auth-password" class="form-control" type="password"<?= $authPage === 'login' ? ' name="password"' : '' ?>
              autocomplete="<?= $authPage === 'signup' ? 'new-password' : 'current-password' ?>" required>
          </div>
        <?php endif; ?>
        <?php if ($authPage === 'signup'): ?>
          <div>
            <label for="auth-confirm-password" class="form-label">Confirm password</label>
            <input id="auth-confirm-password" class="form-control" type="password" autocomplete="new-password" required>
          </div>
        <?php endif; ?>
        <button type="submit" class="btn auth-submit"><?= $authButton ?></button>
        <p class="auth-feedback" id="auth-feedback" role="status"><?php
          if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
              echo $authFeedback;
          }
        ?></p>
      </form>

      <p class="auth-switch">
        <?php if ($authPage === 'login'): ?>
          New to Dimentori? <a href="signup.php">Create an account</a>
        <?php elseif ($authPage === 'signup'): ?>
          Already have an account? <a href="login.php">Log in</a>
        <?php else: ?>
          <a href="login.php"><span aria-hidden="true">←</span> Back to login</a>
        <?php endif; ?>
      </p>
    </section>
  </div>
</main>
<?php if ($authPage !== 'login'): ?>
  <script>
    document.getElementById('auth-form').addEventListener('submit', (event) => {
      event.preventDefault();
      const feedback = document.getElementById('auth-feedback');
      <?php if ($authPage === 'signup'): ?>
        const password = document.getElementById('auth-password');
        const confirmation = document.getElementById('auth-confirm-password');
        if (password.value !== confirmation.value) {
          feedback.textContent = 'Passwords do not match.';
          confirmation.focus();
          return;
        }
      <?php endif; ?>
      feedback.textContent = <?= json_encode($authFeedback) ?>;
    });
  </script>
<?php endif; ?>
</body>
</html>

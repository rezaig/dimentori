<?php
require __DIR__ . '/includes/account.php';

$learner = requireAccount();
$account = accountDetails();
$error = null;
$saved = $_SESSION['credentials_saved'] ?? false;
unset($_SESSION['credentials_saved']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
  $currentPassword = $_POST['current_password'] ?? null;
  $newPassword = $_POST['new_password'] ?? null;

  if (!validAccountPost()) {
    http_response_code(403);
    $error = 'Your session has expired. Please try again.';
  } elseif (!is_string($currentPassword) || !password_verify($currentPassword, $account['password_hash'])) {
    $error = 'Your current password is incorrect.';
  } elseif (
    !is_string($newPassword) ||
    mb_strlen($newPassword) < 8 || strlen($newPassword) > 72 || str_contains($newPassword, "\0")
  ) {
    $error = 'Use at least 8 characters and at most 72 bytes for your new password.';
  } else {
    $revision = (int) $account['credential_revision'];
    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
    $update = accountDatabase()->prepare(
      'UPDATE learner_account SET password_hash = ?, credential_revision = credential_revision + 1
       WHERE id = 1 AND credential_revision = ?'
    );
    $update->execute([$passwordHash, $revision]);

    if ($update->rowCount() === 1) {
      session_regenerate_id(true);
      $_SESSION['learner']['credential_revision'] = $revision + 1;
      $_SESSION['credentials_saved'] = true;
      unset($_SESSION['account_token']);
      header('Location: my_account.php', true, 303);
      exit;
    }

    $error = 'Your account changed in another session. Log in again to make changes.';
  }
}

$pageTitle = 'Account';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner account-settings">
    <?php require __DIR__ . '/partials/account_nav.php'; ?>
    <div class="account-settings-content">
      <header class="account-settings-header">
        <h1><?= accountEscape($pageTitle) ?></h1>
      </header>

      <form class="account-settings-form" method="post">
        <input type="hidden" name="token" value="<?= accountEscape(accountToken()) ?>">
        <?php if ($error !== null): ?>
          <p class="alert alert-danger mb-0" role="alert"><?= accountEscape($error) ?></p>
        <?php elseif ($saved): ?>
          <p class="alert alert-success mb-0" role="status">Password changed.</p>
        <?php endif; ?>

        <div>
          <label class="form-label" for="account-email">Email address</label>
          <input class="form-control" type="email" id="account-email" value="<?= accountEscape($account['email']) ?>" disabled>
        </div>

        <div class="account-settings-group">
          <label class="form-label" for="account-current-password">Current password</label>
          <input class="form-control" type="password" id="account-current-password" name="current_password"
            autocomplete="current-password" required>
        </div>

        <div>
          <label class="form-label" for="account-new-password">New password</label>
          <input class="form-control" type="password" id="account-new-password" name="new_password"
            autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="account-new-password-help" required>
          <p class="account-field-help" id="account-new-password-help">Use at least 8 characters.</p>
        </div>

        <button class="btn btn-brown" type="submit">Change password</button>
      </form>
    </div>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

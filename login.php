<?php
require __DIR__ . '/includes/account.php';

if (currentLearner() !== null) {
  header('Location: my_courses.php');
  exit;
}

$authPage = 'login';
$authHeading = 'Log in';
$authDescription = 'Enter your email and password to continue learning.';
$authButton = 'Log in';
$authFeedback = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
  $email = $_POST['email'] ?? null;
  $password = $_POST['password'] ?? null;

  if (!validAccountPost()) {
    http_response_code(403);
    $authFeedback = 'Your session has expired. Please try again.';
  } else {
    $account = accountDetails();
    if (
      is_string($email) && strcasecmp(trim($email), $account['email']) === 0
      && is_string($password) && password_verify($password, $account['password_hash'])
    ) {
      session_regenerate_id(true);
      $_SESSION['learner'] = [
        'credential_revision' => (int) $account['credential_revision'],
        'courses' => ['javascript-fundamentals' => []],
      ];
      unset($_SESSION['account_token']);
      header('Location: my_courses.php', true, 303);
      exit;
    }

    $authFeedback = 'Email or password is incorrect.';
  }
}

require __DIR__ . '/partials/auth_page.php';

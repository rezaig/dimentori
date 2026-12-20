<?php
session_start([
  'use_strict_mode' => true,
  'cookie_httponly' => true,
  'cookie_samesite' => 'Lax',
  'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

function accountDetails(): array
{
  return ($_SESSION['demo_account'] ?? []) + [
    'email' => 'demo@dimentori.com',
    'password_hash' => '$2y$10$ms91Dn2mHD1P8hn0BnuzyevhDGYc3Xhi8z5Frj1fu/z7YyauEYPFG',
    'full_name' => 'Demo Learner',
    'biography' => '',
    'photo' => null,
  ];
}

function accountEscape(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function accountToken(): string
{
  return $_SESSION['account_token'] ??= bin2hex(random_bytes(32));
}

function validAccountPost(): bool
{
  $token = $_POST['token'] ?? null;
  return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
    && is_string($token)
    && hash_equals(accountToken(), $token);
}

function currentLearner(): ?array
{
  if (!isset($_SESSION['learner'])) {
    return null;
  }

  $account = accountDetails();
  return [
    'name' => $account['full_name'],
    'has_photo' => $account['photo'] !== null,
  ] + $_SESSION['learner'];
}

function requireAccount(): array
{
  $learner = currentLearner();
  if ($learner === null) {
    header('Location: login.php');
    exit;
  }

  return $learner;
}

function profilePhotoUrl(array $learner): string
{
  return $learner['has_photo'] ? 'profile_photo.php' : 'assets/img/user.jpg';
}

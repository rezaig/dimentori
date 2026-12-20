<?php
require_once __DIR__ . '/account_store.php';

session_start([
  'use_strict_mode' => true,
  'cookie_httponly' => true,
  'cookie_samesite' => 'Lax',
  'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);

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
  if (($_SESSION['learner']['credential_revision'] ?? 1) !== (int) $account['credential_revision']) {
    unset($_SESSION['learner'], $_SESSION['account_token']);
    return null;
  }

  $_SESSION['learner']['name'] = $account['full_name'];
  $_SESSION['learner']['has_photo'] = (bool) $account['has_photo'];
  return $_SESSION['learner'];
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

<?php
session_name('dimentori_admin_demo');
session_start();

function e($value): string
{
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function go(string $page): void
{
  header('Location: ' . $page, true, 303);
  exit;
}

function requireAdmin(): void
{
  if (empty($_SESSION['admin'])) {
    go('login.php');
  }
}

$_SESSION['token'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['token'] ?? null) !== $_SESSION['token']) {
  http_response_code(403);
  exit('This form has expired. Reload the page.');
}

function tokenField(): void
{
  echo '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}

function notifyAdmin(string $message, string $page): void
{
  $_SESSION['notice'] = $message;
  go($page);
}

function adminNotice(): void
{
  if (isset($_SESSION['notice'])) {
    echo '<p class="alert alert-success" role="status">' . e($_SESSION['notice']) . '</p>';
    unset($_SESSION['notice']);
  }
}

function inputText(array $input, string $key): string
{
  return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
}

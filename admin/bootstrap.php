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
  exit('Formulir kedaluwarsa. Muat ulang halaman.');
}

function tokenField(): void
{
  echo '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}

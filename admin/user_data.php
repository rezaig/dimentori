<?php
require __DIR__ . '/bootstrap.php';
requireAdmin();

$roles = ['Administrator', 'Author'];
$users = &$_SESSION['users'];
$users ??= [
  'demo-admin' => ['name' => 'Demo Administrator', 'email' => 'admin@dimentori.test', 'role' => 'Administrator'],
  'demo-author' => ['name' => 'Demo Author', 'email' => 'author@dimentori.test', 'role' => 'Author'],
];

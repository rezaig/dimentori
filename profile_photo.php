<?php
require __DIR__ . '/includes/account.php';

requireAccount();
$photo = accountDetails()['photo'];
if ($photo === null) {
  header('Location: assets/img/user.jpg');
  exit;
}

header('Content-Type: image/webp');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
echo $photo;

<?php
require __DIR__ . '/includes/account.php';

$learner = requireAccount();
if (!$learner['has_photo']) {
  header('Location: assets/img/user.jpg');
  exit;
}

$photo = accountDatabase()->query('SELECT photo FROM learner_account WHERE id = 1')->fetchColumn();
header('Content-Type: image/webp');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
echo $photo;

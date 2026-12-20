<?php
require __DIR__ . '/includes/account.php';

if (!validAccountPost()) {
  http_response_code(403);
  exit('This request has expired. Return to the previous page and try again.');
}

if (($_POST['action'] ?? '') === 'logout') {
  $_SESSION = [];
  session_regenerate_id(true);
  header('Location: home.php', true, 303);
  exit;
}

http_response_code(400);

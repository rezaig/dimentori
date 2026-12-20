<?php
function accountDatabase(): PDO
{
  static $database = null;
  if ($database !== null) {
    return $database;
  }

  $directory = getenv('DIMENTORI_ACCOUNT_STORAGE') ?: dirname(__DIR__, 2)
    . '/.dimentori-account-' . substr(hash('sha256', dirname(__DIR__)), 0, 12);
  $previousUmask = umask(0077);
  try {
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
      throw new RuntimeException('Could not create account storage.');
    }

    $connection = new PDO('sqlite:' . $directory . '/account.sqlite');
    $connection->exec('PRAGMA busy_timeout = 5000');
    $connection->exec("CREATE TABLE IF NOT EXISTS learner_account (
      id INTEGER PRIMARY KEY CHECK (id = 1),
      email TEXT NOT NULL,
      password_hash TEXT NOT NULL,
      full_name TEXT NOT NULL,
      biography TEXT NOT NULL DEFAULT '',
      photo BLOB,
      credential_revision INTEGER NOT NULL DEFAULT 1
    )");
    if ($connection->query('SELECT id FROM learner_account WHERE id = 1')->fetchColumn() === false) {
      $seedAccount = $connection->prepare(
        'INSERT OR IGNORE INTO learner_account (id, email, password_hash, full_name) VALUES (1, ?, ?, ?)'
      );
      $seedAccount->execute([
        'demo@dimentori.com',
        '$2y$10$ebTPshEIDg2aDhgf6nzNRevf3PZ4KnJNvx9X2.wPKNWcX7ahWulvm',
        'Demo Learner',
      ]);
    }
    $database = $connection;
  } finally {
    umask($previousUmask);
  }

  return $database;
}

function accountDetails(): array
{
  static $details = null;
  return $details ??= accountDatabase()->query(
    'SELECT email, password_hash, full_name, biography, photo IS NOT NULL AS has_photo, credential_revision
     FROM learner_account WHERE id = 1'
  )->fetch(PDO::FETCH_ASSOC);
}

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Dimentori Admin</title>
  <link rel="icon" href="../favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="../assets/css/main.css" rel="stylesheet">
  <link href="admin.css" rel="stylesheet">
</head>
<body class="admin">
  <header class="admin-header">
    <div class="container d-flex flex-wrap align-items-center gap-3 py-3">
      <a class="navbar-brand logo p-0 me-auto" href="index.php">
        <img src="../assets/img/logo.png" alt="">
        Dimentori
      </a>
      <?php if (!empty($_SESSION['admin'])): ?>
        <nav class="d-flex flex-wrap gap-3" aria-label="Admin navigation">
          <?php foreach (['index.php' => 'Dashboard', 'courses.php' => 'Courses', 'categories.php' => 'Categories', 'topics.php' => 'Topics', 'users.php' => 'Users'] as $url => $label): ?>
            <a href="<?= $url ?>" <?= ($active ?? '') === $url ? 'aria-current="page"' : '' ?>><?= $label ?></a>
          <?php endforeach; ?>
        </nav>
        <form method="post" action="login.php">
          <?php tokenField(); ?>
          <button class="btn btn-outline-light btn-sm" name="logout" value="1">Log out</button>
        </form>
      <?php endif; ?>
    </div>
  </header>
  <main class="container py-4 py-md-5">

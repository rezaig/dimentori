<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Dimentori Admin</title>
  <link rel="icon" href="../favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="../assets/css/main.css" rel="stylesheet">
  <link href="../assets/vendor/quill/quill.core.css" rel="stylesheet">
  <?php if (!empty($enableCodeLanguages)): ?>
    <link href="../assets/vendor/highlight/github-dark.min.css" rel="stylesheet">
    <script src="../assets/vendor/highlight/highlight.min.js" defer></script>
  <?php endif; ?>
  <link href="admin.css?v=<?= filemtime(__DIR__ . '/admin.css') ?>" rel="stylesheet">
  <script src="https://kit.fontawesome.com/48869cea93.js" crossorigin="anonymous"></script>
  <script src="../assets/vendor/quill/quill.js" defer></script>
  <script src="rich_text.js?v=<?= filemtime(__DIR__ . '/rich_text.js') ?>" defer></script>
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
          <a href="index.php" <?= ($active ?? '') === 'index.php' ? 'aria-current="page"' : '' ?>>Dashboard</a>
          <a href="learners.php" <?= ($active ?? '') === 'learners.php' ? 'aria-current="page"' : '' ?>>Learners</a>
          <?php foreach ([
            'Course' => ['courses.php' => 'Courses', 'categories.php' => 'Categories', 'topics.php' => 'Topics', 'instructor.php' => 'Instructor'],
            'Blog' => ['post.php' => 'Posts', 'post_categories.php' => 'Post categories'],
          ] as $label => $links): ?>
            <?php $menuId = strtolower($label) . '-menu'; ?>
            <div class="position-relative">
              <button type="button" class="dropdown-toggle bg-transparent border-0 p-0 <?= isset($links[$active ?? '']) ? 'text-yellow' : 'text-reset' ?>" aria-expanded="false" aria-controls="<?= $menuId ?>" data-admin-menu><?= $label ?></button>
              <div id="<?= $menuId ?>" class="admin-panel position-absolute top-100 end-0 z-3 mt-2 p-3 text-nowrap" hidden>
                <?php foreach ($links as $url => $linkLabel): ?>
                  <a class="d-block py-1" href="<?= $url ?>" <?= ($active ?? '') === $url ? 'aria-current="page"' : '' ?>><?= $linkLabel ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
          <a href="faq.php" <?= ($active ?? '') === 'faq.php' ? 'aria-current="page"' : '' ?>>FAQ</a>
          <a href="users.php" <?= ($active ?? '') === 'users.php' ? 'aria-current="page"' : '' ?>>Users</a>
        </nav>
        <button class="admin-logout d-inline-flex align-items-center gap-2" type="button" id="logout-trigger" aria-haspopup="dialog">
          <span class="text-decoration-underline">Logout</span>
          <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
        </button>
      <?php endif; ?>
    </div>
  </header>
  <main class="container py-4 py-md-5">

<?php
$posts = require __DIR__ . '/data/blog_posts.php';
$slug = $_GET['post'] ?? null;
$post = is_string($slug) ? ($posts[$slug] ?? null) : null;
if ($post === null) {
  http_response_code(404);
}
$pageTitle = $post['title'] ?? 'Article not found';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <?php if ($post === null): ?>
      <h1 class="display-5">Article not found</h1>
    <?php else: ?>
      <article>
        <header class="blog-reading-width mb-4">
          <p class="text-yellow mb-2"><?= accountEscape($post['topic']) ?></p>
          <h1 class="display-4 mb-3"><?= accountEscape($post['title']) ?></h1>
          <p class="blog-muted small d-flex flex-wrap column-gap-3 row-gap-1 mb-2">
            <span>Published on <time datetime="<?= accountEscape($post['date']) ?>"><?= accountEscape(date('M j, Y', strtotime($post['date']))) ?></time></span>
            <span>Author: <?= accountEscape($post['author']) ?></span>
          </p>
          <p class="blog-muted fs-5 mb-0"><?= accountEscape($post['summary']) ?></p>
        </header>
        <img class="blog-cover blog-article-cover blog-reading-width mb-5" src="<?= accountEscape($post['image']) ?>" alt="">
        <div class="blog-reading-width blog-prose">
          <?php foreach ($post['sections'] as $heading => $paragraph): ?>
            <section class="mb-4">
              <h2 class="h3"><?= accountEscape($heading) ?></h2>
              <p><?= accountEscape($paragraph) ?></p>
            </section>
          <?php endforeach; ?>
        </div>
      </article>

      <section class="blog-reading-width blog-related mt-5 pt-4" aria-labelledby="related-heading">
        <h2 class="h4 mb-3" id="related-heading">Keep reading</h2>
        <ul class="list-unstyled d-grid gap-2 mb-0">
          <?php foreach (array_diff_key($posts, [$slug => true]) as $relatedSlug => $related): ?>
            <li><a class="learn-back" href="blog_detail.php?post=<?= rawurlencode($relatedSlug) ?>"><?= accountEscape($related['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

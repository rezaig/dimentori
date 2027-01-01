<?php
$posts = require __DIR__ . '/data/blog_posts.php';
$featuredSlug = array_key_first($posts);
$featured = $posts[$featuredSlug];
$pageTitle = 'Blog';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <article class="blog-panel blog-featured position-relative">
      <img class="blog-cover" src="<?= accountEscape($featured['image']) ?>" alt="">
      <div class="blog-card-body">
        <p class="small text-yellow mb-2"><?= accountEscape($featured['topic']) ?></p>
        <h1 class="display-6 mb-3"><a class="blog-card-link stretched-link" href="blog_detail.php?post=<?= rawurlencode($featuredSlug) ?>"><?= accountEscape($featured['title']) ?></a></h1>
        <p class="blog-muted small d-flex flex-wrap column-gap-3 row-gap-1 mb-2">
          <span>Published on <time datetime="<?= accountEscape($featured['date']) ?>"><?= accountEscape(date('M j, Y', strtotime($featured['date']))) ?></time></span>
          <span>Author: <?= accountEscape($featured['author']) ?></span>
        </p>
        <p class="blog-muted mb-0"><?= accountEscape($featured['summary']) ?></p>
      </div>
    </article>

    <section class="mt-5" aria-labelledby="articles-heading">
      <h2 class="h3 mb-3" id="articles-heading">More articles</h2>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
        <?php foreach (array_slice($posts, 1, null, true) as $slug => $post): ?>
          <div class="col">
            <article class="blog-panel position-relative h-100">
              <img class="blog-cover" src="<?= accountEscape($post['image']) ?>" alt="" loading="lazy">
              <div class="blog-card-body">
                <p class="small text-yellow mb-2"><?= accountEscape($post['topic']) ?></p>
                <h3 class="h4"><a class="blog-card-link stretched-link" href="blog_detail.php?post=<?= rawurlencode($slug) ?>"><?= accountEscape($post['title']) ?></a></h3>
                <p class="blog-muted small d-flex flex-wrap column-gap-3 row-gap-1 mb-2">
                  <span>Published on <time datetime="<?= accountEscape($post['date']) ?>"><?= accountEscape(date('M j, Y', strtotime($post['date']))) ?></time></span>
                  <span>Author: <?= accountEscape($post['author']) ?></span>
                </p>
                <p class="blog-muted mb-0"><?= accountEscape($post['summary']) ?></p>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

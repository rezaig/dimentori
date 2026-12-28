<?php
$pageTitle = 'Search for topics';
$searchQuery = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$courses = require __DIR__ . '/data/courses.php';
$topics = array_unique(array_column($courses, 'topic'));
$results = array_filter($courses, static fn ($course) =>
  stripos($course['topic'], $searchQuery) !== false ||
  stripos($course[0], $searchQuery) !== false
);

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <h1 class="h3 text-break">
      <?php if ($searchQuery === ''): ?>
        Search for topics
      <?php else: ?>
        Search results for “<?= accountEscape($searchQuery) ?>”
      <?php endif; ?>
    </h1>
    <nav class="d-flex flex-wrap gap-2 my-4" aria-label="Browse topics">
      <?php foreach ($topics as $topic): ?>
        <a class="btn btn-outline-brown rounded-pill px-3" href="search.php?q=<?= rawurlencode($topic) ?>"><?= accountEscape($topic) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php if (!$results): ?>
      <h2 class="h5">No courses found</h2>
      <p>Try another topic or course title, or <a class="text-yellow" href="courses.php">browse all courses</a>.</p>
    <?php else: ?>
      <h2 class="h5 mb-3"><?= count($results) ?> <?= count($results) === 1 ? 'course' : 'courses' ?></h2>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
        <?php foreach ($results as $courseId => $course): ?>
          <div class="col">
            <?php include __DIR__ . '/partials/course_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>

<?php
require __DIR__ . '/includes/account.php';
require __DIR__ . '/includes/course_progress.php';

$learner = requireAccount();
$courses = require __DIR__ . '/data/courses.php';
require __DIR__ . '/data/javascript_fundamentals.php';

$enrolledCourses = array_intersect_key($courses, $learner['courses']);
$pageTitle = 'My Courses';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <h1 class="display-5 mb-4">My Courses</h1>

    <?php if (!$enrolledCourses): ?>
      <div class="my-courses-panel">
        <p>You haven’t purchased any courses yet.</p>
        <a class="btn btn-brown" href="home.php#courses-heading">Explore courses</a>
      </div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
      <?php foreach ($enrolledCourses as $courseId => [$title, $thumbnail, , $level]): ?>
        <?php
        $progress = courseProgress(
          $learner['courses'][$courseId],
          $courseId === 'javascript-fundamentals' ? $lessons : []
        );
        $courseUrl = 'course_detail.php?' . http_build_query(['course' => $courseId]);
        ?>
        <div class="col">
          <article class="card course-card my-course h-100">
            <div class="ratio ratio-16x9">
              <img class="object-fit-cover" src="assets/img/<?= accountEscape($thumbnail) ?>" alt="">
            </div>
            <div class="card-body">
              <p class="small my-courses-secondary mb-1"><?= accountEscape($level) ?></p>
              <h2 class="h3 mb-3"><?= accountEscape($title) ?></h2>
              <div class="d-flex justify-content-between align-items-baseline gap-2 mb-2">
                <span class="small my-courses-secondary">
                  <?= $progress['completed'] ?> of <?= $progress['total'] ?> materials completed
                </span>
                <strong><?= $progress['percent'] ?>%</strong>
              </div>
              <div class="progress my-course-progress mb-3" role="progressbar" aria-label="<?= accountEscape($title) ?> progress"
                aria-valuenow="<?= $progress['percent'] ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar" style="width: <?= $progress['percent'] ?>%"></div>
              </div>
              <?php if ($progress['certificateDate'] !== null): ?>
                <a class="btn btn-brown mb-2" href="certificate.php?course=<?= rawurlencode($courseId) ?>">View certificate</a>
                <a class="learn-back d-block" href="<?= accountEscape($courseUrl) ?>">View course</a>
              <?php elseif ($progress['next'] !== null): ?>
                <a class="btn btn-brown btn-lg w-100" href="<?= accountEscape($progress['next']) ?>">
                  <?= $progress['completed'] > 0 ? 'Continue learning' : 'Start learning' ?>
                </a>
              <?php else: ?>
                <a class="learn-back" href="<?= accountEscape($courseUrl) ?>">View course</a>
              <?php endif; ?>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

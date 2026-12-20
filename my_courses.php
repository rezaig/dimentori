<?php
require __DIR__ . '/includes/account.php';
require __DIR__ . '/includes/course_progress.php';

$learner = requireAccount();
$courses = require __DIR__ . '/data/courses.php';
require __DIR__ . '/data/javascript_fundamentals.php';

$enrolledCourses = array_intersect_key($courses, $learner['courses']);
$certificates = [];
$pageTitle = 'My Courses';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <h1 class="display-5 mb-4">My Courses</h1>

    <div class="row g-4 align-items-start">
      <section class="col-12 col-lg-7" aria-labelledby="purchased-courses-heading">
        <h2 class="h4 mb-3" id="purchased-courses-heading">Purchased courses</h2>
        <?php if (!$enrolledCourses): ?>
          <div class="my-courses-panel">
            <p>You haven’t purchased any courses yet.</p>
            <a class="btn btn-brown" href="home.php#courses-heading">Explore courses</a>
          </div>
        <?php endif; ?>

        <div class="d-grid gap-3">
          <?php foreach ($enrolledCourses as $courseId => [$title, $thumbnail, , $level]): ?>
            <?php
            $progress = courseProgress(
              $learner['courses'][$courseId],
              $courseId === 'javascript-fundamentals' ? $lessons : []
            );
            if ($progress['certificateDate'] !== null) {
              $certificates[$courseId] = [$title, $progress['certificateDate']];
            }
            $courseUrl = 'course_detail.php?' . http_build_query(['course' => $courseId]);
            ?>
            <article class="my-courses-panel my-course">
              <img class="my-course-image" src="assets/img/<?= accountEscape($thumbnail) ?>" alt="">
              <div>
                <p class="small my-courses-secondary mb-1"><?= accountEscape($level) ?></p>
                <h3 class="h5 mb-3"><?= accountEscape($title) ?></h3>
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
                <?php if ($progress['next'] !== null): ?>
                  <a class="btn btn-brown" href="<?= accountEscape($progress['next']) ?>">
                    <?= $progress['completed'] > 0 ? 'Continue learning' : 'Start learning' ?>
                  </a>
                <?php else: ?>
                  <a class="learn-back" href="<?= accountEscape($courseUrl) ?>">View course</a>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="col-12 col-lg-5" aria-labelledby="certificates-heading">
        <h2 class="h4 mb-3" id="certificates-heading">Certificates</h2>
        <?php if (!$certificates): ?>
          <div class="my-courses-panel d-flex align-items-center gap-3">
            <img src="assets/img/cert-icon.png" width="64" alt="">
            <div>
              <h3 class="h6 mb-1">No certificates yet</h3>
              <p class="my-courses-secondary mb-0">Complete all course materials to earn a certificate.</p>
            </div>
          </div>
        <?php endif; ?>

        <div class="d-grid gap-3">
          <?php foreach ($certificates as $courseId => [$title, $date]): ?>
            <article class="my-courses-panel text-center">
              <div class="my-certificate mb-3">
                <img src="assets/img/logo.png" width="36" height="36" alt="">
                <p class="small text-uppercase mt-2 mb-2">Certificate of completion</p>
                <h3 class="h4 mb-2"><?= accountEscape($learner['name']) ?></h3>
                <p class="mb-1"><?= accountEscape($title) ?></p>
                <time class="small" datetime="<?= accountEscape($date) ?>"><?= date('j M Y', strtotime($date)) ?></time>
              </div>
              <a class="btn btn-brown" href="certificate.php?course=<?= rawurlencode($courseId) ?>" aria-label="Download PDF certificate for <?= accountEscape($title) ?>">Download PDF</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    </div>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

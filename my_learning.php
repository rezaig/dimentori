<?php
require __DIR__ . '/includes/account.php';
require __DIR__ . '/includes/course_progress.php';

$learner = requireAccount();
$courses = require __DIR__ . '/data/courses.php';
require __DIR__ . '/data/javascript_fundamentals.php';

// Sample percentages for catalog courses without interactive lessons.
$percentages = [
  'getting-started-with-go' => 65,
  'working-with-javascript-arrays' => 30,
  'functions-in-go' => 100,
  'javascript-and-the-dom' => 100,
  'error-handling-in-go' => 0,
];
$javascript = courseProgress($learner['courses']['javascript-fundamentals'] ?? [], $lessons);
if (isset($learner['courses']['javascript-fundamentals'])) {
  $percentages = ['javascript-fundamentals' => $javascript['percent']] + $percentages;
}

$groups = ['In progress' => [], 'Completed' => [], 'Not started' => []];
foreach ($percentages as $id => $percent) {
  $status = $percent === 100 ? 'Completed' : ($percent ? 'In progress' : 'Not started');
  $groups[$status][$id] = $percent;
}
$total = count($percentages);
$activeEnd = count($groups['In progress']) * 100 / $total;
$completedEnd = 100 - count($groups['Not started']) * 100 / $total;

$pageTitle = 'My Learning';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner learning-dashboard">
    <h1 class="display-5 mb-4">My Learning</h1>
    <div class="row g-4">
      <div class="col-lg-8">
        <?php foreach (['In progress', 'Completed'] as $status): ?>
          <section class="mb-4">
            <h2 class="h4 mb-3"><?= $status ?> <span class="my-courses-secondary small">(<?= count($groups[$status]) ?>)</span></h2>
            <?php foreach ($groups[$status] as $id => $percent): ?>
              <?php
              [$title, $thumbnail] = $courses[$id];
              $detail = 'course_detail.php?course=' . rawurlencode($id);
              $interactive = $id === 'javascript-fundamentals';
              ?>
              <article class="my-courses-panel learning-item mb-3">
                <img src="assets/img/<?= accountEscape($thumbnail) ?>" alt="">
                <div>
                  <h3 class="h5 mb-2">
                    <a class="link-light text-decoration-none" href="<?= $detail ?>"><?= accountEscape($title) ?></a>
                  </h3>
                  <div class="d-flex align-items-center gap-3 <?= $percent === 100 ? 'learning-complete' : 'learning-active' ?>">
                    <div class="progress my-course-progress flex-grow-1" role="progressbar" aria-label="<?= accountEscape($title) ?> progress" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100">
                      <div class="progress-bar" style="width: <?= $percent ?>%"></div>
                    </div>
                    <strong class="small"><?= $percent ?>%</strong>
                  </div>
                  <?php if ($status === 'In progress'): ?>
                    <a class="btn btn-sm learning-continue rounded-pill px-3 mt-2 fw-semibold" href="<?= accountEscape($interactive ? $javascript['next'] : $detail) ?>">Continue learning <i class="fa-solid fa-angle-right ms-1" aria-hidden="true"></i></a>
                  <?php elseif ($interactive): ?>
                    <a class="learn-back small" href="certificate.php?course=javascript-fundamentals">View certificate</a>
                  <?php endif; ?>
                </div>
              </article>
            <?php endforeach; ?>
          </section>
        <?php endforeach; ?>
      </div>
      <div class="col-lg-4">
        <h2 class="h4 mb-3" id="progress-summary-heading">Progress summary</h2>
        <aside class="my-courses-panel" aria-labelledby="progress-summary-heading">
          <p class="my-courses-secondary"><?= $total ?> courses</p>
          <div class="learning-pie mx-auto my-4" aria-hidden="true" style="--active-end: <?= $activeEnd ?>%; --completed-end: <?= $completedEnd ?>%"></div>
          <ul class="list-unstyled mb-0">
            <?php foreach ($groups as $status => $items): ?>
              <li class="d-flex align-items-center gap-2 py-1">
                <span class="learning-dot <?= ['In progress' => 'learning-active', 'Completed' => 'learning-complete', 'Not started' => 'learning-new'][$status] ?>"></span>
                <?= $status ?> <strong class="ms-auto"><?= count($items) ?></strong>
              </li>
            <?php endforeach; ?>
          </ul>
          <?php if ($groups['Not started']): ?>
            <hr>
            <h3 class="h6">Start learning</h3>
            <?php foreach ($groups['Not started'] as $id => $percent): ?>
              <?php $url = $id === 'javascript-fundamentals' ? $javascript['next'] : 'course_detail.php?course=' . rawurlencode($id); ?>
              <a class="learn-back d-block py-1" href="<?= accountEscape($url) ?>"><?= accountEscape($courses[$id][0]) ?></a>
            <?php endforeach; ?>
          <?php endif; ?>
        </aside>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

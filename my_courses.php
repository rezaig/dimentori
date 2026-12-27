<?php
require __DIR__ . '/includes/account.php';

requireAccount();
$courses = require __DIR__ . '/data/courses.php';

// Sample individual purchases, separate from subscription access and learning progress.
$individualPurchases = [
  'getting-started-with-go',
  'working-with-javascript-arrays',
  'functions-in-go',
  'javascript-and-the-dom',
];
$purchasedCourses = array_intersect_key($courses, array_flip($individualPurchases));
$showCourseDescription = false;
$pageTitle = 'My Courses';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <h1 class="display-5 mb-4">My Courses</h1>

    <div class="border border-white rounded-4 p-3 p-md-4 my-courses-secondary d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3 mb-4">
      <div class="me-auto">
        <strong class="d-block fs-4 mb-1">You have an active subscription.</strong>
        <p class="mb-0">My Courses only lists courses you purchased individually. Visit All Courses to explore courses included in your plan.</p>
      </div>
      <a class="text-yellow text-decoration-underline flex-shrink-0" href="courses.php">All Courses</a>
    </div>

    <?php if (!$purchasedCourses): ?>
      <div class="my-courses-panel">
        <p class="mb-0">You haven’t purchased any individual courses yet.</p>
      </div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 my-courses-grid" data-bs-theme="dark">
      <?php foreach ($purchasedCourses as $courseId => $course): ?>
        <div class="col">
          <?php include __DIR__ . '/partials/course_card.php'; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

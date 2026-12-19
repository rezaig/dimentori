<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
  <?php
  $courses = require __DIR__ . '/../data/courses.php';
  foreach ($courses as $courseId => $course):
  ?>
    <div class="col">
      <?php include __DIR__ . "/course_card.php"; ?>
    </div>
  <?php endforeach; ?>
</div>

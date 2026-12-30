<div id="<?= htmlspecialchars($courseStripHeadingId, ENT_QUOTES, 'UTF-8') ?>-strip" class="home-course-strip" tabindex="0" role="region" aria-labelledby="<?= htmlspecialchars($courseStripHeadingId, ENT_QUOTES, 'UTF-8') ?>">
  <?php
  $courses = require __DIR__ . '/../data/courses.php';
  foreach ($courses as $courseId => $course):
  ?>
    <div class="home-course-slide">
      <?php include __DIR__ . "/course_card.php"; ?>
    </div>
  <?php endforeach; ?>
</div>

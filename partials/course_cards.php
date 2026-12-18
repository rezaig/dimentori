<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
  <?php
  $courses = require __DIR__ . '/../data/courses.php';
  foreach ($courses as $courseId => $course):
    [$title, $thumbnail, $lessonCount, $level, $description] = $course;
  ?>
    <div class="col">
      <article class="card course-card h-100">
        <div class="ratio ratio-16x9">
          <img src="assets/img/<?= $thumbnail ?>" class="object-fit-cover" alt="">
        </div>
        <div class="card-body">
          <h3 class="h5 card-title mb-0">
            <a class="link-body-emphasis stretched-link text-decoration-none" href="course_detail.php?course=<?= $courseId ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></a>
          </h3>
          <p class="d-flex flex-wrap column-gap-3 row-gap-1 small text-body-secondary mt-1 mb-0">
            <span class="d-inline-flex align-items-center gap-1"><i class="fa-solid fa-book" aria-hidden="true"></i> <?= $lessonCount ?> Lessons</span>
            <span class="d-inline-flex align-items-center gap-1"><i class="fa-solid fa-signal" aria-hidden="true"></i> <?= $level ?></span>
          </p>
          <p class="course-card-description mt-2 mb-0"><?= htmlspecialchars($description, ENT_QUOTES, "UTF-8") ?></p>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
</div>

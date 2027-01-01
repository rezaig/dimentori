<?php
require __DIR__ . '/catalog.php';
$active = 'courses.php';
$title = 'Courses';
require __DIR__ . '/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h1>Courses</h1><p class="mb-0">Manage the course catalog, pricing, and content in this demo session.</p></div>
  <a class="btn admin-primary" href="course_edit.php">Add course</a>
</div>
<?php adminNotice(); ?>
<div class="admin-panel">
  <?php if (!$catalog): ?>
    <p class="mb-0">No courses yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-dark align-middle mb-0">
        <thead><tr><th scope="col"><span class="visually-hidden">Course</span></th><th scope="col">Category</th><th scope="col">Topics</th><th scope="col">Level</th><th scope="col">Price</th><th scope="col">Content</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
        <tbody>
          <?php foreach ($catalog as $id => $course): ?>
            <?php
            $sectionCount = count($course['sections']);
            $lectureCount = array_sum(array_map(static fn($section) => count($section['lectures']), $course['sections']));
            $editUrl = 'course_edit.php?id=' . rawurlencode($id);
            ?>
            <tr>
              <th scope="row"><div class="d-flex align-items-center gap-2">
                <img class="admin-thumb" src="<?= e(thumbnailSource($course)) ?>" alt="">
                <a href="<?= e($editUrl) ?>"><?= e($course['title']) ?></a>
              </div></th>
              <td><?= e($course['category']) ?></td><td><?= e(implode(', ', $course['topics'])) ?></td><td><?= e($course['level']) ?></td>
              <td class="text-nowrap"><?= $course['pricing'] === 'Free' ? 'Free' : ($course['price'] === '' ? 'Not set' : 'Rp ' . number_format((int) $course['price'], 0, ',', '.')) ?></td>
              <td><?= $sectionCount ?> <?= $sectionCount === 1 ? 'section' : 'sections' ?><br><?= $lectureCount ?> <?= $lectureCount === 1 ? 'lecture' : 'lectures' ?></td>
              <td><a class="btn btn-sm btn-outline-light" href="<?= e($editUrl) ?>" aria-label="Edit <?= e($course['title']) ?>">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>

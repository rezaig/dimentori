<?php
require __DIR__ . '/catalog.php';
$active = 'courses.php';
$title = 'Kursus';
require __DIR__ . '/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div><h1>Kursus</h1><p class="admin-muted mb-0">Kelola katalog, harga, dan materi kursus dalam sesi demo.</p></div>
  <a class="btn admin-primary" href="course_edit.php">Tambah kursus</a>
</div>
<?php adminNotice(); ?>
<div class="admin-panel">
  <?php if (!$catalog): ?>
    <p class="mb-0">Belum ada kursus.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-dark align-middle mb-0">
        <thead><tr><th scope="col">Kursus</th><th scope="col">Topik</th><th scope="col">Level</th><th scope="col">Harga</th><th scope="col">Materi</th><th scope="col">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($catalog as $id => $course): ?>
            <tr>
              <th scope="row"><div class="d-flex align-items-center gap-2">
                <img class="admin-thumb" src="../assets/img/<?= e($course['image']) ?>" alt="">
                <span><?= e($course['title']) ?></span>
              </div></th>
              <td><?= e($course['topic']) ?></td><td><?= e($course['level']) ?></td>
              <td class="text-nowrap"><?= $course['pricing'] === 'Free' ? 'Gratis' : ($course['price'] === '' ? 'Belum diatur' : 'Rp ' . number_format((int) $course['price'], 0, ',', '.')) ?></td>
              <td><?= count($course['sections']) ?> section<br><?= array_sum(array_map(static fn($section) => count($section['lectures']), $course['sections'])) ?> lecture</td>
              <td><a class="btn btn-sm btn-outline-light" href="course_edit.php?id=<?= e($id) ?>" aria-label="Edit <?= e($course['title']) ?>">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>

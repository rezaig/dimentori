<?php
require __DIR__ . '/catalog.php';
$active = 'courses.php';
$id = inputText($_GET, 'id');
$course = $catalog[$id] ?? null;
$title = $course === null ? 'Course not found' : 'Manage curriculum';
$courseUrl = 'course_edit.php?id=' . rawurlencode($id);
$curriculumUrl = 'curriculum.php?id=' . rawurlencode($id);
$newTitle = '';
$showNewSection = false;

if ($course === null) {
  http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sections =& $catalog[$id]['sections'];
  $index = inputText($_POST, 'section_index');
  $exists = ctype_digit($index) && isset($sections[$index]);
  $action = inputText($_POST, 'section_action');
  $sectionTitle = inputText($_POST, 'title');

  if ($action === 'delete' && $exists && ($_POST['delete_confirmation'] ?? '') === 'delete') {
    array_splice($sections, (int) $index, 1);
    notifyAdmin('Section deleted.', $curriculumUrl);
  }
  if ($action === 'save' && $sectionTitle !== '' && ($exists || $index === 'new')) {
    $target = $exists ? (int) $index : count($sections);
    $sections[$target] ??= ['lectures' => []];
    $sections[$target]['title'] = $sectionTitle;
    notifyAdmin($exists ? 'Section saved.' : 'Section added.', $curriculumUrl . '#section-' . $target);
  }

  if ($index === 'new') {
    $newTitle = $sectionTitle;
    $showNewSection = true;
  }
  $error = $action === 'delete' && $exists
    ? 'Type delete to confirm section deletion.'
    : 'The section could not be updated. Enter a section title and try again.';
  http_response_code(422);
}

require __DIR__ . '/header.php';
?>
<?php if ($course === null): ?>
  <h1>Course not found</h1>
  <a href="courses.php">Back to courses</a>
<?php else: ?>
  <a href="<?= e($courseUrl) ?>">← Back to course</a>
  <h1 class="mt-3">Manage curriculum</h1>
  <p class="admin-muted mb-4"><?= e($course['title']) ?></p>
  <?php adminNotice(); ?>
  <?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
  <section class="admin-panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h2 class="h5 mb-0">Sections</h2>
      <button class="btn btn-outline-light btn-sm" id="add-section" type="button">Add section</button>
    </div>
    <?php if (!$course['sections']): ?><p class="admin-muted mt-3 mb-0">No sections yet.</p><?php endif; ?>
    <div class="d-grid gap-3 mt-3">
      <?php foreach ($course['sections'] as $index => $section): ?>
        <details class="admin-section rounded border border-secondary p-3" id="section-<?= $index ?>">
          <summary class="fw-semibold"><?= e($section['title']) ?></summary>
          <form method="post" class="mt-3">
            <?php tokenField(); ?>
            <input type="hidden" name="section_index" value="<?= $index ?>">
            <label class="d-block">Section title<input class="form-control" name="title" value="<?= e($section['title']) ?>" required></label>
            <?php $count = count($section['lectures']); ?>
            <p class="admin-muted mt-3 mb-0"><?= $count ?> <?= $count === 1 ? 'lecture' : 'lectures' ?></p>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
              <a class="btn btn-outline-light btn-sm" href="lectures.php?id=<?= e(rawurlencode($id)) ?>&amp;section=<?= $index ?>">Manage lectures</a>
              <button class="btn admin-primary btn-sm" name="section_action" value="save">Save section</button>
              <button class="btn btn-link btn-sm text-decoration-underline ms-auto remove-section" name="section_action" value="delete" data-delete-requires-text data-delete-confirm="Delete this section and all its lectures?" formnovalidate>Delete section</button>
            </div>
          </form>
        </details>
      <?php endforeach; ?>
      <details class="admin-section rounded border border-secondary p-3" id="new-section" <?= $showNewSection ? 'open' : 'hidden' ?>>
        <summary class="fw-semibold">New section</summary>
        <form method="post" class="mt-3">
          <?php tokenField(); ?>
          <input type="hidden" name="section_index" value="new">
          <label class="d-block">Section title<input class="form-control" name="title" value="<?= e($newTitle) ?>" required></label>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <button class="btn admin-primary btn-sm" name="section_action" value="save">Save section</button>
            <button class="btn btn-outline-light btn-sm" type="button" id="cancel-section">Cancel</button>
          </div>
        </form>
      </details>
    </div>
  </section>
  <script src="curriculum.js"></script>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>

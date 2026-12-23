<?php
require __DIR__ . '/catalog.php';
$active = 'courses.php';
$id = inputText($_GET, 'id');
$sectionIndex = inputText($_GET, 'section');
$curriculumUrl = 'curriculum.php?id=' . rawurlencode($id);
$section = ctype_digit($sectionIndex) ? ($catalog[$id]['sections'][$sectionIndex] ?? null) : null;
$title = $section === null ? 'Section not found' : 'Manage lectures';

if ($section === null) {
  http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $lectures =& $catalog[$id]['sections'][$sectionIndex]['lectures'];
  $lectureUrl = 'lectures.php?id=' . rawurlencode($id) . '&section=' . $sectionIndex;
  $index = inputText($_POST, 'lecture_index');
  $exists = ctype_digit($index) && isset($lectures[$index]);
  $action = inputText($_POST, 'lecture_action');
  if ($action === 'remove' && $exists && ($_POST['delete_confirmation'] ?? '') === 'delete') {
    array_splice($lectures, (int) $index, 1);
    notifyAdmin('Lecture removed.', $lectureUrl);
  }
  $lecture = normalizeLectures([json_decode(inputText($_POST, 'lecture'), true)]);
  if ($action === 'save' && ($exists || $index === 'new') && $lecture !== null) {
    $index = $exists ? (int) $index : count($lectures);
    $lectures[$index] = $lecture[0];
    notifyAdmin('Lecture saved.', $lectureUrl . '#lecture-' . $index);
  }
  $error = $action === 'remove' && $exists
    ? 'Type delete to confirm lecture deletion.'
    : 'The lecture could not be updated. Check its title and type, then try again.';
  http_response_code(422);
}

require __DIR__ . '/header.php';
if ($section === null):
?>
  <h1>Section not found</h1>
  <a href="courses.php">Back to courses</a>
<?php else: ?>
  <a href="<?= e($curriculumUrl) ?>">← Back to curriculum</a>
  <h1 class="mt-3">Manage lectures</h1>
  <p class="admin-muted mb-4"><?= e($catalog[$id]['title']) ?> · <?= e($section['title']) ?></p>
  <?php adminNotice(); ?>
  <?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post" id="lecture-form">
    <?php tokenField(); ?>
    <input type="hidden" name="lectures" id="lectures-data" value="<?= e(json_encode(array_map('lectureEditorData', $section['lectures']))) ?>">
    <input type="hidden" name="lecture_index" id="lecture-index">
    <input type="hidden" name="lecture" id="lecture-data">
    <section class="admin-panel mb-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h2 class="h5 mb-0">Lectures</h2>
        <button class="btn btn-outline-light btn-sm" type="button" id="add-lecture">Add lecture</button>
      </div>
      <p class="admin-muted mt-3 mb-0" id="empty-lectures">No lectures yet.</p>
      <div id="lectures" class="d-grid gap-3 mt-3"></div>
    </section>
  </form>
<template id="lecture-template">
  <details class="admin-lecture rounded border border-secondary p-3">
    <summary class="fw-semibold">Lecture</summary>
    <div class="mt-3">
      <div class="row g-2">
        <label class="col-md-8">Lecture title<input class="form-control" data-field="title" required></label>
        <label class="col-md-4">Type<select class="form-select" data-field="type">
          <?php foreach (lectureTypes() as $value => $label): ?><option value="<?= e($value) ?>"><?= e($label) ?></option><?php endforeach; ?>
        </select></label>
        <label class="col-md-6" data-types="video">YouTube ID
          <input class="form-control" data-field="youtube_id">
        </label>
        <label class="col-md-6" data-types="video">Video duration (seconds)
          <input class="form-control" type="number" min="0" step="1" data-field="duration">
        </label>
        <label class="col-12" data-types="video text">Content<textarea class="form-control" rows="3" data-field="content"></textarea></label>
        <label class="col-12" data-types="quiz">Question
          <textarea class="form-control" rows="2" data-field="question"></textarea>
        </label>
        <?php foreach (str_split('ABCD') as $option): ?>
          <label class="col-md-6" data-types="quiz">Option <?= $option ?>
            <input class="form-control" data-field="option_<?= strtolower($option) ?>">
          </label>
        <?php endforeach; ?>
        <label class="col-12" data-types="quiz">Answer
          <select class="form-select" data-field="answer">
            <option value="">Select an option</option>
            <?php foreach (str_split('ABCD') as $option): ?>
              <option value="<?= $option ?>"><?= $option ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="col-12" data-types="quiz">Explanation
          <textarea class="form-control" rows="3" data-field="explanation"></textarea>
        </label>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
        <button class="btn admin-primary btn-sm" type="submit" name="lecture_action" value="save" formnovalidate>Save lecture</button>
        <button class="btn btn-outline-light btn-sm cancel-lecture" type="button">Cancel</button>
        <button class="btn btn-link btn-sm text-decoration-underline ms-auto remove-lecture" type="submit" name="lecture_action" value="remove" data-delete-requires-text data-delete-confirm="Remove this lecture?" formnovalidate>Remove lecture</button>
      </div>
    </div>
  </details>
</template>
  <script src="lectures.js"></script>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>

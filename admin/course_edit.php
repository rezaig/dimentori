<?php
require __DIR__ . '/catalog.php';
$active = 'courses.php';
$id = inputText($_GET, 'id');
$levels = ['Beginner', 'Intermediate', 'Advanced'];

if (array_key_exists('id', $_GET) && !isset($catalog[$id])) {
  http_response_code(404);
  $title = 'Course not found';
  require __DIR__ . '/header.php';
  echo '<h1>Course not found</h1><a href="courses.php">Back to courses</a>';
  require __DIR__ . '/footer.php';
  exit;
}
$title = $id === '' ? 'Add course' : 'Edit course';
$course = $catalog[$id] ?? [
  'title' => '', 'category' => '', 'topics' => [], 'level' => 'Beginner', 'description' => '',
  'image' => 'thumb-1.webp', 'pricing' => 'Free', 'price' => '', 'sections' => [],
];

$courseDetails = require __DIR__ . '/../data/course_details.php';
$course['objectives'] ??= implode("\n", $courseDetails['objectives'][$id] ?? []);
$course['requirements'] ??= $courseDetails['requirements'][$id] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
  if ($id !== '' && ($_POST['delete_confirmation'] ?? '') === 'delete') {
    unset($catalog[$id]);
    notifyAdmin('Course deleted from the demo catalog.', 'courses.php');
  }
  $error = 'Type delete to confirm course deletion.';
  http_response_code(422);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach (['title', 'category', 'level', 'description', 'objectives', 'requirements', 'price'] as $field) {
    $course[$field] = inputText($_POST, $field);
  }
  $course['topics'] = inputChoices($_POST, 'topics');
  $course['pricing'] = ($_POST['free_course'] ?? '') === '1' ? 'Free' : 'Paid';
  $upload = $_FILES['thumbnail'] ?? null;
  $uploadError = null;
  if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $upload['tmp_name'];
    $allowedTypes = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png', IMAGETYPE_WEBP => 'image/webp'];
    $dimensions = $upload['error'] === UPLOAD_ERR_OK && $upload['size'] <= 2 * 1024 * 1024 && is_uploaded_file($file)
      ? @getimagesize($file)
      : false;
    if (!$dimensions || !isset($allowedTypes[$dimensions[2]])) {
      $uploadError = 'Upload a JPG, PNG, or WebP image up to 2 MB.';
    } elseif (($bytes = file_get_contents($file)) !== false) {
      $course['thumbnail'] = 'data:' . $allowedTypes[$dimensions[2]] . ';base64,' . base64_encode($bytes);
      $course['image'] = '';
    } else {
      $uploadError = 'The thumbnail could not be read. Try uploading it again.';
    }
  }
  $invalidClassification = !in_array($course['category'], $categories, true) || !$course['topics']
    || array_diff($course['topics'], $topics);
  if ($uploadError || $course['title'] === '' || $course['description'] === ''
    || $invalidClassification || !in_array($course['level'], $levels, true)
    || (($course['pricing'] === 'Paid' || $course['price'] !== '')
      && !preg_match('/^[1-9][0-9]{0,8}$/D', $course['price']))) {
    $error = $uploadError ?? ($invalidClassification
      ? 'Select a category and at least one topic.'
      : 'Check the required fields and price for paid courses.');
    $course['thumbnail'] = $catalog[$id]['thumbnail'] ?? null;
    $course['image'] = $catalog[$id]['image'] ?? 'thumb-1.webp';
    http_response_code(422);
  } else {
    $id = $id ?: 'demo-' . bin2hex(random_bytes(6));
    $catalog[$id] = $course;
    if (isset($_POST['manage_curriculum'])) {
      go('curriculum.php?id=' . rawurlencode($id));
    }
    notifyAdmin('Course saved in the demo session.', 'courses.php');
  }
}
require __DIR__ . '/header.php';
?>
<a href="courses.php">← Back to Courses</a>
<h1 class="mt-3 mb-4"><?= e($title) ?></h1>
<?php adminNotice(); ?>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if (!$topics): ?><p class="alert alert-warning">Add a topic before saving a course. <a href="topics.php">Manage topics</a></p><?php endif; ?>
<form method="post" enctype="multipart/form-data" id="course-form">
  <?php tokenField(); ?>
  <section class="admin-panel mb-3">
    <h2 class="h5 mb-3">Course details</h2>
    <div class="row g-3">
      <label class="col-12">Title<input class="form-control" name="title" value="<?= e($course['title']) ?>" required></label>
      <div class="col-12">
        <label for="course-description">Description</label>
        <textarea id="course-description" class="form-control" name="description" rows="3" aria-label="Description" required><?= e($course['description']) ?></textarea>
      </div>
      <?php foreach (['objectives' => "What you'll learn", 'requirements' => 'Requirements'] as $field => $label): ?>
        <div class="col-12">
          <label for="course-<?= e($field) ?>"><?= e($label) ?></label>
          <textarea id="course-<?= e($field) ?>" class="form-control" name="<?= e($field) ?>" rows="3"
            data-plain-text><?= e($course[$field]) ?></textarea>
        </div>
      <?php endforeach; ?>
      <div class="col-12">
        <label class="d-block mb-2" for="thumbnail-upload">Thumbnail</label>
        <div class="thumbnail-dropzone position-relative" id="thumbnail-dropzone">
          <input class="visually-hidden" type="file" name="thumbnail" id="thumbnail-upload" accept="image/jpeg,image/png,image/webp" aria-describedby="thumbnail-help">
          <img class="admin-thumb" id="image-preview" src="<?= e(thumbnailSource($course)) ?>" alt="Thumbnail preview">
          <label class="stretched-link" for="thumbnail-upload">Choose or drop a thumbnail</label>
          <small class="admin-muted" id="thumbnail-help">JPG, PNG, or WebP · Up to 2 MB</small>
          <small id="thumbnail-filename" aria-live="polite" hidden></small>
        </div>
      </div>
      <label class="col-6">Category<select class="form-select mt-2" name="category" id="course-category" required>
        <option value="">Select a category</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= e($category) ?>" <?= $category === $course['category'] ? 'selected' : '' ?>><?= e($category) ?></option>
        <?php endforeach; ?>
      </select></label>
      <fieldset class="col-6">
        <legend class="fs-6 mb-2">Topics</legend>
        <select class="form-select" name="topics[]" multiple aria-label="Topics"
          data-tag-select="Add a topic">
          <?php foreach ($topics as $topic): ?>
            <option value="<?= e($topic) ?>"
              <?= in_array($topic, $course['topics'], true) ? 'selected' : '' ?>><?= e($topic) ?></option>
          <?php endforeach; ?>
        </select>
      </fieldset>
      <label class="col-6">Level<select class="form-select" name="level">
        <?php foreach ($levels as $level): ?>
          <option <?= $level === $course['level'] ? 'selected' : '' ?>><?= e($level) ?></option>
        <?php endforeach; ?>
      </select></label>
      <div class="col-md-6 d-grid gap-3 align-content-start">
        <label class="d-block">Price (Rp)<input class="form-control" type="number" min="1" max="999999999" name="price" id="course-price" value="<?= e($course['price']) ?>"></label>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="free_course" id="free-course" value="1" <?= $course['pricing'] === 'Free' ? 'checked' : '' ?>>
          <label class="form-check-label" for="free-course">Set as free course</label>
        </div>
      </div>
    </div>
  </section>
  <?php if ($id !== ''): ?>
    <section class="admin-panel mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
      <h2 class="h5 mb-0">Curriculum</h2>
      <button class="btn btn-outline-light" name="manage_curriculum" value="1">Manage curriculum</button>
    </section>
  <?php endif; ?>
  <div class="d-flex flex-wrap gap-2">
    <button class="btn admin-primary">Save course</button>
    <a class="btn btn-outline-light" href="courses.php">Cancel</a>
  </div>
</form>
<?php if ($id !== ''): ?>
  <details class="admin-panel mt-4">
    <summary>Danger zone</summary>
    <div class="d-flex mt-3">
      <button class="btn btn-outline-danger" id="open-delete-course" type="button">Delete course</button>
    </div>
  </details>
  <dialog class="admin-panel delete-dialog" id="delete-course-dialog" aria-labelledby="delete-course-title">
    <h2 class="h5" id="delete-course-title">Delete course?</h2>
    <p>This will delete the course and all its sections and lectures from the demo catalog.</p>
    <form method="post">
      <?php tokenField(); ?>
      <label for="delete-confirmation">Type <strong>delete</strong> to confirm.</label>
      <input class="form-control mt-2" id="delete-confirmation" name="delete_confirmation" type="text"
        required pattern="delete" autocomplete="off" autocapitalize="off" spellcheck="false">
      <div class="d-flex flex-wrap gap-2 mt-3">
        <button class="btn btn-outline-light" id="cancel-delete-course" type="button" autofocus>Cancel</button>
        <button class="btn btn-outline-danger" name="delete" value="1" disabled>Delete course</button>
      </div>
    </form>
  </dialog>
<?php endif; ?>
<script src="../assets/js/image_upload.js"></script>
<script src="course_edit.js?v=<?= filemtime(__DIR__ . '/course_edit.js') ?>"></script>
<?php require __DIR__ . '/footer.php'; ?>

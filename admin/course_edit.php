<?php
require __DIR__ . '/catalog.php';
$active = 'courses.php';
$id = inputText($_GET, 'id');
$images = ['thumb-1.webp', 'thumb-2.webp', 'thumb-3.webp', 'thumb-4.webp'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$types = ['video' => 'Video', 'text' => 'Text or exercise', 'quiz' => 'Quiz'];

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
  'title' => '', 'topic' => '', 'level' => 'Beginner', 'description' => '',
  'image' => $images[0], 'pricing' => 'Free', 'price' => '', 'sections' => [],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($id !== '' && isset($_POST['delete'])) {
    unset($catalog[$id]);
    notifyAdmin('Course deleted from the demo catalog.', 'courses.php');
  }

  foreach (['title', 'topic', 'level', 'description', 'image', 'pricing', 'price'] as $field) {
    $course[$field] = inputText($_POST, $field);
  }
  $sections = json_decode(inputText($_POST, 'sections'), true);
  $valid = is_array($sections) && array_is_list($sections);
  $course['sections'] = [];
  foreach ($valid ? $sections : [] as $section) {
    if (!is_array($section) || !is_array($section['lectures'] ?? null)) {
      $valid = false;
      break;
    }
    $titleValue = inputText($section, 'title');
    $valid = $valid && $titleValue !== '';
    $lectures = [];
    foreach ($section['lectures'] as $lecture) {
      if (!is_array($lecture)) {
        $valid = false;
        break;
      }
      $lectureTitle = inputText($lecture, 'title');
      $type = inputText($lecture, 'type');
      $valid = $valid && $lectureTitle !== '' && isset($types[$type]);
      $lectures[] = ['title' => $lectureTitle, 'type' => $type, 'content' => inputText($lecture, 'content')];
    }
    $course['sections'][] = ['title' => $titleValue, 'lectures' => $lectures];
  }

  if (!$valid || $course['title'] === '' || $course['description'] === ''
    || !in_array($course['topic'], $topics, true) || !in_array($course['level'], $levels, true)
    || !in_array($course['image'], $images, true) || !in_array($course['pricing'], ['Free', 'Paid'], true)
    || ($course['pricing'] === 'Paid' && !preg_match('/^[1-9][0-9]{0,8}$/D', $course['price']))) {
    $error = 'Check the required fields, curriculum titles, and price for paid courses.';
    http_response_code(422);
  } else {
    if ($course['pricing'] === 'Free') {
      $course['price'] = '';
    }
    $catalog[$id ?: 'demo-' . bin2hex(random_bytes(6))] = $course;
    notifyAdmin('Course saved in the demo session.', 'courses.php');
  }
}
require __DIR__ . '/header.php';
?>
<a href="courses.php">← Courses</a>
<h1 class="mt-3 mb-4"><?= e($title) ?></h1>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if (!$topics): ?><p class="alert alert-warning">Add a topic before saving a course. <a href="topics.php">Manage topics</a></p><?php endif; ?>
<form method="post" id="course-form">
  <?php tokenField(); ?>
  <input type="hidden" name="sections" id="sections-data" value="<?= e(json_encode($course['sections'])) ?>">
  <section class="admin-panel mb-3">
    <h2 class="h5 mb-3">Course details</h2>
    <div class="row g-3">
      <label class="col-12">Title<input class="form-control" name="title" value="<?= e($course['title']) ?>" required></label>
      <label class="col-md-6">Topic<select class="form-select" name="topic" required>
        <option value="">Select a topic</option>
        <?php foreach ($topics as $topic): ?>
          <option <?= $topic === $course['topic'] ? 'selected' : '' ?>><?= e($topic) ?></option>
        <?php endforeach; ?>
      </select></label>
      <label class="col-md-6">Level<select class="form-select" name="level">
        <?php foreach ($levels as $level): ?>
          <option <?= $level === $course['level'] ? 'selected' : '' ?>><?= e($level) ?></option>
        <?php endforeach; ?>
      </select></label>
      <label class="col-12">Description<textarea class="form-control" name="description" rows="3" required><?= e($course['description']) ?></textarea></label>
      <label class="col-md-4">Thumbnail<select class="form-select" name="image" id="course-image">
        <?php foreach ($images as $image): ?>
          <option <?= $image === $course['image'] ? 'selected' : '' ?>><?= e($image) ?></option>
        <?php endforeach; ?>
      </select><img class="admin-thumb mt-2" id="image-preview" src="../assets/img/<?= e($course['image']) ?>" alt="Thumbnail preview"></label>
      <label class="col-md-4">Pricing<select class="form-select" name="pricing" id="pricing">
        <option value="Free" <?= $course['pricing'] === 'Free' ? 'selected' : '' ?>>Free</option>
        <option value="Paid" <?= $course['pricing'] === 'Paid' ? 'selected' : '' ?>>Paid</option>
      </select></label>
      <label class="col-md-4" id="price-field">Price (Rp)<input class="form-control" type="number" min="1" max="999999999" name="price" value="<?= e($course['price']) ?>"></label>
    </div>
  </section>
  <section class="admin-panel mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h2 class="h5 mb-0">Curriculum</h2>
      <button class="btn btn-outline-light btn-sm" id="add-section" type="button">Add section</button>
    </div>
    <p class="admin-muted mt-3 mb-0" id="empty-sections">No sections yet.</p>
    <div id="sections" class="d-grid gap-3 mt-3"></div>
    <noscript><p class="alert alert-warning">Enable JavaScript to edit the curriculum.</p></noscript>
  </section>
  <div class="d-flex flex-wrap gap-2">
    <button class="btn admin-primary">Save course</button>
    <a class="btn btn-outline-light" href="courses.php">Cancel</a>
  </div>
</form>
<?php if ($id !== ''): ?>
  <details class="admin-panel mt-4">
    <summary>Delete course</summary>
    <form method="post" class="mt-3">
      <?php tokenField(); ?>
      <p>Delete this course and all its sections and lectures from the demo catalog?</p>
      <button class="btn btn-outline-danger" name="delete" value="1">Confirm deletion</button>
    </form>
  </details>
<?php endif; ?>
<template id="section-template">
  <fieldset class="admin-section rounded border border-secondary p-3">
    <legend class="float-none w-auto h6 px-2">Section</legend>
    <label class="d-block">Section title<input class="form-control" data-field="title" required></label>
    <div class="lectures mt-3"></div>
    <div class="d-flex flex-wrap gap-2 mt-3">
      <button class="btn btn-outline-light btn-sm add-lecture" type="button">Add lecture</button>
      <button class="btn btn-outline-danger btn-sm remove-section" type="button">Remove section</button>
    </div>
  </fieldset>
</template>
<template id="lecture-template">
  <div class="admin-lecture py-3">
    <div class="row g-2">
      <label class="col-md-8">Lecture title<input class="form-control" data-field="title" required></label>
      <label class="col-md-4">Type<select class="form-select" data-field="type">
        <?php foreach ($types as $value => $label): ?><option value="<?= e($value) ?>"><?= e($label) ?></option><?php endforeach; ?>
      </select></label>
      <label class="col-12">Content<textarea class="form-control" rows="3" data-field="content"></textarea></label>
    </div>
    <button class="btn btn-outline-danger btn-sm mt-2 remove-lecture" type="button">Remove lecture</button>
  </div>
</template>
<script src="course_edit.js"></script>
<?php require __DIR__ . '/footer.php'; ?>

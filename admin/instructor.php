<?php
require_once __DIR__ . '/bootstrap.php';
requireAdmin();

$title = 'Instructor';
$active = 'instructor.php';
$socials = [
  'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'x' => 'X',
  'threads' => 'Threads', 'youtube' => 'YouTube', 'github' => 'GitHub',
];
$fields = ['full_name' => 'Full name', 'title' => 'Occupation', 'biodata' => 'Biodata'] + $socials;
$profile = ($_SESSION['instructor'] ?? []) + array_fill_keys(array_keys($fields), '');
$photo = $profile['photo'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  foreach ($fields as $field => $label) {
    $profile[$field] = inputText($_POST, $field);
  }

  $errors = [];
  foreach (['full_name', 'title', 'biodata'] as $field) {
    if ($profile[$field] === '') {
      $errors[] = $fields[$field] . ' is required.';
    }
  }
  foreach ($socials as $field => $label) {
    $url = $profile[$field];
    if ($url !== '' && (!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $url))) {
      $errors[] = 'Enter a valid HTTP or HTTPS URL for ' . $label . '.';
    }
  }

  $upload = $_FILES['photo'] ?? null;
  if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $upload['tmp_name'];
    $allowedTypes = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png', IMAGETYPE_WEBP => 'image/webp'];
    $dimensions = $upload['error'] === UPLOAD_ERR_OK && $upload['size'] <= 2 * 1024 * 1024 && is_uploaded_file($file)
      ? @getimagesize($file)
      : false;
    if (!$dimensions || !isset($allowedTypes[$dimensions[2]]) || ($bytes = file_get_contents($file)) === false) {
      $errors[] = 'Upload a JPG, PNG, or WebP image up to 2 MB.';
    } else {
      $profile['photo'] = 'data:' . $allowedTypes[$dimensions[2]] . ';base64,' . base64_encode($bytes);
    }
  }

  if (!$errors) {
    $_SESSION['instructor'] = $profile;
    notifyAdmin('Instructor profile saved in the demo session.', 'instructor.php');
  }
  http_response_code(422);
}

require __DIR__ . '/header.php';
?>
<h1 class="mb-4">Instructor</h1>
<?php adminNotice(); ?>
<?php if (!empty($errors)): ?>
  <ul class="alert alert-danger ps-5" role="alert">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <?php tokenField(); ?>
  <section class="admin-panel mb-3">
    <div class="row g-3">
      <?php foreach (['full_name', 'title'] as $field): ?>
        <label class="col-12 col-md-6">
          <?= e($fields[$field]) ?>
          <input class="form-control" name="<?= e($field) ?>" value="<?= e($profile[$field]) ?>" required>
        </label>
      <?php endforeach; ?>
      <label class="col-12 col-md-6">
        Biodata
        <textarea class="form-control" name="biodata" rows="5" data-plain-text required><?= e($profile['biodata']) ?></textarea>
      </label>
      <div class="col-12 col-md-6">
        <label class="d-block mb-2" for="thumbnail-upload">Profile photo</label>
        <div class="thumbnail-dropzone position-relative" id="thumbnail-dropzone">
          <input class="visually-hidden" type="file" name="photo" id="thumbnail-upload"
            accept="image/jpeg,image/png,image/webp" aria-describedby="thumbnail-help">
          <img class="admin-thumb<?= $photo === '' ? ' d-none' : '' ?>" id="image-preview"
            <?php if ($photo !== ''): ?>src="<?= e($photo) ?>"<?php endif; ?> alt="Profile photo preview">
          <label class="stretched-link" for="thumbnail-upload">Choose or drop a profile photo</label>
          <small class="admin-muted" id="thumbnail-help">JPG, PNG, or WebP · Up to 2 MB</small>
          <small id="thumbnail-filename" aria-live="polite" hidden></small>
        </div>
      </div>
    </div>
  </section>
  <fieldset class="admin-panel mb-3">
    <legend class="h5 mb-3">Social media</legend>
    <div class="row g-3">
      <?php foreach ($socials as $field => $label): ?>
        <label class="col-12 col-md-6">
          <?= e($label) ?>
          <input class="form-control" type="url" name="<?= e($field) ?>" value="<?= e($profile[$field]) ?>" placeholder="https://">
        </label>
      <?php endforeach; ?>
    </div>
  </fieldset>
  <button class="btn admin-primary">Save profile</button>
</form>
<script src="../assets/js/image_upload.js"></script>
<?php require __DIR__ . '/footer.php'; ?>

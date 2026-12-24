<?php
require __DIR__ . '/includes/account.php';

$learner = requireAccount();
$account = accountDetails();
$fullName = $account['full_name'];
$biography = $account['biography'];
$error = null;
$saved = $_SESSION['profile_saved'] ?? false;
unset($_SESSION['profile_saved']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
  $fullName = is_string($_POST['full_name'] ?? null) ? trim($_POST['full_name']) : '';
  $biography = is_string($_POST['biography'] ?? null) ? trim($_POST['biography']) : '';
  $upload = $_FILES['photo'] ?? null;
  $photo = null;

  if (!validAccountPost()) {
    http_response_code(403);
    $error = 'Your session has expired. Please try again.';
  } elseif ($fullName === '' || mb_strlen($fullName) > 100 || preg_match('/[\x00-\x1F\x7F]/', $fullName) || !mb_check_encoding($fullName)) {
    $error = 'Enter a full name of up to 100 characters.';
  } elseif (mb_strlen($biography) > 1000 || !mb_check_encoding($biography)) {
    $error = 'Enter a biography of up to 1,000 characters.';
  } elseif ($upload !== null && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
    if (
      $upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 2 * 1024 * 1024
      || !is_uploaded_file($upload['tmp_name'])
    ) {
      $error = 'Choose a JPG, PNG, or WebP photo up to 2 MB.';
    } else {
      $dimensions = @getimagesize($upload['tmp_name']);
      if (
        $dimensions === false || !in_array($dimensions[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
        || $dimensions[0] < 1 || $dimensions[1] < 1 || max($dimensions[0], $dimensions[1]) > 4096
      ) {
        $error = 'Choose a JPG, PNG, or WebP photo up to 4,096 pixels on each side.';
      } else {
        $image = @imagecreatefromstring(file_get_contents($upload['tmp_name']));
        if ($image === false) {
          $error = 'This photo could not be opened. Choose another image.';
        } else {
          $size = min($dimensions[0], $dimensions[1]);
          $avatar = imagecreatetruecolor(512, 512);
          imagealphablending($avatar, false);
          imagesavealpha($avatar, true);
          imagecopyresampled(
            $avatar, $image, 0, 0,
            intdiv($dimensions[0] - $size, 2), intdiv($dimensions[1] - $size, 2),
            512, 512, $size, $size
          );
          ob_start();
          imagewebp($avatar, null, 88);
          $photo = ob_get_clean();
          if ($photo === '') {
            $error = 'This photo could not be saved. Choose another image.';
          }
        }
      }
    }
  }

  if ($error === null) {
    $_SESSION['demo_account']['full_name'] = $fullName;
    $_SESSION['demo_account']['biography'] = $biography;
    if ($photo !== null) {
      $_SESSION['demo_account']['photo'] = $photo;
    }
    $_SESSION['profile_saved'] = true;
    header('Location: profile.php', true, 303);
    exit;
  }
}

$pageTitle = 'Edit Profile';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner account-settings">
    <?php require __DIR__ . '/partials/account_nav.php'; ?>
    <div class="account-settings-content">
      <header class="account-settings-header">
        <h1><?= accountEscape($pageTitle) ?></h1>
      </header>

      <form class="account-settings-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="<?= accountEscape(accountToken()) ?>">
        <?php if ($error !== null): ?>
          <p class="alert alert-danger mb-0" role="alert"><?= accountEscape($error) ?></p>
        <?php elseif ($saved): ?>
          <p class="alert alert-success mb-0" role="status">Profile updated.</p>
        <?php endif; ?>

        <div>
          <label class="form-label" for="profile-full-name">Full name</label>
          <input class="form-control" type="text" id="profile-full-name" name="full_name"
            autocomplete="name" maxlength="100" value="<?= accountEscape($fullName) ?>" required>
        </div>

        <div>
          <label class="form-label" for="profile-biography">Biography <span class="text-secondary fst-italic fw-normal">(Optional)</span></label>
          <textarea class="form-control" id="profile-biography" name="biography" rows="5" maxlength="1000"
            aria-describedby="profile-biography-help"><?= accountEscape($biography) ?></textarea>
          <p class="account-field-help" id="profile-biography-help">Up to 1,000 characters.</p>
        </div>

        <div class="account-settings-group">
          <label class="form-label" for="thumbnail-upload">Photo <span class="text-secondary fst-italic fw-normal">(Optional)</span></label>
          <div class="profile-photo-dropzone position-relative" id="thumbnail-dropzone">
            <input class="visually-hidden" type="file" id="thumbnail-upload" name="photo"
              accept="image/jpeg,image/png,image/webp" aria-describedby="profile-photo-help">
            <img class="profile-photo-preview" id="image-preview"
              src="<?= accountEscape(profilePhotoUrl($learner)) ?>" alt="Profile photo preview">
            <label class="stretched-link" for="thumbnail-upload">Choose or drop a profile photo</label>
            <small id="thumbnail-filename" aria-live="polite" hidden></small>
          </div>
          <p class="account-field-help" id="profile-photo-help">JPG, PNG, or WebP, up to 2 MB. Images are cropped to a square.</p>
        </div>

        <button class="btn btn-brown" type="submit">Update profile</button>
      </form>
    </div>
  </div>
</main>

<script src="assets/js/image_upload.js"></script>
<?php require __DIR__ . '/partials/footer.php'; ?>

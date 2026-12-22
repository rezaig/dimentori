<?php
require __DIR__ . '/catalog.php';
$active = 'topics.php';
$title = 'Topics';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $original = inputText($_POST, 'original');
  $name = inputText($_POST, 'name');
  $index = array_search($original, $topics, true);
  if (isset($_POST['delete'])) {
    if ($index === false || in_array($original, array_column($catalog, 'topic'), true)) {
      $error = 'Remove this topic from its courses before deleting it.';
    } else {
      array_splice($topics, $index, 1);
      notifyAdmin('Topic deleted.', 'topics.php');
    }
  } elseif (($original !== '' && $index === false) || $name === '' || strlen($name) > 100) {
    $error = 'Enter a valid topic name.';
  } elseif (in_array(strtolower($name), array_map('strtolower', array_diff($topics, [$original])), true)) {
    $error = 'This topic name is already in use.';
  } else {
    if ($index === false) {
      $topics[] = $name;
    } else {
      $topics[$index] = $name;
      foreach ($catalog as &$course) {
        if ($course['topic'] === $original) {
          $course['topic'] = $name;
        }
      }
      unset($course);
    }
    notifyAdmin('Topic saved.', 'topics.php');
  }
}
require __DIR__ . '/header.php';
?>
<h1>Topics</h1>
<p class="admin-muted mb-4">Choose from these topics when adding or editing a course.</p>
<?php adminNotice(); ?>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
<div class="admin-panel mb-3">
  <h2 class="h5">Add topic</h2>
  <form method="post" class="d-flex flex-wrap align-items-end gap-2">
    <?php tokenField(); ?>
    <label class="flex-grow-1">Topic name<input class="form-control" name="name" maxlength="100" required></label>
    <button class="btn admin-primary">Add</button>
  </form>
</div>
<div class="admin-panel">
  <h2 class="h5 mb-3">Topic list</h2>
  <?php if (!$topics): ?><p class="mb-0">No topics yet.</p><?php endif; ?>
  <?php foreach ($topics as $topic): ?>
    <?php $used = count(array_keys(array_column($catalog, 'topic'), $topic, true)); ?>
    <form method="post" class="d-flex flex-wrap align-items-end gap-2 mb-3">
      <?php tokenField(); ?>
      <input type="hidden" name="original" value="<?= e($topic) ?>">
      <label class="flex-grow-1"><?= e($topic) ?> · <?= $used ?> <?= $used === 1 ? 'course' : 'courses' ?><input class="form-control" name="name" value="<?= e($topic) ?>" maxlength="100" required></label>
      <button class="btn btn-outline-light">Save</button>
      <?php if (!$used): ?><button class="btn btn-outline-danger" name="delete" value="1" data-delete-confirm="Delete this topic?" formnovalidate>Delete</button><?php endif; ?>
    </form>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>

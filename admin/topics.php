<?php
require __DIR__ . '/catalog.php';
$active = 'topics.php';
$title = 'Topics';

$usedTopics = [];
foreach ($catalog as $course) {
  foreach ($course['topics'] as $topic) {
    $usedTopics[$topic] = true;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $original = inputText($_POST, 'original');
  $name = inputText($_POST, 'name');
  $index = array_search($original, $topics, true);
  if (isset($_POST['delete'])) {
    if ($index === false || isset($usedTopics[$original])) {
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
        $course['topics'] = array_map(static fn($topic) => $topic === $original ? $name : $topic, $course['topics']);
      }
      unset($course);
    }
    notifyAdmin('Topic saved.', 'topics.php');
  }
}
$editTopic = inputText($_GET, 'edit');
$isEditing = in_array($editTopic, $topics, true);
require __DIR__ . '/header.php';
?>
<h1>Topics</h1>
<p class="admin-muted mb-4">Choose from these topics when adding or editing a course.</p>
<?php adminNotice(); ?>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
<div class="admin-panel mb-3">
  <h2 class="h5"><?= $isEditing ? 'Edit topic' : 'Add topic' ?></h2>
  <form method="post" class="d-flex align-items-end gap-2">
    <?php tokenField(); ?>
    <?php if ($isEditing): ?>
      <input type="hidden" name="original" value="<?= e($editTopic) ?>">
    <?php endif; ?>
    <label class="flex-grow-1">Topic name<input class="form-control" name="name" value="<?= e($name ?? ($isEditing ? $editTopic : '')) ?>" maxlength="100" required></label>
    <div class="d-flex justify-content-end gap-2">
      <button class="btn admin-primary"><?= $isEditing ? 'Save' : 'Add' ?></button>
      <?php if ($isEditing): ?><a class="btn btn-outline-light" href="topics.php">Cancel</a><?php endif; ?>
    </div>
  </form>
</div>
<div class="admin-panel">
  <h2 class="h5 mb-3">Topic list</h2>
  <?php if (!$topics): ?>
    <p class="mb-0">No topics yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-dark align-middle mb-0">
        <tbody>
          <?php foreach ($topics as $topic): ?>
            <?php $used = isset($usedTopics[$topic]); ?>
            <tr>
              <th scope="row"><?= e($topic) ?></th>
              <td class="text-nowrap">
                <form method="post" action="topics.php" class="d-flex gap-2">
                  <?php tokenField(); ?>
                  <input type="hidden" name="original" value="<?= e($topic) ?>">
                  <a class="btn btn-sm btn-outline-light" href="topics.php?edit=<?= rawurlencode($topic) ?>" aria-label="Edit <?= e($topic) ?>">Edit</a>
                  <button class="btn btn-link btn-sm text-decoration-underline remove-topic" name="delete" value="1" data-delete-confirm="<?= $used ? 'This topic is still used by a course.' : 'Delete this topic?' ?>" aria-label="Delete <?= e($topic) ?>" <?= $used ? 'data-delete-blocked' : '' ?>>Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>

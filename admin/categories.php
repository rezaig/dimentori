<?php
require __DIR__ . '/catalog.php';
$active = 'categories.php';
$title = 'Categories';
$courseCategories = array_column($catalog, 'category');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $original = inputText($_POST, 'original');
  $name = inputText($_POST, 'name');
  $index = array_search($original, $categories, true);

  if (isset($_POST['delete'])) {
    if ($index === false || in_array($original, $courseCategories, true)) {
      $error = 'This category cannot be deleted while it is in use.';
    } else {
      array_splice($categories, $index, 1);
      notifyAdmin('Category deleted.', 'categories.php');
    }
  } elseif (($original !== '' && $index === false) || $name === '' || strlen($name) > 100) {
    $error = 'Enter a valid category name.';
  } elseif (in_array(strtolower($name), array_map('strtolower', array_diff($categories, [$original])), true)) {
    $error = 'This category name is already in use.';
  } else {
    if ($index === false) {
      $categories[] = $name;
    } else {
      $categories[$index] = $name;
      foreach ($catalog as &$course) {
        if ($course['category'] === $original) {
          $course['category'] = $name;
        }
      }
      unset($course);
    }
    notifyAdmin('Category saved.', 'categories.php');
  }
}

$editCategory = inputText($_GET, 'edit');
$isEditing = in_array($editCategory, $categories, true);
require __DIR__ . '/header.php';
?>
<h1 class="mb-4">Categories</h1>
<?php adminNotice(); ?>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
<div class="admin-panel mb-3">
  <h2 class="h5"><?= $isEditing ? 'Edit category' : 'Add category' ?></h2>
  <form method="post" class="d-flex flex-wrap align-items-end gap-2">
    <?php tokenField(); ?>
    <?php if ($isEditing): ?>
      <input type="hidden" name="original" value="<?= e($editCategory) ?>">
    <?php endif; ?>
    <label class="flex-grow-1">Category name
      <input class="form-control" name="name" value="<?= e($name ?? $editCategory) ?>" maxlength="100" required>
    </label>
    <button class="btn admin-primary"><?= $isEditing ? 'Save' : 'Add' ?></button>
    <?php if ($isEditing): ?><a class="btn btn-outline-light" href="categories.php">Cancel</a><?php endif; ?>
  </form>
</div>
<div class="admin-panel">
  <h2 class="h5 mb-3">Category list</h2>
  <?php if (!$categories): ?>
    <p class="mb-0">No categories yet.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-dark align-middle mb-0">
        <tbody>
          <?php foreach ($categories as $category): ?>
            <?php $used = in_array($category, $courseCategories, true); ?>
            <tr>
              <th scope="row"><?= e($category) ?></th>
              <td class="text-nowrap">
                <form method="post" action="categories.php" class="d-flex gap-2">
                  <?php tokenField(); ?>
                  <input type="hidden" name="original" value="<?= e($category) ?>">
                  <a class="btn btn-sm btn-outline-light" href="categories.php?edit=<?= rawurlencode($category) ?>" aria-label="Edit <?= e($category) ?>">Edit</a>
                  <button class="btn btn-link btn-sm text-decoration-underline remove-category" name="delete" value="1" aria-label="Delete <?= e($category) ?>"
                    data-delete-confirm="<?= $used ? 'This category is still used by a course.' : 'Delete this category?' ?>"
                    <?= $used ? 'data-delete-blocked="Category in use"' : '' ?>>Delete</button>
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

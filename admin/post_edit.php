<?php
require __DIR__ . '/blog_data.php';
$id = inputText($_GET, 'id');
if ($id !== '' && !isset($posts[$id])) {
  go('post.php');
}
$title = $id === '' ? 'New post' : 'Edit post';
$active = 'post.php';
$enableCodeLanguages = true;
$post = $posts[$id] ?? ['title' => '', 'category' => '', 'content' => '', 'summary' => '', 'status' => 'Draft'];
require __DIR__ . '/header.php';
?>
<h1 class="mb-4"><?= e($title) ?></h1>
<p class="alert alert-info" role="status" data-mock-notice hidden></p>
<form method="post" data-mock-form class="row g-3">
  <?php tokenField(); ?>
  <div class="col-lg-8">
    <div class="admin-panel d-grid gap-3">
      <label>Title
        <input class="form-control fs-5" name="title" value="<?= e($post['title']) ?>" required>
      </label>
      <label>Summary
        <textarea class="form-control" rows="2" name="summary" data-plain-text><?= e($post['summary']) ?></textarea>
      </label>
      <div>
        <label for="content" class="form-label">Article</label>
        <textarea id="content" class="form-control" name="content" data-field="content" aria-label="Article" rows="14"><?= e($post['content']) ?></textarea>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="admin-panel d-grid gap-3">
      <label>Post category
        <select class="form-select" name="category" required>
          <option value="">Choose a category</option>
          <?php foreach ($categories as $category): ?>
            <option value="<?= e($category) ?>" <?= $category === $post['category'] ? 'selected' : '' ?>><?= e($category) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <?php if (!$categories): ?><a href="post_categories.php">Add a post category</a><?php endif; ?>
      <label>Status
        <select class="form-select" name="status">
          <option>Draft</option>
          <option <?= $post['status'] === 'Published' ? 'selected' : '' ?>>Published</option>
        </select>
      </label>
      <div class="d-flex gap-2">
        <button class="btn admin-primary">Save post</button>
        <a class="btn btn-outline-light" href="post.php">Cancel</a>
      </div>
    </div>
    <?php if ($id !== ''): ?>
      <details class="admin-panel mt-4">
        <summary>Danger zone</summary>
        <button class="btn btn-outline-danger mt-3" type="submit" form="delete-post" name="delete" value="<?= e($id) ?>"
          data-delete-confirm="Delete “<?= e($post['title']) ?>”?">Delete post</button>
      </details>
    <?php endif; ?>
  </div>
</form>
<?php if ($id !== ''): ?>
  <form id="delete-post" method="post" data-mock-form>
    <?php tokenField(); ?>
  </form>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>

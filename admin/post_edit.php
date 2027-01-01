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
<a class="d-inline-block mb-3" href="post.php"><span aria-hidden="true">←</span> Back to Posts</a>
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
      <div>
        <label class="d-block mb-2" for="thumbnail-upload">Thumbnail</label>
        <div class="thumbnail-dropzone position-relative" id="thumbnail-dropzone">
          <input class="visually-hidden" type="file" id="thumbnail-upload" accept="image/jpeg,image/png,image/webp" aria-describedby="thumbnail-help">
          <img class="admin-thumb<?= isset($post['image']) ? '' : ' d-none' ?>" id="image-preview"
            <?php if (isset($post['image'])): ?>src="../<?= e($post['image']) ?>"<?php endif; ?> alt="Thumbnail preview">
          <label class="stretched-link" for="thumbnail-upload">Choose or drop a thumbnail</label>
          <small id="thumbnail-help">JPG, PNG, or WebP</small>
          <small id="thumbnail-filename" aria-live="polite" hidden></small>
        </div>
      </div>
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
<script src="../assets/js/image_upload.js"></script>
<?php require __DIR__ . '/footer.php'; ?>

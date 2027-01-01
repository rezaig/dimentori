<?php
require __DIR__ . '/blog_data.php';
$title = 'Posts';
$active = 'post.php';
require __DIR__ . '/header.php';
?>
<div class="d-flex align-items-center justify-content-between mb-4">
  <h1 class="mb-0">Posts</h1>
  <a class="btn admin-primary" href="post_edit.php">New post</a>
</div>
<p class="alert alert-info" role="status" data-mock-notice hidden></p>
<div class="admin-panel">
  <?php if (!$posts): ?>
    <p class="mb-0">No posts yet.</p>
  <?php endif; ?>
  <?php foreach ($posts as $id => $post): ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 py-3 <?= $id !== array_key_first($posts) ? 'border-top border-secondary' : '' ?>">
      <div class="text-break">
        <h2 class="h5 mb-1"><a href="post_edit.php?id=<?= rawurlencode($id) ?>"><?= e($post['title']) ?></a></h2>
        <span class="small"><?= e($post['category']) ?> · <?= e($post['status']) ?></span>
      </div>
      <form method="post" data-mock-form class="d-flex gap-2">
        <?php tokenField(); ?>
        <a class="btn btn-sm btn-outline-light" href="post_edit.php?id=<?= rawurlencode($id) ?>">Edit</a>
        <button class="btn btn-sm btn-outline-danger" name="delete" value="<?= e($id) ?>" data-delete-confirm="Delete “<?= e($post['title']) ?>”?">Delete</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>

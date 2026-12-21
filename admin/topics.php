<?php
require __DIR__ . '/catalog.php';
$active = 'topics.php';
$title = 'Topik';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $original = inputText($_POST, 'original');
  $name = inputText($_POST, 'name');
  $index = array_search($original, $topics, true);
  if (isset($_POST['delete'])) {
    if ($index === false || in_array($original, array_column($catalog, 'topic'), true)) {
      $error = 'Topik hanya bisa dihapus ketika sudah tidak digunakan oleh kursus.';
    } else {
      array_splice($topics, $index, 1);
      notifyAdmin('Topik dihapus.', 'topics.php');
    }
  } elseif (($original !== '' && $index === false) || $name === '' || strlen($name) > 100) {
    $error = 'Masukkan nama topik yang valid.';
  } elseif (in_array(strtolower($name), array_map('strtolower', array_diff($topics, [$original])), true)) {
    $error = 'Nama topik sudah digunakan.';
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
    notifyAdmin('Topik disimpan.', 'topics.php');
  }
}
require __DIR__ . '/header.php';
?>
<h1>Topik</h1>
<p class="admin-muted mb-4">Topik tersedia saat menambah atau mengedit kursus.</p>
<?php adminNotice(); ?>
<?php if (isset($error)): ?><p class="alert alert-danger" role="alert"><?= e($error) ?></p><?php endif; ?>
<div class="admin-panel mb-3">
  <h2 class="h5">Tambah topik</h2>
  <form method="post" class="d-flex flex-wrap align-items-end gap-2">
    <?php tokenField(); ?>
    <label class="flex-grow-1">Nama topik<input class="form-control" name="name" maxlength="100" required></label>
    <button class="btn admin-primary">Tambah</button>
  </form>
</div>
<div class="admin-panel">
  <h2 class="h5 mb-3">Daftar topik</h2>
  <?php if (!$topics): ?><p class="mb-0">Belum ada topik.</p><?php endif; ?>
  <?php foreach ($topics as $topic): ?>
    <?php $used = count(array_keys(array_column($catalog, 'topic'), $topic, true)); ?>
    <form method="post" class="d-flex flex-wrap align-items-end gap-2 mb-3">
      <?php tokenField(); ?>
      <input type="hidden" name="original" value="<?= e($topic) ?>">
      <label class="flex-grow-1"><?= e($topic) ?> · <?= $used ?> kursus<input class="form-control" name="name" value="<?= e($topic) ?>" maxlength="100" required></label>
      <button class="btn btn-outline-light">Simpan</button>
      <?php if (!$used): ?><button class="btn btn-outline-danger" name="delete" value="1" formnovalidate>Hapus</button><?php endif; ?>
    </form>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>

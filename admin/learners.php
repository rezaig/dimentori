<?php
require __DIR__ . '/bootstrap.php';
requireAdmin();

$learners = require __DIR__ . '/../data/learners.php';
$active = 'learners.php';
$title = 'Learners';
require __DIR__ . '/header.php';
?>
<h1 class="mb-4">Learners</h1>
<div class="admin-panel">
  <table class="table table-dark align-middle learner-list mb-0">
    <thead>
      <tr>
        <th scope="col"><span class="visually-hidden">Learner</span></th>
        <th scope="col" class="text-center">Transactions</th>
        <th scope="col"><span class="visually-hidden">Actions</span></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($learners as $id => $learner): ?>
        <?php $detailUrl = 'learner_detail.php?id=' . rawurlencode($id); ?>
        <tr>
          <th scope="row">
            <div class="d-flex align-items-center gap-3">
              <?php require __DIR__ . '/learner_avatar.php'; ?>
              <div class="text-break">
                <a href="<?= e($detailUrl) ?>"><?= e($learner['full_name']) ?></a>
                <span class="d-block small fw-normal"><?= e($learner['email']) ?></span>
              </div>
            </div>
          </th>
          <td class="text-center"><?= count($learner['purchases']) ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-light text-nowrap" href="<?= e($detailUrl) ?>">View<span class="visually-hidden"> <?= e($learner['full_name']) ?></span></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>

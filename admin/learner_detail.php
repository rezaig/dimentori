<?php
require __DIR__ . '/bootstrap.php';
requireAdmin();

$learners = require __DIR__ . '/../data/learners.php';
$learner = $learners[inputText($_GET, 'id')] ?? null;
if ($learner === null) {
  http_response_code(404);
}
$active = 'learners.php';
$title = $learner['full_name'] ?? 'Learner not found';
require __DIR__ . '/header.php';
?>
<a class="d-inline-block mb-3" href="learners.php">← Back to Learners</a>
<?php if ($learner === null): ?>
  <h1>Learner not found</h1>
<?php else: ?>
  <section class="admin-panel learner-profile d-flex flex-column flex-sm-row align-items-start gap-3 gap-sm-4 mb-4">
    <?php require __DIR__ . '/learner_avatar.php'; ?>
    <div class="text-break">
      <h1 class="h3 mb-1"><?= e($learner['full_name']) ?></h1>
      <p class="admin-muted"><?= e($learner['email']) ?></p>
      <h2 class="h6 mb-1">Bio</h2>
      <p class="mb-0 admin-muted"><?= $learner['biography'] === '' ? 'No bio provided.' : nl2br(e($learner['biography'])) ?></p>
    </div>
  </section>
  <section class="admin-panel">
    <h2 class="h5 mb-3" id="transaction-history">Transaction history</h2>
    <?php if (!$learner['purchases']): ?>
      <p class="admin-muted mb-0">No transactions yet.</p>
    <?php else: ?>
      <table class="table table-dark align-middle learner-history mb-0" aria-labelledby="transaction-history">
        <thead>
          <tr>
            <th scope="col">Item</th>
            <th scope="col">Date</th>
            <th scope="col">Payment method</th>
            <th scope="col" class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($learner['purchases'] as $id => $purchase): ?>
            <tr>
              <th scope="row">
                <?= e($purchase['plan_title']) ?>
                <span class="d-block small admin-muted fw-normal"><?= $purchase['type'] === 'Individual purchase' ? 'Course purchase' : e($purchase['type']) ?></span>
              </th>
              <td>
                <?= e($purchase['purchased_on']) ?>
                <span class="d-block small admin-muted"><?= e($id) ?></span>
              </td>
              <td><?= e($purchase['payment_method']) ?></td>
              <td class="text-end text-nowrap fw-semibold"><?= e($purchase['total_price']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </section>
<?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>

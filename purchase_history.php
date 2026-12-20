<?php
require __DIR__ . '/includes/account.php';
require __DIR__ . '/includes/purchases.php';

requireAccount();
$purchases = coursePurchases();
$receiptId = $_GET['receipt'] ?? null;
$receipt = is_string($receiptId) ? ($purchases[$receiptId] ?? null) : null;
if ($receiptId !== null && $receipt === null) {
  http_response_code(404);
}

$pageTitle = $receiptId === null ? 'Purchase History' : 'Receipt';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <?php if ($receiptId !== null): ?>
      <a class="learn-back d-print-none" href="purchase_history.php">← Back to Purchase History</a>
      <?php if ($receipt === null): ?>
        <h1 class="display-5 mt-3">Receipt not found</h1>
      <?php else: ?>
        <section class="my-courses-panel purchase-receipt mt-3" aria-labelledby="receipt-heading">
          <h1 class="display-5 mb-4" id="receipt-heading">Course receipt</h1>
          <dl class="mb-4">
            <dt>Receipt number</dt>
            <dd><?= accountEscape($receiptId) ?></dd>
            <dt>Course</dt>
            <dd><?= accountEscape($receipt['course_title']) ?></dd>
            <dt>Date</dt>
            <dd><?= accountEscape($receipt['purchased_on']) ?></dd>
            <dt>Total price</dt>
            <dd><?= accountEscape($receipt['total_price']) ?></dd>
            <dt>Payment method</dt>
            <dd><?= accountEscape($receipt['payment_method']) ?></dd>
          </dl>
          <button class="btn btn-brown d-print-none" type="button" onclick="window.print()">Print receipt</button>
        </section>
      <?php endif; ?>
    <?php else: ?>
      <h1 class="display-5 mb-4" id="purchase-history-heading">Purchase History</h1>
      <?php if (!$purchases): ?>
        <div class="my-courses-panel">
          <p>You haven’t purchased any courses yet.</p>
          <a class="btn btn-brown" href="courses.php">Explore courses</a>
        </div>
      <?php else: ?>
        <div class="my-courses-panel table-responsive" role="region" aria-labelledby="purchase-history-heading" tabindex="0">
          <table class="table purchase-history-table align-middle mb-0">
            <thead>
              <tr>
                <th scope="col">Course</th>
                <th scope="col">Date</th>
                <th scope="col">Total price</th>
                <th scope="col">Payment method</th>
                <th scope="col">Receipt/Invoice</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($purchases as $id => $purchase): ?>
                <tr>
                  <th scope="row">
                    <?php if ($purchase['course_slug'] !== null): ?>
                      <a class="learn-back" href="course_detail.php?course=<?= rawurlencode($purchase['course_slug']) ?>"><?= accountEscape($purchase['course_title']) ?></a>
                    <?php else: ?>
                      <?= accountEscape($purchase['course_title']) ?>
                    <?php endif; ?>
                  </th>
                  <td class="text-nowrap"><?= accountEscape($purchase['purchased_on']) ?></td>
                  <td class="text-nowrap"><?= accountEscape($purchase['total_price']) ?></td>
                  <td><?= accountEscape($purchase['payment_method']) ?></td>
                  <td>
                    <a class="learn-back text-nowrap" href="purchase_history.php?receipt=<?= rawurlencode((string) $id) ?>" aria-label="View receipt for <?= accountEscape($purchase['course_title']) ?>">View receipt</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

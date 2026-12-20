<?php
$purchases = require __DIR__ . '/data/purchases.php';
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
        <?php
        $documentTitle = 'Receipt';
        $documentNumber = $receiptId;
        $purchase = $receipt;
        require __DIR__ . '/partials/purchase_document.php';
        ?>
      <?php endif; ?>
    <?php else: ?>
      <h1 class="display-5 mb-2" id="purchase-history-heading">Purchase History</h1>
      <p class="my-courses-secondary mb-4">Sample transactions</p>
      <div class="my-courses-panel table-responsive" role="region" aria-labelledby="purchase-history-heading" tabindex="0">
        <table class="table purchase-history-table align-middle mb-0">
          <thead>
            <tr>
              <th scope="col"><span class="visually-hidden">Course</span></th>
              <th scope="col">Date</th>
              <th scope="col">Total price</th>
              <th scope="col">Payment method</th>
              <th scope="col"><span class="visually-hidden">Receipt and invoice</span></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($purchases as $id => $purchase): ?>
              <tr>
                <th scope="row">
                  <a class="learn-back" href="course_detail.php?course=<?= rawurlencode($purchase['course_slug']) ?>"><?= accountEscape($purchase['course_title']) ?></a>
                </th>
                <td class="text-nowrap"><?= accountEscape($purchase['purchased_on']) ?></td>
                <td class="text-nowrap"><?= accountEscape($purchase['total_price']) ?></td>
                <td><?= accountEscape($purchase['payment_method']) ?></td>
                <td>
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <a class="btn btn-sm purchase-history-action" href="purchase_history.php?receipt=<?= rawurlencode((string) $id) ?>" aria-label="Receipt for <?= accountEscape($purchase['course_title']) ?>">Receipt</a>
                    <a class="btn btn-sm purchase-history-action" href="invoice.php?purchase=<?= rawurlencode((string) $id) ?>" aria-label="Invoice for <?= accountEscape($purchase['course_title']) ?>">Invoice</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

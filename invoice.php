<?php
$purchases = require __DIR__ . '/data/purchases.php';
$purchaseId = $_GET['purchase'] ?? null;
$purchase = is_string($purchaseId) ? ($purchases[$purchaseId] ?? null) : null;
if ($purchase === null) {
  http_response_code(404);
}

$pageTitle = 'Invoice';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <a class="learn-back d-print-none" href="purchase_history.php">← Back to Purchase History</a>
    <?php if ($purchase === null): ?>
      <h1 class="display-5 mt-3">Invoice not found</h1>
    <?php else: ?>
      <?php
      $documentTitle = 'Invoice';
      $documentNumber = 'INV-' . $purchaseId;
      require __DIR__ . '/partials/purchase_document.php';
      ?>
    <?php endif; ?>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
require __DIR__ . '/includes/account.php';
requireAccount();

$showTransactions = ($_GET['type'] ?? '') === 'transaction';
if ($showTransactions) {
  $purchases = require __DIR__ . '/data/purchases.php';
  $notifications = [];
  foreach ($purchases as $id => $purchase) {
    $item = $purchase['plan_title'];
    if ($purchase['type'] === 'Subscription') {
      $item = 'Dimentori subscription (' . $item . ')';
    }
    $notifications[] = [
      'icon' => 'fa-receipt',
      'title' => 'Payment received for ' . $item,
      'message' => $purchase['total_price'] . ' via ' . $purchase['payment_method'],
      'date' => $purchase['purchased_on'],
      'url' => 'purchase_history.php?receipt=' . rawurlencode($id),
    ];
  }
} else {
  $notifications = [
    [
      'icon' => 'fa-book-open',
      'title' => 'Build your first JavaScript project',
      'message' => 'Follow along as you build a habit tracker, one feature at a time.',
      'date' => '21 Dec 2026',
      'url' => 'blog_detail.php?post=build-your-first-javascript-project',
    ],
    [
      'icon' => 'fa-graduation-cap',
      'title' => 'Error Handling in Go is now free',
      'message' => 'Learn how to add context to errors and handle them across packages.',
      'date' => '18 Dec 2026',
      'url' => 'course_detail.php?course=error-handling-in-go',
    ],
    [
      'icon' => 'fa-certificate',
      'title' => 'Your certificates are ready',
      'message' => 'View and download certificates for your completed courses.',
      'date' => '12 Dec 2026',
      'url' => 'certificates.php',
    ],
  ];
}

$pageTitle = 'Notifications';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner notifications">
    <h1 class="display-5 mb-4">Notifications</h1>
    <nav class="nav nav-underline gap-4 mb-4" aria-label="Notification types">
      <a class="nav-link<?= !$showTransactions ? ' active' : '' ?>" href="notifications.php"<?= !$showTransactions ? ' aria-current="page"' : '' ?>>Announcement</a>
      <a class="nav-link<?= $showTransactions ? ' active' : '' ?>" href="notifications.php?type=transaction"<?= $showTransactions ? ' aria-current="page"' : '' ?>>Purchase</a>
    </nav>
    <ul class="my-courses-panel list-unstyled p-0 overflow-hidden">
      <?php foreach ($notifications as $notification): ?>
        <li>
          <a class="notification-item d-flex align-items-center gap-2 gap-sm-3 p-3 p-md-4 text-reset text-decoration-none" href="<?= accountEscape($notification['url']) ?>">
            <span class="notification-icon rounded-circle flex-shrink-0 align-self-start align-self-sm-center" aria-hidden="true">
              <i class="fa-solid <?= accountEscape($notification['icon']) ?>"></i>
            </span>
            <span class="flex-grow-1">
              <span class="d-block fw-semibold mb-1"><?= accountEscape($notification['title']) ?></span>
              <span class="d-block my-courses-secondary"><?= accountEscape($notification['message']) ?></span>
              <span class="d-block small mt-2 notification-date">
                <?= accountEscape($notification['date']) ?>
                <?php if ($showTransactions): ?>
                  <span class="text-yellow ms-2 text-nowrap">View receipt</span>
                <?php endif; ?>
              </span>
            </span>
            <i class="fa-solid fa-chevron-right small" aria-hidden="true"></i>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

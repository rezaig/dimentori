<?php
[$plans, $benefits] = require __DIR__ . '/data/subscriptions.php';
$duration = $_GET['duration'] ?? null;
if (!is_string($duration) || !isset($plans[$duration])) {
  header('Location: subscribe.php');
  exit;
}

$months = (int) $duration;
$durationLabel = $months . ' months';
$rate = $plans[$months];
$total = $rate * $months;
$savings = ($plans[6] - $rate) * $months;
$rupiah = static fn(int $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
$pageTitle = 'Subscription checkout';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <a class="learn-back" href="subscribe.php?duration=<?= $months ?>">← Change plan</a>
    <h1 class="display-5 mt-3 mb-4">Subscription checkout</h1>
    <div class="row g-4 justify-content-center">
      <section class="col-lg-7">
        <div class="my-courses-panel">
          <h2 class="h4">Dimentori · <?= $durationLabel ?></h2>
          <p class="my-courses-secondary">Full access for <?= $durationLabel ?> with a single payment.</p>
          <ul class="list-unstyled mb-0 d-grid gap-2">
            <?php foreach ($benefits as [$benefit]): ?>
              <li><span class="text-yellow me-2" aria-hidden="true">✓</span><?= accountEscape($benefit) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </section>
      <section class="col-lg-5">
        <div class="my-courses-panel">
          <h2 class="h4 mb-3">Order summary</h2>
          <dl>
            <div class="d-flex justify-content-between gap-2">
              <dt class="fw-normal"><?= $durationLabel ?> × <?= $rupiah($rate) ?></dt>
              <dd class="text-nowrap"><?= $rupiah($total) ?></dd>
            </div>
            <div class="d-flex justify-content-between border-top mt-2 pt-3">
              <dt>Total due today</dt>
              <dd class="fw-bold"><?= $rupiah($total) ?></dd>
            </div>
          </dl>
          <?php if ($savings > 0): ?>
            <p class="text-yellow small">You save <?= $rupiah($savings) ?> compared with the monthly rate of the 6-month plan.</p>
          <?php endif; ?>
          <button class="btn btn-brown btn-lg w-100" type="button" data-bs-toggle="collapse" data-bs-target="#payment-preview" aria-expanded="false" aria-controls="payment-preview">Proceed to payment</button>
          <div class="collapse" id="payment-preview">
            <p class="my-courses-secondary small mt-3 mb-0">This is a preview. No payment was taken and no subscription was activated.</p>
          </div>
        </div>
      </section>
    </div>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

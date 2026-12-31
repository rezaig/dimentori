<?php
$pageTitle = 'Subscribe';
[$plans, $benefits] = require __DIR__ . '/data/subscriptions.php';
$selectedDuration = $_GET['duration'] ?? '12';
if (!is_string($selectedDuration) || !isset($plans[$selectedDuration])) {
  $selectedDuration = '12';
}
include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/nav.php';
?>
<main class="container-fluid subscription">
  <div class="container-inner">
    <header class="text-center mb-5">
      <h1 class="display-5">Choose your subscription</h1>
      <p class="lead">Every plan includes all courses. Choose how long you want access.</p>
    </header>
    <form id="subscription-options" action="subscription_checkout.php" method="get">
      <h2 class="visually-hidden">Subscription duration</h2>
      <div class="row g-4 justify-content-center">
        <?php foreach ($plans as $months => $rate): ?>
          <?php $durationLabel = $months . ' months'; ?>
          <div class="col-md-6 col-lg-5">
            <label class="subscription-plan" data-summary="<?= $durationLabel ?> · Rp <?= number_format($rate * $months, 0, ',', '.') ?> total">
              <span class="d-flex align-items-center gap-2 fs-5">
                <input type="radio" name="duration" value="<?= $months ?>" <?= $months === (int) $selectedDuration ? 'checked' : '' ?>>
                <?= $durationLabel ?>
              </span>
              <?php if ($rate < $plans[6]): ?>
                <span class="badge rounded-pill position-absolute top-0 end-0 translate-middle-y me-3">Save <?= round(100 * (1 - $rate / $plans[6])) ?>%</span>
              <?php endif; ?>
              <strong class="fs-3 mt-3">Rp <?= number_format($rate, 0, ',', '.') ?></strong> per month
              <span class="text-white-50 mt-2">Rp <?= number_format($rate * $months, 0, ',', '.') ?> total</span>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
      <p class="text-center small mt-3">Savings are based on the monthly rate of the 6-month plan.</p>
    </form>
    <div class="text-center mb-5">
      <button class="btn btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#plan-summary">Review plan</button>
    </div>
    <section class="border-top border-secondary pt-4">
      <h2 class="mb-4">Included in every plan</h2>
      <div class="row g-4">
        <?php foreach ($benefits as [$title, $description]): ?>
          <div class="col-md-6 d-flex gap-3">
            <i class="fa-solid fa-check text-yellow fs-5" aria-hidden="true"></i>
            <div>
              <h3 class="h5"><?= $title ?></h3>
              <p class="mb-0 opacity-75"><?= $description ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <div class="modal fade" id="plan-summary" tabindex="-1" aria-labelledby="summary-heading">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark p-4">
          <h2 class="h4" id="summary-heading">Your subscription</h2>
          <p data-plan-details></p>
          <p>This is a preview. No payment will be taken.</p>
          <button class="btn rounded-pill" type="submit" form="subscription-options">Continue to checkout</button>
          <button class="btn-link bg-transparent border-0 text-white mt-3" type="button" data-bs-dismiss="modal">Back to plans</button>
        </div>
      </div>
    </div>
  </div>
</main>
<script src="assets/js/main.js"></script>
<?php include __DIR__ . '/partials/footer.php'; ?>

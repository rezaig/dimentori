<?php
$courses = require __DIR__ . '/data/courses.php';
$courseId = $_GET['course'] ?? null;
$course = is_string($courseId) ? ($courses[$courseId] ?? null) : null;
$canCheckout = isset($course['checkout_price']);
if (!$canCheckout) {
  http_response_code(404);
}

$pageTitle = 'Checkout';
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <?php if (!$canCheckout): ?>
      <a class="learn-back" href="courses.php">← Back to courses</a>
      <h1 class="display-5 mt-3">Checkout unavailable</h1>
    <?php else: ?>
      <?php [$title, $thumbnail, $lessonCount, $level] = $course; ?>
      <a class="learn-back" href="course_detail.php?course=<?= rawurlencode($courseId) ?>">← Back to course</a>
      <h1 class="display-5 mt-3 mb-4">Checkout</h1>

      <div class="row g-4">
        <section class="col-lg-7" aria-labelledby="checkout-course-heading">
          <div class="my-courses-panel">
            <h2 class="h4 mb-3" id="checkout-course-heading">Course details</h2>
            <div class="row g-3 align-items-center">
              <div class="col-sm-5">
                <div class="ratio ratio-16x9">
                  <img class="object-fit-cover rounded" src="assets/img/<?= accountEscape($thumbnail) ?>" alt="">
                </div>
              </div>
              <div class="col-sm">
                <h3 class="h5 mb-2"><?= accountEscape($title) ?></h3>
                <p class="mb-0"><?= $lessonCount ?> lessons · <?= accountEscape($level) ?></p>
              </div>
            </div>
          </div>
        </section>

        <section class="col-lg-5" aria-labelledby="checkout-summary-heading">
          <div class="my-courses-panel">
            <h2 class="h4 mb-3" id="checkout-summary-heading">Order summary</h2>
            <dl class="mb-3">
              <div class="d-flex justify-content-between gap-3">
                <dt class="fw-normal">Course price</dt>
                <dd class="mb-0 text-nowrap"><?= accountEscape($course['checkout_price']) ?></dd>
              </div>
              <div class="d-flex justify-content-between gap-3 border-top mt-3 pt-3">
                <dt>Total</dt>
                <dd class="fw-bold mb-0 text-nowrap"><?= accountEscape($course['checkout_price']) ?></dd>
              </div>
            </dl>
            <button class="btn btn-brown btn-lg w-100" type="button" data-bs-toggle="collapse" data-bs-target="#checkout-demo-message" aria-expanded="false" aria-controls="checkout-demo-message">Proceed</button>
            <div class="collapse" id="checkout-demo-message">
              <p class="my-courses-secondary small mt-3 mb-0">Payment is unavailable in this sample checkout.</p>
            </div>
          </div>
        </section>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

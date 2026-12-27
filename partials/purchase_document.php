<article class="my-courses-panel purchase-document mt-3" aria-labelledby="purchase-document-heading">
  <header class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
      <h1 class="display-5 mb-1" id="purchase-document-heading"><?= accountEscape($documentTitle) ?></h1>
      <p class="mb-0"><?= accountEscape($documentNumber) ?> · Sample <?= accountEscape(strtolower($documentTitle)) ?></p>
    </div>
    <p class="h5 mb-0">Dimentori</p>
  </header>

  <dl class="row gy-3 mb-4">
    <div class="col-sm-6">
      <dt>Purchase date</dt>
      <dd class="mb-0"><?= accountEscape($purchase['purchased_on']) ?></dd>
    </div>
    <div class="col-sm-6">
      <dt>Payment method</dt>
      <dd class="mb-0"><?= accountEscape($purchase['payment_method']) ?></dd>
    </div>
  </dl>

  <dl class="mb-4 border-top">
    <div class="d-flex justify-content-between gap-3 py-3">
      <dt>
        <span class="d-block small"><?= $purchase['type'] === 'Subscription' ? 'Plan' : 'Course' ?></span>
        <span class="fw-normal"><?= accountEscape($purchase['plan_title']) ?></span>
      </dt>
      <dd class="mb-0 text-nowrap align-self-end"><?= accountEscape($purchase['total_price']) ?></dd>
    </div>
    <div class="d-flex justify-content-between gap-3 border-top pt-3">
      <dt>Total paid</dt>
      <dd class="fw-bold mb-0 text-nowrap"><?= accountEscape($purchase['total_price']) ?></dd>
    </div>
  </dl>

  <button class="btn btn-brown d-print-none" type="button" onclick="window.print()">Print <?= accountEscape(strtolower($documentTitle)) ?></button>
</article>

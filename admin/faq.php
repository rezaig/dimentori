<?php
require __DIR__ . '/bootstrap.php';
requireAdmin();

$active = 'faq.php';
$title = 'FAQ';
$faqs = require __DIR__ . '/../data/faqs.php';
require __DIR__ . '/header.php';
?>
<div class="mb-4">
  <h1>FAQ</h1>
  <p class="mb-0">Manage the questions and answers shown on the homepage.</p>
</div>

<p class="visually-hidden" id="faq-status" role="status"></p>

<div class="row g-3">
  <div class="col-lg-5">
    <section class="admin-panel" aria-labelledby="faq-form-title">
      <h2 class="h5 mb-3" id="faq-form-title">Add FAQ</h2>
      <form id="faq-editor" method="post">
        <div class="mb-3">
          <label class="form-label" for="faq-question">Question</label>
          <input class="form-control" id="faq-question" name="question" maxlength="200" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="faq-answer">Answer</label>
          <textarea class="form-control" id="faq-answer" name="answer" rows="5" maxlength="2000" data-plain-text required></textarea>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <button type="submit" class="btn admin-primary" id="faq-save">Add FAQ</button>
          <button type="button" class="btn btn-outline-light" id="faq-cancel" hidden>Cancel</button>
        </div>
      </form>
    </section>
  </div>

  <div class="col-lg-7">
    <section class="admin-panel" aria-labelledby="faq-list-title">
      <h2 class="h5 mb-3" id="faq-list-title">FAQ list</h2>
      <p class="mb-0" id="faq-empty" hidden>No questions yet.</p>
      <div class="table-responsive" id="faq-table" hidden>
        <table class="table table-dark align-middle mb-0" aria-labelledby="faq-list-title">
          <tbody id="faq-list"></tbody>
        </table>
      </div>
    </section>
  </div>
</div>

<template id="faq-list-row">
  <tr>
    <th scope="row" class="w-100 fw-normal">
      <details>
        <summary class="fw-semibold text-break"></summary>
        <p class="faq-answer text-break mt-2 mb-0"></p>
      </details>
      <p class="small mt-1 mb-0" data-faq-visibility hidden>Hidden on homepage</p>
    </th>
    <td class="align-top text-nowrap">
      <form method="post" class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-outline-light">Edit</button>
        <button type="submit" class="btn btn-link btn-sm text-decoration-underline remove-faq" data-delete-confirm>Delete</button>
      </form>
    </td>
  </tr>
</template>
<script type="application/json" id="faq-data"><?= json_encode($faqs, JSON_HEX_TAG | JSON_THROW_ON_ERROR) ?></script>
<script src="faq.js?v=<?= filemtime(__DIR__ . '/faq.js') ?>" defer></script>
<?php require __DIR__ . '/footer.php'; ?>

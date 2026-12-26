<?php
$courseCategories = [
  'courses-heading' => ['Programming', 'fa-code'],
  'ai-agent-courses-heading' => ['AI Agent', 'fa-robot'],
  'google-ads-courses-heading' => ['Google Ads', 'fa-bullhorn'],
];
?>

<div class="row row-cols-1 row-cols-sm-3 g-3">
  <?php foreach ($categoryLinks as $headingId => $href): ?>
    <?php [$category, $icon] = $courseCategories[$headingId]; ?>
    <div class="col">
      <a class="btn btn-outline-brown course-category-card w-100 h-100 p-3 d-flex align-items-center justify-content-between gap-2 fw-semibold" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>">
        <span class="d-inline-flex align-items-center gap-2 fs-4 text-yellow">
          <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i>
          <?= $category ?>
        </span>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
      </a>
    </div>
  <?php endforeach; ?>
</div>

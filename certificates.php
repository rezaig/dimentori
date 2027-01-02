<?php
require __DIR__ . '/includes/learning.php';

$courseId = $_GET['course'] ?? null;
$certificate = is_string($courseId) ? ($certificates[$courseId] ?? null) : null;
if ($courseId !== null && $certificate === null) {
  http_response_code(404);
}

$pageTitle = 'Certificates';
$preloadCertificateTitleFont = $certificate !== null;
require __DIR__ . '/partials/header.php';
require __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <?php if ($courseId === null): ?>
      <h1 class="display-5 mb-4" id="certificates-heading">Certificates</h1>
      <div class="my-courses-panel table-responsive position-relative px-2 px-sm-4" role="region" aria-labelledby="certificates-heading" tabindex="0">
        <table class="table purchase-history-table certificates-table align-middle mb-0">
          <thead>
            <tr>
              <th scope="col">Certificate ID</th>
              <th scope="col">Issue date</th>
              <th scope="col">Course</th>
              <th scope="col"><span class="visually-hidden">View</span></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($certificates as $id => $item): ?>
              <?php $title = $courses[$id][0]; ?>
              <tr>
                <th scope="row"><?= accountEscape($item['id']) ?></th>
                <td><?= accountEscape($item['issued']) ?></td>
                <td class="text-break">
                  <a class="text-yellow" href="course_detail.php?course=<?= rawurlencode($id) ?>" target="_blank" rel="noopener"><?= accountEscape($title) ?></a>
                </td>
                <td class="text-end">
                  <a class="btn btn-sm purchase-history-action" href="certificates.php?course=<?= rawurlencode($id) ?>" aria-label="View certificate for <?= accountEscape($title) ?>">View</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="certificate-view mx-auto">
        <a class="learn-back" href="certificates.php">← Back to Certificates</a>
        <?php if ($certificate === null): ?>
          <h1 class="display-5 mt-3">Certificate not found</h1>
        <?php else: ?>
          <?php $statement = certificateStatement($certificate); ?>
          <article class="certificate-preview my-4" aria-labelledby="certificate-heading">
            <div class="certificate-brand d-flex align-items-center">
              <img src="assets/img/logo-cert.png" alt="">
              Dimentori
            </div>
            <h1 id="certificate-heading">Certificate of Completion</h1>
            <p class="mb-0">
              <?= accountEscape($statement['intro']) ?>
              <span class="certificate-name d-block"><?= accountEscape($learner['name']) ?></span>
              <?= accountEscape($statement['completion']) ?>
              <span class="certificate-course d-block"><?= accountEscape($courses[$courseId][0]) ?></span>
              <?= accountEscape($statement['date']) ?>
            </p>
            <div class="certificate-meta d-flex justify-content-between align-items-end">
              <div>Certificate ID: <?= accountEscape($certificate['id']) ?></div>
              <div class="certificate-signature text-center">
                <svg viewBox="0 0 180 60" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <?php foreach (require __DIR__ . '/data/certificate_signature.php' as $stroke): ?>
                    <path d="M <?= implode(' ', array_shift($stroke)) ?> C <?= implode(' ', array_merge(...$stroke)) ?>"/>
                  <?php endforeach; ?>
                </svg>
                CEO, Dimentori
              </div>
            </div>
          </article>
          <div class="text-center">
            <a class="btn btn-yellow btn-lg px-4" href="certificate.php?course=<?= rawurlencode($courseId) ?>&amp;download=1" download>Download</a>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>

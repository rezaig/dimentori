<?php
if (!isset($learner)) {
  http_response_code(404);
  return;
}
?>
<?php if ($learner['photo'] !== null): ?>
  <img class="learner-avatar" src="../assets/img/<?= e($learner['photo']) ?>" alt="">
<?php else: ?>
  <span class="learner-avatar" aria-hidden="true"><?= e(mb_substr($learner['full_name'], 0, 1)) ?></span>
<?php endif; ?>

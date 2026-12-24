<?php
require __DIR__ . '/includes/account.php';
$learningAccount = requireAccount();

$pageTitle = 'JavaScript Fundamentals';
require __DIR__ . '/data/javascript_fundamentals.php';

$lessonId = $_GET['lesson'] ?? null;
if (!is_string($lessonId) || !isset($lessons[$lessonId])) {
  $lessonId = array_key_first($lessons);
}
$lesson = $lessons[$lessonId];
$materialId = $_GET['material'] ?? null;
if (!is_string($materialId) || !isset($lesson['materials'][$materialId])) {
  $materialId = array_key_first($lesson['materials']);
}
$material = $lesson['materials'][$materialId];
$materialIcons = [
  'video' => 'fa-circle-play',
  'text' => 'fa-file-lines',
  'quiz' => 'fa-circle-question',
];
$materialType = $material['type'];
$usePlyr = $materialType === 'video';
$courseId = 'javascript-fundamentals';
$enrolled = isset($learningAccount['courses'][$courseId]);
$action = $_POST['action'] ?? null;
$quizSubmitted = $materialType === 'quiz' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
  && ($action === null || $action === 'check-answer');
$selectedAnswer = null;
if ($quizSubmitted) {
  $answer = $_POST['answer'] ?? null;
  if (is_string($answer) && array_key_exists($answer, $material['options'])) {
    $selectedAnswer = (int) $answer;
  }
}

function escapeLearn(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function learnMaterialUrl(string $lessonId, string $materialId): string
{
  return 'learn.php?' . http_build_query(['lesson' => $lessonId, 'material' => $materialId]) . '#course-material';
}

$currentUrl = learnMaterialUrl($lessonId, $materialId);
$markComplete = $enrolled && $materialType !== 'quiz' && $action === 'complete';
$markUncompleted = $enrolled && $action === 'uncomplete';
if ($enrolled && ($markComplete || $markUncompleted || $quizSubmitted)) {
  if (!validAccountPost()) {
    http_response_code(403);
    exit('This request has expired. Reload the lesson and try again.');
  }

  if ($markUncompleted) {
    unset($_SESSION['learner']['courses'][$courseId][$lessonId][$materialId]);
  } elseif ($markComplete || $selectedAnswer === $material['answer']) {
    $_SESSION['learner']['courses'][$courseId][$lessonId][$materialId] ??= date('Y-m-d');
  }

  if ($markComplete || $markUncompleted) {
    header('Location: ' . $currentUrl, true, 303);
    exit;
  }
}
$materialCompleted = isset($_SESSION['learner']['courses'][$courseId][$lessonId][$materialId]);

$materialTitles = [];
foreach ($lessons as $key => $courseLesson) {
  foreach ($courseLesson['materials'] as $itemKey => $item) {
    $materialTitles[learnMaterialUrl($key, $itemKey)] = $item['title'];
  }
}
$materialUrls = array_keys($materialTitles);
$currentIndex = array_search($currentUrl, $materialUrls, true);
$previousUrl = $materialUrls[$currentIndex - 1] ?? null;
$nextUrl = $materialUrls[$currentIndex + 1] ?? null;

include 'partials/header.php';
include 'partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <header class="mb-4">
      <a class="learn-back" href="course_detail.php?course=javascript-fundamentals">← Back to course details</a>
      <h1 class="display-5 mt-2 mb-0"><?= escapeLearn($pageTitle) ?></h1>
    </header>

    <div class="row g-4 align-items-start">
      <div class="col-12 col-lg-8">
        <article class="card learn-content" id="course-material" aria-labelledby="material-title" tabindex="-1">
          <header class="learn-content-body">
            <p class="learn-content-type mb-2"><?= escapeLearn($lesson['title']) ?></p>
            <h2 id="material-title" class="h3 mb-0"><?= escapeLearn($material['title']) ?></h2>
          </header>
          <?php if ($materialType === 'video'): ?>
            <div class="learn-video-frame bg-dark">
              <div id="learn-video" class="plyr__video-embed" data-start="<?= $material['start'] ?>" data-end="<?= $material['end'] ?>">
                <iframe src="https://www.youtube-nocookie.com/embed/<?= $videoId ?>?start=<?= $material['start'] ?>&amp;end=<?= $material['end'] ?>" title="<?= escapeLearn($material['title']) ?>" allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>
              </div>
            </div>
            <div class="learn-content-body">
              <p class="mb-0"><?= escapeLearn($material['description']) ?></p>
            </div>
          <?php elseif ($materialType === 'quiz'): ?>
            <form class="learn-content-body pt-0" method="post">
              <fieldset class="mb-3">
                <legend class="fs-5 mb-3"><?= escapeLearn($material['question']) ?></legend>
                <div class="quiz-options">
                  <?php foreach ($material['options'] as $index => $option): ?>
                    <div>
                      <input class="btn-check" type="radio" name="answer" id="quiz-option-<?= $index ?>" value="<?= $index ?>" required<?= $selectedAnswer === $index ? ' checked' : '' ?>>
                      <label class="quiz-option" for="quiz-option-<?= $index ?>">
                        <span><?= ['A.', 'B.', 'C.', 'D.'][$index] ?> <?= escapeLearn($option) ?></span>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </fieldset>
              <?php if ($enrolled): ?>
                <input type="hidden" name="token" value="<?= accountEscape(accountToken()) ?>">
              <?php endif; ?>
              <button class="btn btn-outline-brown" name="action" value="check-answer" type="submit">Check answer</button>
              <?php if ($quizSubmitted): ?>
                <p class="mt-3 mb-0" role="status">
                  <?php if ($selectedAnswer === null): ?>
                    Choose one of the four options.
                  <?php elseif ($selectedAnswer === $material['answer']): ?>
                    <strong>Correct.</strong> <?= escapeLearn($material['explanation']) ?>
                  <?php else: ?>
                    <strong>Incorrect.</strong> Try again.
                  <?php endif; ?>
                </p>
              <?php endif; ?>
            </form>
          <?php else: ?>
            <div class="learn-content-body pt-0">
              <?php foreach ($material['paragraphs'] as $paragraph): ?>
                <p><?= escapeLearn($paragraph) ?></p>
              <?php endforeach; ?>
              <pre class="mb-0"><code><?= escapeLearn($material['code']) ?></code></pre>
            </div>
          <?php endif; ?>
          <footer class="learn-content-body pt-0">
            <?php if ($enrolled && ($materialCompleted || $materialType !== 'quiz')): ?>
              <form class="mb-3" method="post" action="<?= escapeLearn($currentUrl) ?>">
                <input type="hidden" name="token" value="<?= accountEscape(accountToken()) ?>">
                <?php if ($materialCompleted): ?>
                  <button class="btn btn-outline-brown" name="action" value="uncomplete" type="submit">Mark as uncompleted</button>
                <?php else: ?>
                  <button class="btn btn-outline-brown" name="action" value="complete" type="submit">Mark as completed</button>
                <?php endif; ?>
              </form>
            <?php endif; ?>
            <nav class="learn-material-nav d-flex flex-wrap gap-2" aria-label="Material navigation">
              <?php if ($previousUrl !== null): ?>
                <a class="text-decoration-underline" href="<?= escapeLearn($previousUrl) ?>" rel="prev"><span aria-hidden="true">←</span> Previous: <?= escapeLearn($materialTitles[$previousUrl]) ?></a>
              <?php endif; ?>
              <?php if ($nextUrl !== null): ?>
                <a class="text-decoration-underline ms-auto text-end" href="<?= escapeLearn($nextUrl) ?>" rel="next">Next: <?= escapeLearn($materialTitles[$nextUrl]) ?> <span aria-hidden="true">→</span></a>
              <?php endif; ?>
            </nav>
          </footer>
        </article>
      </div>

      <aside class="col-12 col-lg-4">
        <nav class="learn-outline" aria-labelledby="course-outline-heading">
          <h2 id="course-outline-heading" class="h5 mb-3">Course content</h2>
          <?php foreach ($lessons as $key => $courseLesson): ?>
            <details class="learn-lesson"<?= $key === $lessonId ? ' open' : '' ?>>
              <summary><span><?= escapeLearn($courseLesson['title']) ?></span></summary>
              <ul class="list-unstyled m-0">
                <?php foreach ($courseLesson['materials'] as $itemKey => $item): ?>
                  <?php
                  $isCurrent = $key === $lessonId && $itemKey === $materialId;
                  $itemUrl = learnMaterialUrl($key, $itemKey);
                  ?>
                  <li>
                    <a href="<?= escapeLearn($itemUrl) ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?>>
                      <i class="fa-solid <?= $materialIcons[$item['type']] ?>" aria-hidden="true"></i>
                      <span><?= escapeLearn($item['title']) ?></span>
                      <?php if ($item['type'] === 'video'): ?>
                        <?php $duration = $item['end'] - $item['start']; ?>
                        <small><?= intdiv($duration, 60) ?>:<?= $duration % 60 ?></small>
                      <?php endif; ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </details>
          <?php endforeach; ?>
        </nav>
      </aside>
    </div>
  </div>
</main>

<?php if ($usePlyr): ?>
  <script src="https://cdn.jsdelivr.net/npm/plyr@3.8.5/dist/plyr.min.js"></script>
  <script>
    const learnVideo = document.getElementById('learn-video');
    if (typeof window.Plyr === 'function') {
      new window.Plyr(learnVideo, {
        ratio: '16:9',
        title: learnVideo.querySelector('iframe').title,
        youtube: {
          noCookie: true,
          start: Number(learnVideo.dataset.start),
          end: Number(learnVideo.dataset.end)
        }
      });
    }
  </script>
<?php endif; ?>
<?php include 'partials/footer.php'; ?>

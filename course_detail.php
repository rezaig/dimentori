<?php
$courses = require __DIR__ . '/data/courses.php';
$courseId = $_GET['course'] ?? 'javascript-fundamentals';
$course = is_string($courseId) ? ($courses[$courseId] ?? null) : null;

function escapeCourse(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($course === null) {
  http_response_code(404);
}
$pageTitle = $course[0] ?? 'Course not found';
$isGoCourse = $courseId === 'getting-started-with-go';
$lessons = [];
if ($courseId === 'javascript-fundamentals') {
  require __DIR__ . '/data/javascript_fundamentals.php';
} elseif ($isGoCourse) {
  require __DIR__ . '/data/getting_started_with_go.php';
}

$reviews = match ($courseId) {
  'javascript-fundamentals' => [
    ['Maya Putri', 'MP', 5, 'The examples made it easy to see when to use let and const. I liked trying each exercise in the browser console.'],
    ['Dimas Ardi', 'DA', 4, 'The quizzes helped me check my understanding. I would have liked another practice exercise on conditional logic.'],
  ],
  'getting-started-with-go' => [
    ['Nadia Putri', 'NP', 5, 'Running the first program from the terminal helped me understand how packages and imports fit together.'],
    ['Arif Wibowo', 'AW', 4, 'The slice and map exercises made the differences clear. I would have liked one more example using range.'],
  ],
  default => [],
};
$rating = $reviews ? array_sum(array_column($reviews, 2)) / count($reviews) : null;

['objectives' => $objectives, 'requirements' => $requirements] = require __DIR__ . '/data/course_details.php';
$materialIcons = [
  'video' => 'fa-circle-play',
  'text' => 'fa-file-lines',
  'quiz' => 'fa-circle-question',
];
$counts = ['video' => 0, 'text' => 0, 'quiz' => 0];
$included = $lessons
  ? ['video' => 12, 'exercise' => 8, 'quiz' => 5, 'text' => 4]
  : ['video' => 0, 'exercise' => 0, 'quiz' => 0, 'text' => 0];
$preview = null;
$videoSeconds = 0;
foreach ($lessons as $lesson) {
  foreach ($lesson['materials'] as $item) {
    $counts[$item['type']]++;
    if ($item['type'] === 'video') {
      $preview ??= $item;
      $videoSeconds += $item['end'] - $item['start'];
    }
  }
}
if ($isGoCourse) {
  $included = ['video' => $counts['video'], 'exercise' => $counts['text'], 'quiz' => $counts['quiz'], 'text' => 0];
}
$courseLength = $isGoCourse
  ? sprintf('%dh %02dm', intdiv($videoSeconds, 3600), intdiv($videoSeconds % 3600, 60))
  : '21h 45m';
$usePlyr = $preview !== null;

include 'partials/header.php';
include 'partials/nav.php';
?>

<main class="container-fluid overflow-visible">
  <div class="container-inner">
    <a class="learn-back" href="home.php#courses-heading">← Back to courses</a>
    <?php if ($course === null): ?>
      <h1 class="display-5 mt-3">Course not found</h1>
      <p>Choose a course from the catalog.</p>
    <?php else: ?>
      <?php [, $thumbnail, , $level, $description] = $course; ?>
      <div class="course-detail-grid mt-3">
        <header class="course-detail-heading">
          <h1 class="display-5 mb-3"><?= escapeCourse($pageTitle) ?></h1>
          <p class="lead mb-3"><?= escapeCourse($description) ?></p>
          <div class="d-flex flex-wrap align-items-center column-gap-3 row-gap-1">
            <a class="learn-back" href="#course-reviews">
              <span aria-hidden="true"><?= $rating === null ? '☆' : '★' ?></span>
              <?= $rating === null ? 'No ratings yet' : number_format($rating, 1) . ' / 5 (' . count($reviews) . ' reviews)' ?>
            </a>
            <span class="text-yellow"><i class="fa-solid fa-signal me-1" aria-hidden="true"></i> <?= escapeCourse($level) ?></span>
          </div>
        </header>

        <aside class="card course-preview-card" aria-label="Course preview">
          <div class="ratio ratio-16x9">
            <img class="object-fit-cover" src="assets/img/<?= escapeCourse($thumbnail) ?>" alt="">
            <?php if ($preview !== null): ?>
              <button class="course-preview-button" type="button" id="course-preview-open" aria-haspopup="dialog">
                <i class="fa-solid fa-circle-play" aria-hidden="true"></i>
                <span>Preview this course</span>
              </button>
            <?php endif; ?>
          </div>
          <div class="course-detail-panel">
            <?php if (isset($course['checkout_price'])): ?>
              <div class="text-center mb-4">
                <p class="mb-2">
                  <strong class="h3"><?= escapeCourse($course['checkout_price']) ?></strong>
                  <span class="small ms-1">One-time payment</span>
                </p>
                <a class="btn btn-brown btn-lg w-100" href="checkout.php?course=<?= rawurlencode($courseId) ?>">Buy this course</a>
                <div class="d-flex align-items-center gap-3 my-2 small" aria-hidden="true">
                  <hr class="flex-grow-1">or<hr class="flex-grow-1">
                </div>
                <p class="mb-2">Subscribe for access to all courses.</p>
                <a class="btn btn-yellow btn-lg w-100" href="subscribe.php">View subscription plans</a>
              </div>
            <?php elseif ($lessons): ?>
              <a class="btn btn-brown btn-lg w-100 mb-4" href="learn.php">Start learning</a>
            <?php else: ?>
              <p class="mb-4">Course preview and lessons are coming soon.</p>
            <?php endif; ?>
            <h2 class="h5">This course includes</h2>
            <ul class="course-icon-list mb-0">
              <li><i class="fa-solid fa-circle-play" aria-hidden="true"></i> <?= $included['video'] ?> videos</li>
              <li><i class="fa-solid fa-laptop-code" aria-hidden="true"></i> <?= $included['exercise'] ?> practice exercises</li>
              <li><i class="fa-solid fa-circle-question" aria-hidden="true"></i> <?= $included['quiz'] ?> quizzes</li>
              <?php if (!$isGoCourse): ?>
                <li><i class="fa-solid fa-file-lines" aria-hidden="true"></i> <?= $included['text'] ?> articles</li>
              <?php endif; ?>
              <li><i class="fa-solid fa-certificate" aria-hidden="true"></i> Certificate of completion<?= $lessons ? '' : ' · Coming soon' ?></li>
            </ul>
          </div>
        </aside>

        <div class="course-detail-content">
          <section class="course-detail-panel course-objectives">
            <h2 class="h4">What you'll learn</h2>
            <ul class="course-icon-list mb-0">
              <?php foreach ($objectives[$courseId] as $objective): ?>
                <li><i class="fa-solid fa-check" aria-hidden="true"></i> <?= escapeCourse($objective) ?></li>
              <?php endforeach; ?>
            </ul>
          </section>

          <section>
            <h2 class="h4">Course content</h2>
            <?php if ($lessons): ?>
              <p><?= count($lessons) ?> sections · <?= array_sum($counts) ?> lectures · <?= $courseLength ?> total length</p>
              <div class="course-curriculum">
                <?php foreach ($lessons as $lessonId => $lesson): ?>
                  <details<?= $lessonId === array_key_first($lessons) ? ' open' : '' ?>>
                    <summary>
                      <span><?= escapeCourse($lesson['title']) ?></span>
                    </summary>
                    <ul class="course-icon-list mb-0">
                      <?php foreach ($lesson['materials'] as $item): ?>
                        <li>
                          <i class="fa-solid <?= $materialIcons[$item['type']] ?>" aria-hidden="true"></i>
                          <span><?= escapeCourse($item['title']) ?></span>
                          <i class="fa-solid fa-lock ms-auto" aria-hidden="true"></i>
                          <span class="visually-hidden">Locked</span>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </details>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="mb-0">The curriculum is coming soon.</p>
            <?php endif; ?>
          </section>

          <section>
            <h2 class="h4">Requirements</h2>
            <ul class="mb-0"><li><?= escapeCourse($requirements[$courseId]) ?></li></ul>
          </section>

          <section>
            <h2 class="h4">Description</h2>
            <?php if ($courseId === 'javascript-fundamentals'): ?>
              <p>Start by choosing between let and const, then explore how JavaScript represents values. In the final section, use conditions to control which part of a program runs.</p>
              <p class="mb-0">Each section pairs a video with a short coding exercise and a quiz so you can apply what you learned.</p>
            <?php elseif ($isGoCourse): ?>
              <p>Run your first Go program from the terminal, then use variables, slices, and maps to store data. Practice controlling how your program runs with conditions and loops, and move repeated logic into functions.</p>
              <p class="mb-0">Each section pairs a video with a short coding exercise and a quiz.</p>
            <?php else: ?>
              <p class="mb-0"><?= escapeCourse($description) ?></p>
            <?php endif; ?>
          </section>

          <section aria-labelledby="course-instructor">
            <h2 class="h4" id="course-instructor">Instructor</h2>
            <div class="course-detail-panel">
              <div class="d-flex align-items-center gap-3 mb-3">
                <img class="course-instructor-avatar rounded-circle object-fit-cover" src="assets/img/user.jpg" width="64" height="64" alt="">
                <div>
                  <h3 class="h5 mb-1">Raka Pratama</h3>
                  <p class="mb-0">Software Engineer &amp; Programming Instructor</p>
                </div>
              </div>
              <p>Raka builds web applications with JavaScript and Go. In his courses, learners write small programs, debug common mistakes, and practice one concept at a time.</p>
              <ul class="list-unstyled d-flex flex-wrap mb-0" aria-label="Instructor social media">
                <li>
                  <a class="btn btn-link-brown fs-5 px-2" href="https://www.linkedin.com/" aria-label="LinkedIn">
                    <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                  </a>
                </li>
                <li>
                  <a class="btn btn-link-brown fs-5 px-2" href="https://github.com/" aria-label="GitHub">
                    <i class="fa-brands fa-github" aria-hidden="true"></i>
                  </a>
                </li>
                <li>
                  <a class="btn btn-link-brown fs-5 px-2" href="https://www.youtube.com/" aria-label="YouTube">
                    <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                  </a>
                </li>
              </ul>
            </div>
          </section>

          <section id="course-reviews" aria-labelledby="course-reviews-heading">
            <h2 class="h4" id="course-reviews-heading">Ratings &amp; reviews</h2>
            <?php if ($rating !== null): ?>
              <?php $ratingStars = (int) round($rating * 2); ?>
              <p class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <span class="course-stars" aria-hidden="true"><?= str_repeat('★', intdiv($ratingStars, 2)) ?><?php if ($ratingStars % 2): ?><i class="fa-solid fa-star-half-stroke"></i><?php endif; ?><?= str_repeat('☆', intdiv(10 - $ratingStars, 2)) ?></span>
                <strong><?= number_format($rating, 1) ?> / 5</strong>
                <span>· <?= count($reviews) ?> reviews</span>
              </p>
              <div class="row row-cols-1 row-cols-md-2 g-3">
                <?php foreach ($reviews as [$reviewer, $initials, $score, $comment]): ?>
                  <div class="col">
                    <article class="course-detail-panel h-100">
                      <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="course-review-avatar" aria-hidden="true"><?= escapeCourse($initials) ?></span>
                        <h3 class="h6 mb-0"><?= escapeCourse($reviewer) ?></h3>
                      </div>
                      <p class="mb-2">
                        <span class="course-stars" aria-hidden="true"><?= str_repeat('★', $score) . str_repeat('☆', 5 - $score) ?></span>
                        <span class="visually-hidden"><?= $score ?> out of 5 stars</span>
                      </p>
                      <p class="mb-0"><?= escapeCourse($comment) ?></p>
                    </article>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="course-detail-panel mb-0"><span class="course-stars" aria-hidden="true">☆☆☆☆☆</span> No reviews yet</p>
            <?php endif; ?>
          </section>
        </div>
      </div>

      <?php if ($preview !== null): ?>
        <?php $previewUrl = 'https://www.youtube-nocookie.com/embed/' . $videoId . '?' . http_build_query([
          'start' => $preview['start'],
          'end' => $preview['end'],
        ]); ?>
        <dialog class="course-preview-dialog" id="course-preview" aria-labelledby="course-preview-title">
          <div class="d-flex justify-content-between align-items-center gap-3 p-3">
            <h2 class="h5 mb-0" id="course-preview-title"><?= escapeCourse($preview['title']) ?></h2>
            <form method="dialog"><button type="submit" class="btn-close btn-close-white" aria-label="Close preview" autofocus></button></form>
          </div>
          <div class="course-preview-video bg-dark">
            <template>
              <div class="plyr__video-embed" data-start="<?= $preview['start'] ?>" data-end="<?= $preview['end'] ?>">
                <iframe src="<?= escapeCourse($previewUrl) ?>" title="<?= escapeCourse($preview['title']) ?>" allow="encrypted-media; picture-in-picture" allowfullscreen></iframe>
              </div>
            </template>
          </div>
        </dialog>
        <script src="https://cdn.jsdelivr.net/npm/plyr@3.8.5/dist/plyr.min.js"></script>
        <script>
          const coursePreview = document.getElementById('course-preview');
          const previewVideo = coursePreview.querySelector('.course-preview-video');
          const previewTemplate = previewVideo.querySelector('template');
          let previewPlayer;
          let previewMount;
          document.getElementById('course-preview-open').addEventListener('click', () => {
            coursePreview.showModal();
            previewMount = document.createElement('div');
            const embed = previewTemplate.content.firstElementChild.cloneNode(true);
            previewMount.append(embed);
            previewVideo.append(previewMount);
            if (typeof window.Plyr === 'function') {
              previewPlayer = new window.Plyr(embed, {
                ratio: '16:9',
                title: embed.querySelector('iframe').title,
                youtube: {
                  noCookie: true,
                  start: Number(embed.dataset.start),
                  end: Number(embed.dataset.end)
                }
              });
            }
          });
          coursePreview.addEventListener('close', () => {
            previewPlayer?.destroy();
            previewMount.remove();
            previewPlayer = undefined;
          });
        </script>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</main>

<?php include 'partials/footer.php'; ?>

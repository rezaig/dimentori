<?php
$pageTitle = 'All courses';
$courses = require __DIR__ . '/data/courses.php';
$programmingTopics = ['JavaScript', 'Go', 'HTML', 'CSS', 'PHP', 'Python', 'SQL'];
$topics = [...$programmingTopics, 'AI Agent', 'Google Ads'];
$topicsByCategory = [
  'courses-heading' => $programmingTopics,
  'ai-agent-courses-heading' => ['AI Agent'],
  'google-ads-courses-heading' => ['Google Ads'],
];
$requestedCategory = $_GET['category'] ?? '';
$selectedCategoryId = is_string($requestedCategory) && isset($topicsByCategory[$requestedCategory]) ? $requestedCategory : null;
$categoryTopics = $topicsByCategory[$selectedCategoryId] ?? [];
$categoryQuery = $selectedCategoryId === null ? [] : ['category' => $selectedCategoryId];
$fields = [
  'topic' => ['Topic', array_combine($topics, $topics)],
  'level' => ['Level', ['Beginner' => 'Beginner', 'Intermediate' => 'Intermediate', 'Advanced' => 'Advanced']],
  'price' => ['Price', ['Free' => 'Free', 'Paid' => 'Paid']],
];
$checkboxFields = ['topic' => 'topic', 'level' => 3, 'price' => 'price'];

$sortOptions = ['newest' => 'Newest', 'popular' => 'Most Popular'];
$requestedSort = $_GET['sort'] ?? '';
$sort = is_string($requestedSort) && isset($sortOptions[$requestedSort]) ? $requestedSort : 'newest';

$selection = [];
foreach ($fields as $name => [$label, $options]) {
  $values = array_filter((array) ($_GET[$name] ?? []), 'is_string');
  $selection[$name] = array_values(array_intersect(array_keys($options), $values));
}
$layout = ($_GET['layout'] ?? '') === 'list' ? 'list' : 'grid';
$matchingCourses = array_filter($courses, static function ($course) use ($categoryTopics, $selection, $checkboxFields) {
  if ($categoryTopics && !in_array($course['topic'], $categoryTopics, true)) {
    return false;
  }
  foreach ($checkboxFields as $filter => $key) {
    if ($selection[$filter] && !in_array($course[$key], $selection[$filter], true)) {
      return false;
    }
  }
  return true;
});
if ($sort === 'popular') {
  uasort($matchingCourses, static fn ($a, $b) => $b['popularity'] <=> $a['popularity']);
}

$total = count($matchingCourses);
$perPage = 4;
$pageCount = max(1, (int) ceil($total / $perPage));
$requestedPage = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
$page = min($pageCount, max(1, (int) $requestedPage));
$visibleCourses = array_slice($matchingCourses, ($page - 1) * $perPage, $perPage, true);

$escape = static fn ($value) => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
$url = static fn ($view, $number) => 'courses.php?' . $escape(http_build_query(
  $categoryQuery + $selection + ['sort' => $sort, 'layout' => $view, 'page' => $number]
));

include __DIR__ . '/partials/header.php';
include __DIR__ . '/partials/nav.php';
?>

<main class="container-fluid">
  <div class="container-inner">
    <h1 class="h3 mb-2">Choose category:</h1>
    <nav class="mb-5" aria-label="Course categories">
      <?php
      $categoryLinks = [];
      foreach (array_keys($topicsByCategory) as $headingId) {
        $categoryLinks[$headingId] = 'courses.php?' . http_build_query([
          'category' => $headingId,
          'sort' => $sort,
          'layout' => $layout,
        ]);
      }
      include __DIR__ . '/partials/course_categories.php';
      ?>
    </nav>
    <div class="d-flex flex-wrap justify-content-end align-items-center gap-3 mb-4">
      <h2 class="display-5 me-auto mb-0"><?= $selectedCategoryId === null ? 'All courses' : $escape($courseCategories[$selectedCategoryId][0]) . ' courses' ?></h2>
      <p class="mb-0"><?= $total ?> <?= $total === 1 ? 'course' : 'courses' ?></p>
      <div class="btn-group course-layout d-none d-xl-inline-flex" role="group" aria-label="Course layout">
        <?php foreach (['grid' => ['Grid', 'fa-table-cells-large'], 'list' => ['List', 'fa-list']] as $view => [$label, $icon]): ?>
          <a class="btn <?= $layout === $view ? 'btn-brown active' : 'btn-outline-brown' ?>" href="<?= $url($view, $page) ?>" aria-label="<?= $label ?>" title="<?= $label ?>"<?= $layout === $view ? ' aria-current="true"' : '' ?>>
            <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="row g-4">
      <aside class="col-md-4 col-lg-3">
        <form method="get" action="courses.php" class="course-sort mb-3">
          <?php if ($selectedCategoryId !== null): ?>
            <input type="hidden" name="category" value="<?= $escape($selectedCategoryId) ?>">
          <?php endif; ?>
          <input type="hidden" name="layout" value="<?= $layout ?>">
          <?php foreach ($selection as $name => $values): ?>
            <?php foreach ($values as $value): ?>
              <input type="hidden" name="<?= $name ?>[]" value="<?= $escape($value) ?>">
            <?php endforeach; ?>
          <?php endforeach; ?>
          <label class="form-label h5 d-flex align-items-center gap-2 text-yellow" for="course-sort">
            <i class="fa-solid fa-sort" aria-hidden="true"></i>
            Sort by
          </label>
          <select class="form-select bg-transparent text-reset" data-bs-theme="dark" name="sort" id="course-sort" onchange="this.form.requestSubmit()">
            <?php foreach ($sortOptions as $value => $label): ?>
              <option value="<?= $value ?>"<?= $sort === $value ? ' selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
          <noscript><button class="btn btn-brown mt-2" type="submit">Sort courses</button></noscript>
        </form>

        <details class="course-filter-panel" open>
          <summary id="course-filters" class="h5 mb-3 d-flex align-items-center gap-2 text-yellow">
            <i class="fa-solid fa-filter" aria-hidden="true"></i>
            Filters
            <i class="fa-solid fa-angle-down ms-auto" aria-hidden="true"></i>
          </summary>
          <form method="get" action="courses.php" class="course-filters" aria-labelledby="course-filters">
            <?php if ($selectedCategoryId !== null): ?>
              <input type="hidden" name="category" value="<?= $escape($selectedCategoryId) ?>">
            <?php endif; ?>
            <input type="hidden" name="layout" value="<?= $layout ?>">
            <input type="hidden" name="sort" value="<?= $sort ?>">
            <?php foreach ($fields as $name => [$label, $options]): ?>
              <details class="border-top border-light border-opacity-25 py-3" open>
                <summary class="fs-5 fw-normal"><span class="ms-1"><?= $label ?></span></summary>
                <fieldset class="mt-2">
                  <legend class="visually-hidden"><?= $label ?></legend>
                  <?php foreach ($options as $value => $option): ?>
                    <?php $optionId = 'filter-' . $name . '-' . strtolower($value); ?>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="<?= $escape($optionId) ?>" name="<?= $name ?>[]" value="<?= $escape($value) ?>"<?= in_array($value, $selection[$name], true) ? ' checked' : '' ?>>
                      <label class="form-check-label" for="<?= $escape($optionId) ?>"><?= $escape($option) ?></label>
                    </div>
                  <?php endforeach; ?>
                </fieldset>
              </details>
            <?php endforeach; ?>
            <div class="d-flex flex-wrap align-items-center gap-3">
              <button class="btn btn-brown" type="submit">Apply filters</button>
              <a class="btn btn-outline-light course-filter-reset" href="courses.php?<?= $escape(http_build_query($categoryQuery + ['layout' => $layout, 'sort' => $sort])) ?>">Reset</a>
            </div>
          </form>
        </details>
        <script>
          const filterPanel = document.querySelector(".course-filter-panel");
          const desktopLayout = window.matchMedia("(min-width: 1200px)");
          filterPanel.open = desktopLayout.matches;
          desktopLayout.addEventListener("change", ({ matches }) => {
            filterPanel.open = matches;
          });
        </script>
      </aside>

      <section class="col-md-8 col-lg-9" aria-label="Course results">
        <?php if ($total === 0): ?>
          <p class="border rounded-3 p-4">No courses match these filters.</p>
        <?php else: ?>
          <div class="row g-3 row-cols-1 row-cols-sm-2<?= $layout === 'list' ? ' row-cols-xl-1 course-list' : '' ?>">
            <?php foreach ($visibleCourses as $courseId => $course): ?>
              <div class="col">
                <?php include __DIR__ . '/partials/course_card.php'; ?>
              </div>
            <?php endforeach; ?>
          </div>

          <nav class="mt-4" aria-label="Course pages">
            <ul class="pagination course-pagination flex-wrap mb-0">
              <li class="page-item<?= $page === 1 ? ' disabled' : '' ?>">
                <?php if ($page === 1): ?>
                  <span class="page-link" aria-disabled="true">Prev</span>
                <?php else: ?>
                  <a class="page-link" href="<?= $url($layout, $page - 1) ?>" rel="prev">Prev</a>
                <?php endif; ?>
              </li>
              <?php for ($number = 1; $number <= $pageCount; $number++): ?>
                <li class="page-item<?= $number === $page ? ' active' : '' ?>">
                  <a class="page-link" href="<?= $url($layout, $number) ?>"<?= $number === $page ? ' aria-current="page"' : '' ?>><?= $number ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item<?= $page === $pageCount ? ' disabled' : '' ?>">
                <?php if ($page === $pageCount): ?>
                  <span class="page-link" aria-disabled="true">Next</span>
                <?php else: ?>
                  <a class="page-link" href="<?= $url($layout, $page + 1) ?>" rel="next">Next</a>
                <?php endif; ?>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      </section>
    </div>
  </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>

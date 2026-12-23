<?php
require_once __DIR__ . '/bootstrap.php';
requireAdmin();

if (!isset($_SESSION['catalog'])) {
  $catalog = [];
  foreach (require __DIR__ . '/../data/courses.php' as $id => $source) {
    $lessons = [];
    $videoId = '';
    if (in_array($id, ['javascript-fundamentals', 'getting-started-with-go'], true)) {
      require __DIR__ . '/../data/' . str_replace('-', '_', $id) . '.php';
    }
    $sections = [];
    foreach ($lessons as $section) {
      $lectures = [];
      foreach ($section['materials'] as $material) {
        $content = match ($material['type']) {
          'video' => "YouTube: $videoId\n" . ($material['start'] ?? 0) . '–' . ($material['end'] ?? 0) . " seconds\n" . ($material['description'] ?? ''),
          'text' => implode("\n\n", $material['paragraphs'] ?? []) . "\n\n" . ($material['code'] ?? ''),
          'quiz' => ($material['question'] ?? '') . "\n" . implode("\n", $material['options'] ?? []) . "\nAnswer: " . (($material['answer'] ?? 0) + 1) . "\n" . ($material['explanation'] ?? ''),
          default => '',
        };
        $lectures[] = ['title' => $material['title'], 'type' => $material['type'], 'content' => trim($content)];
      }
      $sections[] = ['title' => $section['title'], 'lectures' => $lectures];
    }
    $catalog[$id] = [
      'title' => $source[0], 'image' => $source[1], 'level' => $source[3], 'description' => $source[4],
      'topic' => $source['topic'], 'pricing' => $source['price'],
      'price' => preg_replace('/\D/', '', $source['checkout_price'] ?? ''),
      'sections' => $sections,
    ];
  }
  $_SESSION['catalog'] = $catalog;
  $_SESSION['topics'] = array_values(array_unique(array_column($catalog, 'topic')));
}
$catalog =& $_SESSION['catalog'];
$topics =& $_SESSION['topics'];
if (!isset($_SESSION['categories'])) {
  $_SESSION['categories'] = ['Programming'];
  foreach ($catalog as &$course) {
    $course['category'] = 'Programming';
    $course['topics'] = [$course['topic']];
    unset($course['topic']);
  }
  unset($course);
}
$categories =& $_SESSION['categories'];

function inputChoices(array $input, string $key): array
{
  $values = $input[$key] ?? [];
  return is_array($values) ? array_values(array_unique(array_filter($values, 'is_string'))) : [];
}

function thumbnailSource(array $course): string
{
  return $course['thumbnail'] ?? '../assets/img/' . $course['image'];
}

function notifyAdmin(string $message, string $page): void
{
  $_SESSION['notice'] = $message;
  go($page);
}

function adminNotice(): void
{
  if (isset($_SESSION['notice'])) {
    echo '<p class="alert alert-success" role="status">' . e($_SESSION['notice']) . '</p>';
    unset($_SESSION['notice']);
  }
}

function inputText(array $input, string $key): string
{
  return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
}

function lectureTypes(): array
{
  return ['video' => 'Video', 'text' => 'Text', 'quiz' => 'Quiz'];
}

function lectureEditorData(array $lecture): array
{
  $content = $lecture['content'] ?? '';
  if ($lecture['type'] === 'video' && !isset($lecture['youtube_id'])
    && preg_match('/\AYouTube: ([^\n]*)\n(\d+)–(\d+) seconds(?:\n|\z)(.*)\z/s', $content, $parts)) {
    $lecture['youtube_id'] = $parts[1];
    $lecture['duration'] = max(0, (int) $parts[3] - (int) $parts[2]);
    $lecture['content'] = $parts[4];
  }
  if ($lecture['type'] === 'quiz' && !isset($lecture['question'])) {
    $parts = explode("\n", $content, 7);
    if (count($parts) >= 6 && preg_match('/\AAnswer: ([1-4])\z/', $parts[5], $answer)) {
      [$lecture['question'], $lecture['option_a'], $lecture['option_b'], $lecture['option_c'], $lecture['option_d']] = $parts;
      $lecture['answer'] = 'ABCD'[(int) $answer[1] - 1];
      $lecture['explanation'] = $parts[6] ?? '';
    } else {
      $lecture['question'] = $content;
    }
  }
  return $lecture;
}

function normalizeLectures($items): ?array
{
  if (!is_array($items) || !array_is_list($items)) {
    return null;
  }
  $types = lectureTypes();
  $lectures = [];
  foreach ($items as $item) {
    if (!is_array($item)) {
      return null;
    }
    $title = inputText($item, 'title');
    $type = inputText($item, 'type');
    if ($title === '' || !isset($types[$type])) {
      return null;
    }
    $lecture = ['title' => $title, 'type' => $type];
    $fields = match ($type) {
      'video' => ['youtube_id', 'duration', 'content'],
      'text' => ['content'],
      'quiz' => ['question', 'option_a', 'option_b', 'option_c', 'option_d', 'answer', 'explanation'],
    };
    foreach ($fields as $field) {
      $lecture[$field] = inputText($item, $field);
    }
    if (($type === 'video' && $lecture['duration'] !== '' && !ctype_digit($lecture['duration']))
      || ($type === 'quiz' && !in_array($lecture['answer'], ['', 'A', 'B', 'C', 'D'], true))) {
      return null;
    }
    $lectures[] = $lecture;
  }
  return $lectures;
}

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
  return ['video' => 'Video', 'text' => 'Text or exercise', 'quiz' => 'Quiz'];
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
    $lectures[] = ['title' => $title, 'type' => $type, 'content' => inputText($item, 'content')];
  }
  return $lectures;
}

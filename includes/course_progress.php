<?php
// The catalog currently has learning materials for JavaScript Fundamentals.
function courseProgress(array $enrollment, array $lessons): array
{
  $total = 0;
  $completed = 0;
  $next = null;
  $completedOn = null;

  foreach ($lessons as $lessonId => $lesson) {
    foreach ($lesson['materials'] as $materialId => $material) {
      $total++;
      $finishedOn = $enrollment[$lessonId][$materialId] ?? null;
      if ($finishedOn !== null) {
        $completed++;
        if ($completedOn === null || $finishedOn > $completedOn) {
          $completedOn = $finishedOn;
        }
      } else {
        $next ??= 'learn.php?' . http_build_query([
          'lesson' => $lessonId,
          'material' => $materialId,
        ]) . '#course-material';
      }
    }
  }

  return [
    'total' => $total,
    'completed' => $completed,
    'percent' => $total > 0 ? intdiv($completed * 100, $total) : 0,
    'next' => $next,
    'certificateDate' => $total > 0 && $completed === $total ? $completedOn : null,
  ];
}

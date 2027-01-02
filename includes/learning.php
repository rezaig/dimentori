<?php
require_once __DIR__ . '/account.php';
require_once __DIR__ . '/course_progress.php';

$learner = requireAccount();
$courses = require __DIR__ . '/../data/courses.php';
require __DIR__ . '/../data/javascript_fundamentals.php';
$javascript = courseProgress($learner['courses']['javascript-fundamentals'] ?? [], $lessons);

// Sample certificates for completed courses without interactive lessons.
$certificates = [
  'functions-in-go' => ['id' => 'CERT-0002', 'issued' => '12 Dec 2026', 'hours' => 2.5],
  'javascript-and-the-dom' => ['id' => 'CERT-0001', 'issued' => '24 Nov 2026', 'hours' => 3],
];
if ($javascript['certificateDate'] !== null) {
  $certificates = [
    'javascript-fundamentals' => [
      'id' => 'CERT-0003',
      'issued' => date('j M Y', strtotime($javascript['certificateDate'])),
      'hours' => 21.75,
    ],
  ] + $certificates;
}

function certificateStatement(array $certificate): array
{
  return [
    'intro' => 'This is to certify that',
    'completion' => "successfully completed the {$certificate['hours']}-hour online course",
    'date' => 'on ' . date('F j, Y', strtotime($certificate['issued'])) . '.',
  ];
}

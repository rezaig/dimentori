<?php
require __DIR__ . '/includes/account.php';
require __DIR__ . '/includes/course_progress.php';

$learner = requireAccount();
$courseId = $_GET['course'] ?? null;
if ($courseId !== 'javascript-fundamentals' || !isset($learner['courses'][$courseId])) {
  http_response_code(404);
  exit('Certificate not found.');
}

require __DIR__ . '/data/javascript_fundamentals.php';
$progress = courseProgress($learner['courses'][$courseId], $lessons);
if ($progress['certificateDate'] === null) {
  http_response_code(404);
  exit('Certificate not found.');
}

$courses = require __DIR__ . '/data/courses.php';

// Use PDF literal strings with the standard Helvetica font's WinAnsi encoding.
function certificateText(string $value): string
{
  $encoded = iconv('UTF-8', 'Windows-1252//TRANSLIT', $value);
  return '(' . strtr($encoded === false ? $value : $encoded, [
    '\\' => '\\\\',
    '(' => '\\(',
    ')' => '\\)',
    "\r" => ' ',
    "\n" => ' ',
  ]) . ')';
}

$name = certificateText($learner['name']);
$title = certificateText($courses[$courseId][0]);
$date = certificateText(date('j M Y', strtotime($progress['certificateDate'])));
$content = <<<PDF
0.99 0.97 0.93 rg 0 0 842 595 re f
0.52 0.16 0.37 RG 2 w 30 30 782 535 re S
0.78 0.57 0.23 RG 1 w 39 39 764 517 re S
0.52 0.16 0.37 rg 70 490 50 4 re f
BT /F1 20 Tf 70 455 Td (Dimentori) Tj ET
0.18 0.10 0.19 rg
BT /F1 36 Tf 70 383 Td (Certificate of Completion) Tj ET
BT /F1 16 Tf 70 330 Td (Awarded to) Tj ET
BT /F1 42 Tf 70 270 Td $name Tj ET
BT /F1 16 Tf 70 223 Td (For completing) Tj ET
BT /F1 26 Tf 70 180 Td $title Tj ET
BT /F1 14 Tf 70 87 Td $date Tj ET

PDF;

$objects = [
  '<< /Type /Catalog /Pages 2 0 R >>',
  '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
  '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
  '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
  '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . 'endstream',
];
$pdf = "%PDF-1.4\n";
$xref = "0000000000 65535 f \n";
foreach ($objects as $index => $object) {
  $xref .= sprintf("%010d 00000 n \n", strlen($pdf));
  $number = $index + 1;
  $pdf .= "$number 0 obj\n$object\nendobj\n";
}
$xrefOffset = strlen($pdf);
$size = count($objects) + 1;
$pdf .= "xref\n0 $size\n$xref" . "trailer\n<< /Size $size /Root 1 0 R >>\nstartxref\n$xrefOffset\n%%EOF\n";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="javascript-fundamentals-certificate.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;

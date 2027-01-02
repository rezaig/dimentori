<?php
require __DIR__ . '/includes/learning.php';

$courseId = $_GET['course'] ?? null;
if (!is_string($courseId) || !isset($certificates[$courseId])) {
  http_response_code(404);
  exit('Certificate not found.');
}
$certificate = $certificates[$courseId];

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

$statement = certificateStatement($certificate);
$intro = certificateText($statement['intro']);
$name = certificateText($learner['name']);
// Reserve up to one em per character within the PDF's 702-point text area.
$nameSize = min(42, intdiv(702, max(1, strlen($name) - 2)));
$completion = certificateText($statement['completion']);
$title = certificateText($courses[$courseId][0]);
$date = certificateText($statement['date']);
$number = certificateText('Certificate ID: ' . $certificate['id']);
$signature = '';
foreach (require __DIR__ . '/data/certificate_signature.php' as $stroke) {
  $signature .= implode(' ', array_shift($stroke)) . " m\n";
  foreach ($stroke as $curve) {
    $signature .= implode(' ', $curve) . " c\n";
  }
}

// Composite the transparent logo on the same cream background as the PDF.
$logo = imagecreatefrompng(__DIR__ . '/assets/img/logo-cert.png');
$width = imagesx($logo);
$height = imagesy($logo);
$canvas = imagecreatetruecolor($width, $height);
imagefill($canvas, 0, 0, 0xfcf7ed);
imagecopy($canvas, $logo, 0, 0, 0, 0, $width, $height);
$pixels = '';
for ($y = 0; $y < $height; $y++) {
  for ($x = 0; $x < $width; $x++) {
    $pixels .= substr(pack('N', imagecolorat($canvas, $x, $y)), 1);
  }
}
$logoData = gzcompress($pixels);
$logoHeight = 44 * $height / $width;

$content = <<<PDF
0.988 0.969 0.929 rg 0 0 842 595 re f
0.52 0.16 0.37 RG 2 w 30 30 782 535 re S
0.78 0.57 0.23 RG 1 w 39 39 764 517 re S
q 44 0 0 $logoHeight 70 462 cm /Logo Do Q
0.52 0.16 0.37 rg
BT /F1 20 Tf 122 470 Td (Dimentori) Tj ET
0.18 0.10 0.19 rg
BT /F2 48 Tf 70 383 Td (Certificate of Completion) Tj ET
BT /F1 16 Tf 70 330 Td $intro Tj ET
BT /F1 $nameSize Tf 70 278 Td $name Tj ET
BT /F1 16 Tf 70 235 Td $completion Tj ET
BT /F1 26 Tf 70 198 Td $title Tj ET
BT /F1 16 Tf 70 166 Td $date Tj ET
BT /F1 14 Tf 70 87 Td $number Tj ET
BT /F1 14 Tf 634 87 Td (CEO, Dimentori) Tj ET
592 105 m 772 105 l S
q 1 0 0 -1 592 166 cm
0.125 0.22 0.385 RG 2 w 1 J 1 j
$signature
S Q

PDF;

// Google Fonts subset for "Certificate of Completion". PDF widths use 1/1000 em.
$titleFont = file_get_contents(__DIR__ . '/assets/fonts/cormorant-garamond/certificate-title-semibold.ttf');
$titleWidths = array_fill(32, 116 - 32 + 1, 0);
foreach ([
  ' ' => 234, 'C' => 683, 'a' => 420, 'c' => 420, 'e' => 414, 'f' => 305, 'i' => 266,
  'l' => 265, 'm' => 772, 'n' => 523, 'o' => 486, 'p' => 512, 'r' => 374, 't' => 337,
] as $letter => $advance) {
  $titleWidths[ord($letter)] = $advance;
}

$objects = [
  '<< /Type /Catalog /Pages 2 0 R >>',
  '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
  '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 595] /Resources << /Font << /F1 4 0 R /F2 7 0 R >> /XObject << /Logo 6 0 R >> >> /Contents 5 0 R >>',
  '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
  '<< /Length ' . strlen($content) . " >>\nstream\n" . $content . 'endstream',
  "<< /Type /XObject /Subtype /Image /Width $width /Height $height /ColorSpace /DeviceRGB "
    . '/BitsPerComponent 8 /Filter /FlateDecode /Length ' . strlen($logoData) . " >>\nstream\n" . $logoData . "\nendstream",
  '<< /Type /Font /Subtype /TrueType /BaseFont /CormorantGaramond-SemiBold /Encoding /WinAnsiEncoding '
    . '/FirstChar 32 /LastChar 116 /Widths [' . implode(' ', $titleWidths) . '] /FontDescriptor 8 0 R >>',
  '<< /Type /FontDescriptor /FontName /CormorantGaramond-SemiBold /Flags 34 /FontBBox [-104 -283 1453 933] '
    . '/ItalicAngle 0 /Ascent 924 /Descent -287 /CapHeight 625 /StemV 100 /FontFile2 9 0 R >>',
  '<< /Length ' . strlen($titleFont) . ' /Length1 ' . strlen($titleFont) . " >>\nstream\n" . $titleFont . "\nendstream",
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
$disposition = isset($_GET['download']) ? 'attachment' : 'inline';
header('Content-Disposition: ' . $disposition . '; filename="' . $courseId . '-certificate.pdf"');
header('Content-Length: ' . strlen($pdf));
echo $pdf;

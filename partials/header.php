<?php require_once __DIR__ . '/../includes/account.php'; ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(isset($pageTitle) ? "$pageTitle | Dimentori" : "Dimentori", ENT_QUOTES, "UTF-8") ?></title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <?php if (!empty($preloadCertificateTitleFont)): ?>
      <link rel="preload" href="assets/fonts/cormorant-garamond/certificate-title-semibold.ttf" as="font" type="font/ttf" crossorigin>
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="assets/css/main.css" rel="stylesheet">
    <?php if (!empty($usePlyr)): ?>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/plyr@3.8.5/dist/plyr.css">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://kit.fontawesome.com/48869cea93.js" crossorigin="anonymous"></script>
    <script src="assets/js/main.js" defer></script>
  </head>
  <body>

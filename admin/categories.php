<?php
require __DIR__ . '/catalog.php';
$active = 'categories.php';
$title = 'Categories';
$items = &$catalog;
$itemLabel = 'course';
require __DIR__ . '/category_manager.php';

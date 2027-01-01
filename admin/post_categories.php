<?php
require __DIR__ . '/blog_data.php';
$active = 'post_categories.php';
$title = 'Post categories';
$items = &$posts;
$itemLabel = 'post';
$mockCategories = true;
require __DIR__ . '/category_manager.php';

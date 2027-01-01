<?php
require_once __DIR__ . '/bootstrap.php';
requireAdmin();

$posts = [];
foreach (require __DIR__ . '/../data/blog_posts.php' as $slug => $source) {
  $paragraphs = [];
  foreach ($source['sections'] as $heading => $paragraph) {
    $paragraphs[] = '<p><strong>' . e($heading) . '</strong></p><p>' . e($paragraph) . '</p>';
  }
  $posts[$slug] = [
    'title' => $source['title'],
    'date' => $source['date'],
    'author' => $source['author'],
    'category' => $source['topic'],
    'summary' => $source['summary'],
    'image' => $source['image'],
    'content' => '<!--admin-rich-text-->' . implode('', $paragraphs),
    'status' => 'Published',
  ];
}
$categories = array_values(array_unique(array_column($posts, 'category')));

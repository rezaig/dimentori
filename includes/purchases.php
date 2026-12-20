<?php
function coursePurchases(): array
{
  $database = accountDatabase();
  // The current account store supports a single learner account.
  $database->exec('CREATE TABLE IF NOT EXISTS course_purchases (
    id INTEGER PRIMARY KEY,
    course_slug TEXT,
    course_title TEXT NOT NULL,
    purchased_on TEXT NOT NULL,
    total_price TEXT NOT NULL,
    payment_method TEXT NOT NULL
  )');

  return $database->query('SELECT id, course_slug, course_title, purchased_on, total_price, payment_method
    FROM course_purchases ORDER BY purchased_on DESC, id DESC')->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
}

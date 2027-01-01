<?php
// Sample front-page accounts with their purchases, newest first.
return [
  'demo-learner' => [
    'full_name' => 'Demo Learner',
    'email' => 'demo@dimentori.com',
    'biography' => 'I’m learning Go to build web services and command-line tools.',
    'photo' => 'user.jpg',
    'purchases' => require __DIR__ . '/purchases.php',
  ],
  'nadia-putri' => [
    'full_name' => 'Nadia Putri',
    'email' => 'nadia@example.com',
    'biography' => 'Frontend developer exploring JavaScript and accessibility.',
    'photo' => null,
    'purchases' => [
      'DEMO-005' => [
        'type' => 'Individual purchase',
        'plan_title' => 'Working with JavaScript Arrays',
        'purchased_on' => '18 Dec 2026',
        'total_price' => 'Rp 149.000',
        'payment_method' => 'Bank transfer',
      ],
    ],
  ],
  'bima-wijaya' => [
    'full_name' => 'Bima Wijaya',
    'email' => 'bima@example.com',
    'biography' => 'Learning to build my first web app.',
    'photo' => null,
    'purchases' => [
      'DEMO-006' => [
        'type' => 'Subscription',
        'plan_title' => '12 months',
        'purchased_on' => '21 Dec 2026',
        'total_price' => 'Rp 840.000',
        'payment_method' => 'Credit card',
      ],
    ],
  ],
  'ayu-lestari' => [
    'full_name' => 'Ayu Lestari',
    'email' => 'ayu@example.com',
    'biography' => '',
    'photo' => null,
    'purchases' => [],
  ],
];

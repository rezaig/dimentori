<?php
$videoId = 'BI1o2H9z9fo';
$lessons = [
  'variables' => [
    'title' => 'Variables and values',
    'materials' => [
      'video' => [
        'title' => 'Variables and constants',
        'type' => 'video',
        'description' => 'Learn how to declare variables with let and const, and choose which keyword to use based on whether the value needs to be reassigned.',
        'start' => 2486,
        'end' => 2980,
      ],
      'practice' => [
        'title' => 'Practice declaring variables',
        'type' => 'text',
        'paragraphs' => [
          'Use const for a variable you will keep pointing at the same value. Use let when you need to assign a new value later.',
          'Run the example in your browser console. Change the starting score and predict what the console will show before you run it again.',
        ],
        'code' => "const player = 'Sam';\nlet score = 0;\nscore += 5;\nconsole.log(player, score);",
      ],
      'quiz' => [
        'title' => 'Quiz: Variables and constants',
        'type' => 'quiz',
        'question' => 'Which keyword declares a variable that can be reassigned and is scoped to its block?',
        'options' => ['const', 'let', 'var', 'function'],
        'answer' => 1,
        'explanation' => 'A variable declared with let can be reassigned and is scoped to its enclosing block.',
      ],
    ],
  ],
  'data-types' => [
    'title' => 'Data types',
    'materials' => [
      'video' => [
        'title' => 'Primitive and reference types',
        'type' => 'video',
        'description' => 'Explore primitive values such as numbers, strings, and booleans, and see how they differ from reference values such as objects and arrays.',
        'start' => 2980,
        'end' => 3364,
      ],
      'practice' => [
        'title' => 'Inspect values with typeof',
        'type' => 'text',
        'paragraphs' => [
          'A value’s type determines what operations you can perform on it. The typeof operator reports the type of a value as a string.',
          'Predict what the console will print for each value. Then replace the string with the number 42 and compare the results.',
        ],
        'code' => "console.log(typeof '42');\nconsole.log(typeof 42);\nconsole.log(typeof true);",
      ],
      'quiz' => [
        'title' => 'Quiz: Data types',
        'type' => 'quiz',
        'question' => 'What does typeof "42" return?',
        'options' => ['number', 'boolean', 'undefined', 'string'],
        'answer' => 3,
        'explanation' => 'The quotes make "42" a string, so typeof returns "string".',
      ],
    ],
  ],
  'conditionals' => [
    'title' => 'Conditional logic',
    'materials' => [
      'video' => [
        'title' => 'If and else statements',
        'type' => 'video',
        'description' => 'Use if and else to run different blocks of code depending on whether a condition is true.',
        'start' => 18155,
        'end' => 18511,
      ],
      'practice' => [
        'title' => 'Choose a branch with if',
        'type' => 'text',
        'paragraphs' => [
          'An if statement runs its block when the condition is true. An else block runs when the condition is false.',
          'Try scores of 69, 70, and 71. Extend the program so a score of 90 or above prints Excellent instead.',
        ],
        'code' => "const score = 70;\n\nif (score >= 70) {\n  console.log('Pass');\n} else {\n  console.log('Try again');\n}",
      ],
      'quiz' => [
        'title' => 'Quiz: Conditional logic',
        'type' => 'quiz',
        'question' => 'If score is 70, which branch runs when the if condition is score >= 70?',
        'options' => ['Only the if branch', 'Only the else branch', 'Both branches', 'Neither branch'],
        'answer' => 0,
        'explanation' => 'The >= operator includes equality, so the if condition is true.',
      ],
    ],
  ],
];

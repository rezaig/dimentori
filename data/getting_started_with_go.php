<?php
// Video chapters from freeCodeCamp's Learn Go Programming tutorial.
$videoId = 'YS4e4q9oBaU';
$lessons = [
  'first-program' => [
    'title' => 'Set up Go and write your first program',
    'materials' => [
      'video' => [
        'title' => 'Set up a Go development environment',
        'type' => 'video',
        'description' => 'Install the Go tools and prepare an editor to write and run Go programs.',
        'start' => 1017,
        'end' => 2148,
      ],
      'practice' => [
        'title' => 'Run Hello, Go!',
        'type' => 'text',
        'paragraphs' => ['Check your installation with go version. Save the example as main.go and run it with go run main.go. Change the greeting and run it again.'],
        'code' => "package main\n\nimport \"fmt\"\n\nfunc main() {\n\tfmt.Println(\"Hello, Go!\")\n}",
      ],
      'quiz' => [
        'title' => 'Quiz: Your first Go program',
        'type' => 'quiz',
        'question' => 'Which function runs when you start an executable Go program?',
        'options' => ['fmt.Println', 'main', 'start', 'go'],
        'answer' => 1,
        'explanation' => 'An executable Go program starts with the main function in package main.',
      ],
    ],
  ],
  'variables' => [
    'title' => 'Variables and type inference',
    'materials' => [
      'video' => [
        'title' => 'Declare and update variables',
        'type' => 'video',
        'description' => 'Compare explicit variable declarations with short declarations that infer the type.',
        'start' => 2148,
        'end' => 3425,
      ],
      'practice' => [
        'title' => 'Track a score',
        'type' => 'text',
        'paragraphs' => ['Place the snippet inside main with fmt imported. Change the starting score and predict what it prints before you run it.'],
        'code' => "score := 10\nscore += 5\nfmt.Println(score)",
      ],
      'quiz' => [
        'title' => 'Quiz: Variable declarations',
        'type' => 'quiz',
        'question' => 'Which statement declares a local variable and infers its type?',
        'options' => ['score = 10', 'score := 10', 'int score = 10', 'let score = 10'],
        'answer' => 1,
        'explanation' => 'Inside a function, := declares a variable and infers its type from the value.',
      ],
    ],
  ],
  'basic-types' => [
    'title' => 'Basic types',
    'materials' => [
      'video' => [
        'title' => 'Numbers, strings, and booleans',
        'type' => 'video',
        'description' => 'Explore Go’s basic types and the values you can store in each one.',
        'start' => 3425,
        'end' => 5189,
      ],
      'practice' => [
        'title' => 'Inspect types with fmt.Printf',
        'type' => 'text',
        'paragraphs' => ['Try %T with an integer, a string, and a boolean. Compare the type of 42 with the type of "42".'],
        'code' => 'fmt.Printf("%T %T %T\n", 42, "42", true)',
      ],
      'quiz' => [
        'title' => 'Quiz: Basic types',
        'type' => 'quiz',
        'question' => 'What type does Go infer for active := true?',
        'options' => ['int', 'string', 'float64', 'bool'],
        'answer' => 3,
        'explanation' => 'The literals true and false have the default type bool.',
      ],
    ],
  ],
  'slices' => [
    'title' => 'Arrays and slices',
    'materials' => [
      'video' => [
        'title' => 'Work with arrays and slices',
        'type' => 'video',
        'description' => 'Compare fixed-length arrays with slices that can grow using append.',
        'start' => 6473,
        'end' => 8240,
      ],
      'practice' => [
        'title' => 'Add an item to a slice',
        'type' => 'text',
        'paragraphs' => ['Append a second name and print the slice and its length. Save the slice returned by append so you can use the updated length.'],
        'code' => "names := []string{\"Rani\"}\nnames = append(names, \"Dimas\")\nfmt.Println(names, len(names))",
      ],
      'quiz' => [
        'title' => 'Quiz: Slices',
        'type' => 'quiz',
        'question' => 'Which built-in function adds elements to a slice and returns the resulting slice?',
        'options' => ['len', 'make', 'append', 'copy'],
        'answer' => 2,
        'explanation' => 'append returns a slice that includes the added elements.',
      ],
    ],
  ],
  'maps' => [
    'title' => 'Maps and structs',
    'materials' => [
      'video' => [
        'title' => 'Store related data with maps and structs',
        'type' => 'video',
        'description' => 'Look up values by key in a map and group named fields in a struct.',
        'start' => 8240,
        'end' => 10080,
      ],
      'practice' => [
        'title' => 'Look up a score in a map',
        'type' => 'text',
        'paragraphs' => ['Run the lookup, then replace "Rani" with a name missing from the map. Compare the value of found in both cases.'],
        'code' => "scores := map[string]int{\"Rani\": 10}\nscore, found := scores[\"Rani\"]\nfmt.Println(score, found)",
      ],
      'quiz' => [
        'title' => 'Quiz: Maps',
        'type' => 'quiz',
        'question' => 'What is the second value from score, found := scores["Rani"]?',
        'options' => ['The number of keys', 'The key as a string', 'An error', 'Whether the key exists'],
        'answer' => 3,
        'explanation' => 'The second value is a boolean that reports whether the key exists in the map.',
      ],
    ],
  ],
  'conditions' => [
    'title' => 'Conditional logic',
    'materials' => [
      'video' => [
        'title' => 'Choose a branch with if and switch',
        'type' => 'video',
        'description' => 'Use conditions to decide which part of a program runs.',
        'start' => 10080,
        'end' => 12077,
      ],
      'practice' => [
        'title' => 'Check whether a score passes',
        'type' => 'text',
        'paragraphs' => ['Run the snippet with scores of 69, 70, and 71. Predict the message for each score first.'],
        'code' => "score := 70\nif score >= 70 {\n\tfmt.Println(\"Pass\")\n} else {\n\tfmt.Println(\"Try again\")\n}",
      ],
      'quiz' => [
        'title' => 'Quiz: Conditional logic',
        'type' => 'quiz',
        'question' => 'What happens when score is 70 and the condition is score >= 70?',
        'options' => ['The if block runs', 'The else block runs', 'Both blocks run', 'Go reports an error'],
        'answer' => 0,
        'explanation' => 'The >= operator includes equality, so the condition is true.',
      ],
    ],
  ],
  'loops' => [
    'title' => 'Loops',
    'materials' => [
      'video' => [
        'title' => 'Repeat work with for',
        'type' => 'video',
        'description' => 'Repeat an operation and use range to visit the elements of a slice.',
        'start' => 12077,
        'end' => 13294,
      ],
      'practice' => [
        'title' => 'Add up the values in a slice',
        'type' => 'text',
        'paragraphs' => ['Use range to visit each value. Add another value to the slice and predict the new total.'],
        'code' => "total := 0\nfor _, value := range []int{2, 4, 6} {\n\ttotal += value\n}\nfmt.Println(total)",
      ],
      'quiz' => [
        'title' => 'Quiz: Loops',
        'type' => 'quiz',
        'question' => 'What does the underscore discard in for _, value := range scores when scores is a slice?',
        'options' => ['The element value', 'The index', 'The slice length', 'The first element'],
        'answer' => 1,
        'explanation' => 'When ranging over a slice, the first result is the index and the second is the element value.',
      ],
    ],
  ],
  'functions' => [
    'title' => 'Functions',
    'materials' => [
      'video' => [
        'title' => 'Define functions with parameters and return values',
        'type' => 'video',
        'description' => 'Pass values into functions and use return values in the calling code.',
        'start' => 15690,
        'end' => 17879,
      ],
      'practice' => [
        'title' => 'Move a calculation into a function',
        'type' => 'text',
        'paragraphs' => ['Define add alongside main, then call fmt.Println(add(3, 5)) from main. Try a second call with a negative number.'],
        'code' => "func add(a int, b int) int {\n\treturn a + b\n}",
      ],
      'quiz' => [
        'title' => 'Quiz: Functions',
        'type' => 'quiz',
        'question' => 'What does the final int in func add(a int, b int) int describe?',
        'options' => ['The type of the return value', 'The number of arguments', 'The function name', 'The type of the second parameter only'],
        'answer' => 0,
        'explanation' => 'The type after the parameter list describes the return value.',
      ],
    ],
  ],
];

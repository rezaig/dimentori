<?php

$objectives = [
  'javascript-fundamentals' => ['Declare variables with let and const.', 'Identify primitive and reference types.', 'Inspect values with typeof.', 'Write branching logic with if and else.'],
  'getting-started-with-go' => ['Set up Go and run a program from the terminal.', 'Use packages, imports, variables, and basic types.', 'Store and look up values with slices and maps.', 'Write conditions, loops, and functions.'],
  'working-with-javascript-arrays' => ['Transform arrays with map and select items with filter.', 'Aggregate data with reduce.'],
  'functions-in-go' => ['Define functions with typed parameters.', 'Return multiple values from a function.'],
  'javascript-and-the-dom' => ['Select elements and update their text and attributes.', 'Respond to user actions with browser event listeners.'],
  'error-handling-in-go' => ['Handle returned errors and wrap them with context.', 'Check wrapped errors with errors.Is and errors.As.'],
];
$requirements = [
  'javascript-fundamentals' => 'A web browser with developer tools. No programming experience required.',
  'getting-started-with-go' => 'A computer where you can install Go and use a terminal.',
  'working-with-javascript-arrays' => 'Familiarity with JavaScript variables, functions, and basic arrays.',
  'functions-in-go' => 'Go installed and familiarity with variables and basic types.',
  'javascript-and-the-dom' => 'Basic JavaScript and HTML, plus a browser with developer tools.',
  'error-handling-in-go' => 'Familiarity with Go functions and multiple return values.',
];

return ['objectives' => $objectives, 'requirements' => $requirements];

<?php

return [
  'build-your-first-javascript-project' => [
    'title' => 'Build your first JavaScript project',
    'date' => '2026-12-21',
    'author' => 'Dimentori Editorial',
    'topic' => 'JavaScript',
    'image' => 'assets/img/blog-javascript.webp',
    'summary' => 'Turn a blank page into a working habit tracker, one small feature at a time.',
    'sections' => [
      'Start with one interaction' => 'Create a form with a text field and a button labeled Add habit. For the first version, keep the list in memory. When the form is submitted, prevent the default page reload, trim the input, and add the habit only if the field contains text.',
      'Give each habit its own state' => 'Store each habit as an object with a unique ID, a name, and a completed flag. Use that flag to render a checkbox beside each row. When the checkbox changes, update the matching habit by ID. Try adding two habits with the same name to check that each still works independently.',
      'Save it and test a fresh visit' => 'Serialize the list with JSON.stringify and save it to localStorage after each change. On load, read and parse the saved list. Test an empty list, a completed habit, and a page refresh. Those three checks cover the most important states of the first version.',
    ],
  ],
  'debug-with-a-smaller-example' => [
    'title' => 'Debug with a smaller example',
    'date' => '2026-12-14',
    'author' => 'Dimentori Editorial',
    'topic' => 'Developer workflow',
    'image' => 'assets/img/thumb-3.webp',
    'summary' => 'Shrink a bug down to the few lines that reproduce it, then test one assumption at a time.',
    'sections' => [
      'Write down what you expected' => 'Before editing the code, write one sentence about the expected result and one about what actually happened. Include the input that triggers the difference. That gives you a repeatable check for every experiment.',
      'Remove everything unrelated' => 'Copy the smallest relevant piece into a scratch file. Remove one input, condition, or dependency at a time. If the problem disappears after a change, restore it and try removing something else.',
      'Verify the fix in both places' => 'Once the small example works, apply the fix in the original project and repeat the original steps. Also try a neighboring input, such as an empty string or a zero, if it can reach the same code.',
    ],
  ],
  'make-css-layouts-that-adapt' => [
    'title' => 'Make CSS layouts that adapt',
    'date' => '2026-12-07',
    'author' => 'Dimentori Editorial',
    'topic' => 'CSS',
    'image' => 'assets/img/thumb-2.webp',
    'summary' => 'Build card grids that make room for real content, from narrow phones to wide monitors.',
    'sections' => [
      'Design the narrow layout first' => 'Put the image, heading, and main action in the order you want readers to encounter them. Start with one column and test it with a long title. Fix awkward wrapping before adding wider layouts.',
      'Let the cards set the breakpoint' => 'Widen the viewport until two cards can sit next to each other with enough room for their content. Use that point as the first breakpoint. With CSS Grid, give each column a flexible width so extra room is shared evenly.',
      'Test the spaces between breakpoints' => 'Drag the viewport between sizes and look for overflowing images, long labels, or unexpected blank space. With a keyboard, check that the focus order still follows the visual reading order.',
    ],
  ],
  'practice-coding-in-short-sessions' => [
    'title' => 'Practice coding in short sessions',
    'date' => '2026-11-30',
    'author' => 'Dimentori Editorial',
    'topic' => 'Learning habits',
    'image' => 'assets/img/thumb-4.webp',
    'summary' => 'Use a short routine to recall what you learned and turn it into something you can run.',
    'sections' => [
      'Begin with a tiny goal' => 'Pick one output you can verify, such as filtering a list of completed tasks. Write down a sample input and the result you expect before opening your editor.',
      'Try it from memory' => 'Spend the first few minutes writing the solution without your notes. When you need a reference, look up the specific point that blocked you and immediately use it in your example.',
      'Leave a note for next time' => 'Run the example, change an input, and record what happened. End with one question you want to explore next. A concrete question makes the next session easier to start.',
    ],
  ],
];

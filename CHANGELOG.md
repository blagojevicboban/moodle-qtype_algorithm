# Changelog

## 2.37.2 - 2026-12-30 (stable)

- **Lab tutor:** with local_labtutor 0.5.1 the tutor learns from the question whether the last run and the tests passed.

## 2.37.1 - 2026-12-27 (stable)

- **New icon:** the question type has the same flowchart icon with a large decision diamond as the editor button of tiny_algorithm 2.49.1.

## 2.37.0 - 2026-12-27 (stable)

- **Exact distractors and gaps from *Make an exercise*:** *Paste exercise* now preserves the teacher's exact chosen wrong blocks and gap fields in Parsons and fill-the-gaps questions.
- **Structural mutations in *Find the Bug*:** server-side support for branch swaps (`then`/`else`) and statement removal.
- **Faster page loads:** uses `tiny_algorithm/codegenmeta` instead of eagerly loading the full code generator.
- **Translations & tests:** completed all 15 language packs, added `tests/privacy/provider_test.php`, `tests/helper.php` and a baseline Behat test (`tests/behat/preview.feature`).
- Requires tiny_algorithm 2.49.0.

## 2.36.0 - 2026-12-22 (stable)

- **Paste exercise** in the question form: what *Copy for a question* of the TinyMCE editor (tiny_algorithm 2.48.0) copied fills in the solution and the options of a Parsons or fill-the-gaps question. The question makes its own wrong blocks (as many as were chosen) and gaps.

- Test only: the Parsons and gaps problems that tiny_algorithm makes on a page are the same as those of this plugin (tests/local/exercise_parity_test.php).

## 2.35.0 – 2026-12-16 (stable)

- **Follow the teacher in a quiz question:** with filter_algorithm 2.21.0 or later, a teacher who may broadcast (`filter/algorithm:broadcast`) gets the button *Broadcast live* in the question and sends the algorithm of the editor; students who attempt the same question are offered to follow it. Following shows the teacher's algorithm read-only beside the student's editor, which is not touched; *Take a copy* puts it into the editor (not for Parsons and fill-the-gaps questions) and *Stop following* removes it. Without the filter the question works as before.

## 2.34.0 – 2026-12-16 (stable)

- **Break the Algorithm:** students see the solution with one changed expression and enter input values on which the correct algorithm succeeds and the buggy one fails or writes a different output; graded automatically.
- **Parameter variants:** `key=value` variants (one per line), one per student; placeholders are replaced in the text, solution, template and tests.
- **Class analysis:** solutions grouped by normalized structure (AST clusters); mutation testing of the tests in the editor.
- Requires tiny_algorithm 2.46.0. Lint: one nested ternary in `edit.js`.

## 2.33.0 – 2026-12-15 (stable)

- **`Append(a, value)`** in the PHP interpreter, as in tiny_algorithm (an array that grows); 10 new parity cases. Requires tiny_algorithm 2.45.0 (2026121501).

## 2.32.1 – 2026-12-14 (stable)

- No change of the code. A new build number, because the Marketplace test run of 2.32.0 failed with missing log files.
- Requires tiny_algorithm 2.38.0 (2026121302).

## 2.32.0 – 2026-12-14 (stable)

- **Trace tables:** a prediction question can ask for a table instead of one value. The teacher marks a block, lists the variables (up to 6) and chooses the rows (up to 12). Students see the algorithm with the block marked and fill a table: a row for each of the first runs of the block and a column for each variable, the value just before the block runs. Each cell is worth the same, so the mark follows the number of right cells. In the review wrong cells are marked with the right value. The algorithm cannot be run during the attempt.
- Database: two new fields in qtype_algorithm_options (tracevars, tracerows); the XML export and import and backup carry them.
- Locked blocks: the 12 other languages are translated.
- Requires tiny_algorithm 2.38.0 (2026121302).

## 2.31.0 – 2026-12-13 (stable)

- **Locked blocks:** in the starting template a teacher can lock blocks (Lock in the panel of a block, Lock all blocks above the template). Students see them with a padlock and cannot change, move or delete them, but can add blocks around them. The server checks it: an answer in which a locked block was changed, taken out or deleted gets no marks, whatever the browser sent. No database change (the mark is kept in the template).
- Requires tiny_algorithm 2.38.0 (2026121302).

## 2.30.0 – 2026-12-13 (stable)

- **Find-the-bug questions:** a new kind of question. The teacher chooses one bug from the list of changes of one expression of the solution that the tests notice (or a random one); students see the algorithm with the bug, can run it, see the tests it should pass and choose the block with the bug (in a list or by a click on the diagram). Optionally they also type the corrected expression: half of the mark is for the block, half for a fix that passes every test (any such fix is right). The review marks the block and shows the original text.
- Database: five new fields in qtype_algorithm_options (findbug, bugblock, bugfield, bugtext, bugfix); the XML export and import and backup carry them.
- Requires tiny_algorithm 2.37.0 (2026121301).

## 2.29.1 – 2026-12-13 (stable)

- **Translations:** the prediction question and CodeLab export strings are translated into the 12 other languages (bs, cs, de, es, fr, hr, it, mk, pl, pt, sk, sl).

## 2.29.0 – 2026-12-12 (stable)

- **Prediction questions:** a new kind of question. The teacher marks a block of the solution and a variable (and which time the block runs); students see the algorithm with that block marked and type the value the variable has just before it runs. Graded automatically from the solution (numbers as numbers within the tolerance, text without quotes). The algorithm cannot be run during the attempt, only in the review.
- Database: five new fields in qtype_algorithm_options (predict, predictblock, predictvar, predictnth, predictinputs); the XML export and import and backup carry them.
- Requires tiny_algorithm 2.35.0 (2026121201).

## 2.28.0 – 2026-12-09 (stable)

- **Switch / Case:** supported in the PHP interpreter, Parsons problems, Fill the gaps and analysis, with JS and PHP parity fixtures.
- **Export to CodeLab:** a question can be exported as CodeLab XML.
- **Starter Pack:** English and Serbian Moodle XML banks with 30 questions in docs/starter-pack.
- Requires tiny_algorithm 2.33.0 (2026120900).

## 2.27.0 – 2026-11-25 (stable)

- **Typed expected output:** a test can have an expected output the teacher types (Type the expected output in the
  test list). Saving the question keeps it instead of computing it from the solution, and the solution may fail on
  that test without an error; its number of steps is still used for the efficiency limit.
- Requires tiny_algorithm 2.31.0 (2026112902).

## 2.26.0 – 2026-11-19 (stable)

- **Strict initialization:** a new option of the question, A variable must get a value before it is used (its
  default is the site setting of tiny_algorithm). Reading a variable, array element or record field without a value
  stops the algorithm with an error, in the student's runs, when the expected outputs are computed from the solution
  and in grading; the server sets it from the question, whatever the answer says. The rules under the question say it.
- PHP interpreter: a value that is not there yet (class local/no_value), errors noinit, noinitelement and noinitfield,
  the same as the browser (parity fixtures).
- New field strictinit (upgrade step 2026112600, backup and restore, XML export and import); 4 new strings in all 15
  languages.
- Requires tiny_algorithm 2026112600 (2.27.0).

## 2.25.0 – 2026-11-19 (stable)

- **Fill the gaps:** a new option of the question (0 to 10 gaps). Students get the solution with that many expressions
  and conditions emptied (assignments, conditions of If and loops, For bounds, outputs, returns, calls), chosen at
  random when the attempt starts and kept in the attempt, and type only the missing parts. Graded with the tests. A
  question is a Parsons problem or a fill-the-gaps problem, not both.
- **Check order in Parsons problems:** a new option. Students get a Check order button that marks the blocks not in
  their place (wrong loop or branch, wrong order, extra wrong blocks) without running the algorithm; the server
  compares with the solution, which never reaches the browser. Only the owner of an attempt in progress (or a preview)
  may check.
- New classes local/gaps and local/order, web service qtype_algorithm_check_order, fields gaps and ordercheck
  (upgrade step 2026112500, backup and restore, XML export and import), PHPUnit tests; 6 new strings in all 15 languages.
- Requires tiny_algorithm 2026112500 (2.26.0).

## 2.24.0 – 2026-11-19 (stable)

- **Analysis of the class answers:** the Class work view of an algorithm question in a quiz has an Analysis tab
  (tiny_algorithm 2.25). The server runs the tests on the last answer of every student (the same students as the
  cards, at most 200, results cached) and reports for each test how many answers pass it and the most frequent wrong
  outputs, the most frequent errors, the answers that end with an error in every test or are not efficient enough,
  the missing required structures, the grades in ten groups, the median number of blocks and steps, and for each
  block of the solution the share of wrong answers that have fewer blocks of its kind at its place.
- Only the answers to the version of the question most students got are analysed; the others are counted.
- New web service qtype_algorithm_get_class_analysis (classes/external/get_class_analysis.php, capability
  mod/quiz:viewreports) and class local/analysis with PHPUnit tests.
- Requires tiny_algorithm 2026112400 (2.25.0).

## 2.23.0 – 2026-11-18 (stable)

- **Class work in the quiz:** a teacher who may see the reports of the quiz (mod/quiz:viewreports) gets a Class work
  button in an algorithm question (review of an attempt, preview, manual grading). It shows the last answer of every
  student to that question as a small diagram with the grade, newest first, refreshed every 10 seconds; a click shows
  the answer large and runnable, and the names can be hidden for the projector. Previews are left out, separate groups
  are respected, at most 200 answers.
- New web service qtype_algorithm_get_class_answers (classes/external/get_class_answers.php, db/services.php); it reads
  the answers from the quiz attempts, so students send nothing extra.
- Requires tiny_algorithm 2026112300 (2.24.0) for the grade on the cards.

## 2.22.0 – 2026-11-17 (stable)

- **Twelve new languages:** German, French, Spanish, Italian, Portuguese, Polish, Croatian, Bosnian, Slovenian,
  Macedonian, Slovak and Czech (lang/de, fr, es, it, pt, pl, hr, bs, sl, mk, sk, cs), every string of the plugin. A
  language works once the site has its Moodle language pack. The translations were made with the help of AI and
  checked for the placeholders and HTML of every string; they will also be offered to AMOS (lang.moodle.org).
- Bosnian and Croatian start from the Serbian translation (ijekavian, Croatian words and infinitives).

## 2.21.0 – 2026-11-17 (stable)

- **Records** in answers and solutions (tiny_algorithm 2.21): the PHP interpreter has record types, fields, arrays of
  records and copies, with the same results and errors as the browser (classes/local/record.php; the parity fixture
  has 25 new runs with records).
- Required structures: a new one, record (an answer must declare a variable or an array of a record type).
- Requires tiny_algorithm 2026112000; PHPUnit test of records; strings in English, Serbian Latin and Serbian Cyrillic.

## 2.20.0 – 2026-11-17 (stable)

- **AI hints:** a new option of the question (off by default). With AI hints on in tiny_algorithm 2.20 and an AI
  provider of the site, students get Explain with AI after an error and Hint from AI beside a failed visible test in
  the attempt; the question text goes with the request, and the rules above the editor say that hints are allowed.
  The service of tiny_algorithm accepts a request from a quiz only for a question of that quiz with this option.
- New field aihints (upgrade step 2026111900, backup, Moodle XML); strings in English, Serbian Latin and Serbian
  Cyrillic; requires tiny_algorithm 2026111900.

## 2.18.0 – 2026-11-16 (stable)

- **Efficiency** (a new section of the question form): besides the tests, a question can ask for an efficient
  algorithm.
  - **Steps compared with the solution:** in every test the answer may take at most k times the steps of the
    teacher's solution (the steps of the solution are kept with the tests when the question is saved).
  - **Growth:** the answer runs for n = 10, 20, 50, 100, 200 and 500 and its steps may grow at most like n, n log n or
    n² (classes/local/growth.php, the same measuring as Complexity in tiny_algorithm; the size n is an Assign such as
    n = 10 in the main function or the first value read). The form checks that the solution itself keeps the limit.
  - **Most blocks** of the answer.
  - **Penalty** (percent, 50 by default) taken from the grade of an answer that passes tests but is not efficient
    enough; the feedback lists what was too slow or too long, and the rules above the editor say what is asked.
- The PHP interpreter counts its steps as the JavaScript interpreter does (ticks(); the parity fixture now compares
  the steps too). The measured growth of an answer is cached like its test results.
- New fields stepfactor, maxgrowth, maxblocks and efficiencypenalty (upgrade step, backup, restore, Moodle XML);
  PHPUnit tests/local/growth_test.php; new strings in English, Serbian Latin and Serbian Cyrillic.

## 2.14.0 – 2026-11-11 (stable)

- **Parsons problems:** a new option of the question, Parsons problem. Students do not draw the algorithm: they get
  every block of the solution in a random order, with loops and branches empty, and move the blocks to their places
  and into loops and branches (the editor of tiny_algorithm 2.14 in its Parsons mode: no new blocks, no changes of the
  text). The answer is graded with the tests like any other.
- **Extra wrong blocks** (0 to 5): copies of blocks of the solution with a small mistake (< instead of <=, - 1 instead
  of + 1, or instead of and, a number one bigger), which students must delete.
- The order is chosen when the attempt starts and kept in the attempt (the same student sees the same problem after a
  reload); the order of the solution never reaches the browser.
- New class local/parsons, fields parsons and distractors (upgrade step 2026111506, backup and restore, XML export and
  import), PHPUnit tests; new strings in English, Serbian Latin and Serbian Cyrillic.
- Version number 2.14.0, the same as tiny_algorithm; requires tiny_algorithm 2.14.0 (2026111513).

## 2.9.0 – 2026-11-10 (stable)

- **Files in questions:** the PHP interpreter runs Open, Read, Write, Close and EOF() of tiny_algorithm 2.9.0 like the
  browser. The tests read the files of the question (attached to the solution), not files a student changed in the
  answer; the files are part of the cache key of the results.
- 13 new parity cases (210 runs, PHP = JavaScript) and a PHPUnit test of grading with files.
- Requires tiny_algorithm 2.9.0 (2026111508).

## 2.8.0 – 2026-11-10 (stable)

- **Code language:** the attempt, the review and the solution show the language chosen with the solution of the
  question, else the language of the course or the site; Students see only this language in the solution editor locks
  it. A course that forces its language comes first. The question form starts in the language of the course or site.
- Requires tiny_algorithm 2.8.0 (2026111507).

## 2.7.0 – 2026-11-10 (stable)

- **Turtle graphics in questions:** the PHP interpreter runs the new turtle blocks of tiny_algorithm 2.7.0 (Forward,
  Turn, Pen, Home, Clear) with the same checks and steps as the browser, so a response that draws is graded on its
  output like any other; the drawing itself is shown in the browser.
- 7 new parity cases (197 runs, PHP = JavaScript).
- Version number 2.7.0, the same as tiny_algorithm; requires tiny_algorithm 2.7.0 (2026111505).

## 2.5.3 – 2026-11-09 (stable)

- **Grading cannot be stopped by a response:** the PHP interpreter limits strings to 100,000 characters and the arrays
  of the running calls to 1,000,000 elements, and declaring an array costs steps. Before, a three-block algorithm that
  doubled a string in a loop, or a recursion that declared a big array in every call, ended the grading with a PHP
  fatal error, so the attempt could not be submitted and its review could not be opened.
- **Test results are cached:** the review of an attempt reuses the results of the grading instead of running every
  test again on each view (Moodle cache qtype_algorithm/results).
- A response is decoded once per request.
- New parity cases for the limits; the PHP and JavaScript interpreters give the same results in all 190 runs.
- Version number 2.5.3, the same as tiny_algorithm. Requires tiny_algorithm 2.5.3 (2026111503).

## 2.5.1 – 2026-11-08 (stable)

- Requires tiny_algorithm 2.5.1 (2026111501).

## 2.5.0 – 2026-11-08 (stable)

- **Synchronized 2.5.0 release:** unified versioning and build alignment with tiny_algorithm and filter_algorithm (build 2026111500).
- **Dependencies update:** requires tiny_algorithm 2.5.0 (2026111500).
- **Maintenance & QA:** rebuilt AMD modules with Moodle Grunt, validated copyright headers across all files.

## 2.4.1 – 2026-11-05 (stable)

- **Default code language:** the language chosen in the code panel of the solution or the template in the question
  form is the one students see first in the attempt (needs tiny_algorithm 2.4.1). A student's choice does not change
  the answer.
- With tiny_algorithm 2.4.1: the code in its own column in full screen, menus that are never cut off.

## 2.4.0 – 2026-11-05 (stable)

- **Interpreter as in tiny_algorithm 2.4** (parity.json: 177 runs, 0 different): Break and Continue, at most 200 nested
  calls and 100000 characters of output, typed input (3.7 is not an Integer), Random from a seed in every test and
  grading run, Pi, Flowgorithm's ToInteger, Sgn, Size, Arcsin, Arccos, Arctan, Log10 and ToFixed, safe names.
- **Function tests with arrays and matrices:** `Sort([3, 1, 2])` or `Trace([[1, 2], [3, 4]])`; the result also shows
  the arrays after the call, so procedures that change an array can be graded.
- **Hide the code and the file tools:** a new option (Student editor) removes the code panel, the `.fprg` import and
  export and the picture buttons from the editor of the attempt. Stored in backups and Moodle XML.
- **Upgrade step 2026111000:** adds the option and computes the expected outputs of all tests again from the solutions;
  questions whose solution now fails a test are listed.
- **Step with a failed test:** the student can step through the algorithm with the input of a failed visible test.
- **Accessibility:** the editor is in a fieldset with a legend for screen readers and is described by the rules.
- With tiny_algorithm 2.4: breakpoints, the call stack, the trace table, pseudo-code and eleven languages,
  Break and Continue blocks, comments on blocks.

## 2.2.1 – 2026-11-05 (stable)

- **Run and Step are not an answer:** the editor draws again during Run and Step, and the attempt took that for a
  change. Stepping through the template saved it as the answer and the test results were marked as old after every
  step. Now only a real change of the algorithm answers the question or makes the results old (`attempt.js`).
- **Screenshots:** new pictures of the attempt, the interactive behaviour and the edit form.

## 2.2.0 – 2026-11-05 (stable)

- **Matrices as parameters:** the PHP interpreter (automatic grading) accepts matrix parameters like the editor of
  tiny_algorithm (`m: Integer[,]`), passed by reference, with the same errors for an argument of the wrong shape.
  New parity cases in `tests/fixtures/make_parity.mjs`.

## 2.0.0 – 2026-11-02 (stable)

- **Weights:** a test has a `weight` (1 by default); the grade is the share of the passed weight. The results table has a
  weight column when the weights differ.
- **Function tests:** a test with `call` calls one function of the algorithm with the inputs as arguments and compares the
  value it returns (`tester::call_text`, `interpreter::run($input, $call)`, `result()`), exactly as in the browser.
- **Comparison options:** `ignorecase`, `ignorespaces` and `tolerance` (new columns, upgrade step 2026110202, form, rules
  shown to the student, Moodle XML, backup).
- **Interactive behaviour with several tries:** hints and penalty in the form; hints are saved, exported and imported.
- **Response analysis:** `classify_response` and `get_possible_responses` give for every test passed, different output or
  error, so the quiz statistics show which tests fail most.
- Random questions may pick algorithm questions (`is_usable_by_random`).
- **Matrices** in the PHP interpreter (same as the browser, new error code `dimensions`) and the required structure
  `matrix`.
- Parity fixtures for matrices and function calls (60 runs); PHPUnit for weights, function tests, comparison,
  classify_response, XML with the new fields and a hint, matrices.
- Requires `tiny_algorithm` 2.0.0 (2026110203).

## 1.2.0 – 2026-11-02 (stable)

- With tiny_algorithm 1.2.0: renaming a function in the answer also renames its calls.
- CSS classes renamed from `alg-*` to `tiny_algorithm-*` (full screen workspace).
- Requires `tiny_algorithm` 1.2.0 (2026110201).

## 1.1.0 – 2026-11-01 (stable)

- **Translated error messages:** `algorithm_error` has a code and values; `localized()` gives the message in the user's
  language from the `ui_e_*` strings of tiny_algorithm, so the test results of the review are translated too. The English
  message is unchanged and the parity check still compares it with the browser.
- **Limits:** an answer may have at most 2000 blocks (`MAX_BLOCKS`), 500000 characters and a JSON depth of 64; a larger
  answer is not complete and the student sees why (new string `toolarge`). Arrays are limited to 100000 elements
  (`interpreter::MAX_ARRAY_SIZE`, before 10 million) in both interpreters.
- **Fixed:** opening a question with a starting template filled in the answer, so the question counted as answered without
  any change; a saved answer could also be sent again as changed when the page loaded. The first drawing of the editor is
  no longer reported as a change.
- Enter in a field of the editor no longer submits the quiz page (tiny_algorithm 1.1.0); the question can be answered with
  the keyboard only.
- PHPUnit tests: question (decoding, completeness, limits, grading, required structures), question type (computed tests,
  Moodle XML round trip) and tester (output, localized errors). New parity fixtures for the array limit.
- `privacy:metadata` mentions the display settings in the browser's local storage. Screenshots in `docs/screenshots/`.
- Serbian translations are ekavian (rešenje, vrednost, posle, ocena).
- The `structures` column of `qtype_algorithm_options` may be null (upgrade step 2026110200): XMLDB does not allow a
  NOT NULL text column with an empty default, which stopped the PHPUnit installation in CI.
- Requires `tiny_algorithm` 1.1.0 (2026110100).

## 1.0.0 – 2026-10-31 (stable)

- **Stable release.**
- The attempt, review and question form load the widget texts from the language files of tiny_algorithm before they build
  the editor, so they follow the user's language and can be translated in AMOS; the generated code is also available in
  C++, JavaScript and Pascal.
- `tests/fixtures/make_parity.mjs` has the Moodle GPL boilerplate.
- Requires `tiny_algorithm` 1.0.0 (2026103100).

## 0.3.0 – 2026-10-28 (alpha)

- **Automatic grading with tests.** The teacher draws the solution and enters test inputs; the expected outputs are computed
  from the solution when the question is saved. The answer runs on the server (new PHP interpreter in `classes/local`, the same
  rules and output as the browser interpreter of tiny_algorithm, checked with `tests/fixtures`). Grade: share of passed tests or
  all or nothing. Questions without tests are still graded manually.
- What is compared: the whole output or only the output after the last input, optionally only the numbers in it.
- **Hidden tests**, **required structures** (If, For, While, Do, array), **starting template**, students can run the visible
  tests during the attempt, feedback per test, the teacher's solution in the review.
- Toolbar above the editor: **Test** and **Full screen** in the quiz; **Full screen** for the solution and template editors in
  the question form (new `fullscreen` module).
- New table `qtype_algorithm_options` (questions from 0.2.0 get a row without tests), backup / restore, Moodle XML import / export.
- Requires tiny_algorithm 0.5.2.

## 0.2.0 – 2026-10-16 (alpha)

- Supports **Moodle 4.5 LTS** (`requires` lowered to 4.5, `supported` 4.5 – 5.3); tested on 4.5, 5.0 – 5.3.
- Moodle coding standard: phpcs, ESLint and stylelint report no problems; GitHub Actions (moodle-plugin-ci) added.
- New README and `description.html` for the Moodle plugins directory.
- **Serbian Cyrillic (sr_cr)** language files and UI strings; the UI picks Latin or Cyrillic from the Moodle language.

## 0.1.0 – 2026-10-17 (alpha)

- First version: a quiz question type in which the student draws an algorithm with the `tiny_algorithm` editor; manual grading with a
  runnable review.

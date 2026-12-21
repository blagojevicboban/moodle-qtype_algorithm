<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for the Algorithm question type.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Only the output after the last input';
$string['aihints'] = 'AI hints';
$string['aihints_desc'] = 'Students may ask the AI of the site for hints about errors and failed tests';
$string['aihints_help'] = 'With AI hints on in the settings of the Algorithm editor plugin and an AI provider of the site, students get the buttons Explain with AI (after an error) and Hint from AI (beside a failed test) in the attempt. The AI gets the student\'s algorithm as pseudo-code, the error or the visible test and the question text, and is told never to give the solution. Leave it off in exams.';
$string['answerlegend'] = 'Your algorithm';
$string['breakalg'] = 'Break the algorithm (counterexample)';
$string['breakalg_desc'] = 'Students enter input values that make the buggy algorithm fail or give the wrong output';
$string['breakalg_help'] = 'Students see the solution with one changed expression (chosen below) and can run it. Instead of drawing or fixing the diagram, they enter input values (one per line) on which the correct solution succeeds while the buggy algorithm fails or writes a different output.';
$string['breakalgexample'] = 'Example counterexample input:';
$string['breakalginputlabel'] = 'Counterexample input (one value per line):';
$string['breakalgintro'] = 'Run and inspect the algorithm below. Enter input values (one per line) that expose the bug: the correct algorithm succeeds on them, while this algorithm fails or gives a wrong output.';
$string['breakalginvalid'] = 'Your input is not valid for the correct algorithm: {$a}';
$string['breakalgright'] = 'Valid counterexample! Expected output: {$a->expected}; buggy algorithm output: {$a->actual}.';
$string['breakalgrighterr'] = 'Valid counterexample! The buggy algorithm stopped with an error: {$a}';
$string['breakalgsame'] = 'Not a counterexample: both algorithms produced the same output ({$a}).';
$string['breakalgtoolong'] = 'The input is too long (at most {$a} characters).';
$string['bugblock'] = 'Block with the bug';
$string['bugchoice'] = 'The bug';
$string['bugchoice_help'] = 'Each choice changes one expression of the solution: a comparison (< instead of <=), an operator (+ instead of -, and instead of or) or a whole number one more or one less. Only the changes that make at least one test fail are listed. Students see the solution with the chosen change.';
$string['bugfield_cond'] = 'Condition';
$string['bugfield_end'] = 'End value';
$string['bugfield_expr'] = 'Expression';
$string['bugfield_start'] = 'Start value';
$string['bugfield_step'] = 'Step';
$string['bugfix'] = 'Fix';
$string['bugfix_desc'] = 'Students also type the corrected expression';
$string['bugfix_help'] = 'Half of the mark is for the block with the bug, the other half for a fix that makes every test pass (any fix that passes the tests is right, not only the original text).';
$string['bugnoblock'] = 'Choose a block';
$string['cachedef_results'] = 'Test results of algorithm responses';
$string['compare'] = 'What is compared';
$string['copyfromsolution'] = 'Copy from the solution';
$string['correctsolution'] = 'The teacher\'s solution:';
$string['distractors'] = 'Extra wrong blocks';
$string['distractors_help'] = 'Blocks made from blocks of the solution with a small mistake (< instead of <=, - 1 instead of + 1, or instead of and, a number one bigger). Students must leave them out.';
$string['efficiency'] = 'Efficiency';
$string['efficiency_blocks'] = 'The algorithm has {$a->blocks} blocks; at most {$a->max} are allowed.';
$string['efficiency_growth'] = 'The steps of the algorithm grow like {$a->growth}; at most {$a->max} is allowed.';
$string['efficiency_growthunknown'] = 'The growth of the algorithm could not be measured: it needs a size n (an Assign such as n = 10, or the first Input) and must run for n = 10, 20 and 50.';
$string['efficiency_steps'] = 'Test {$a->n}: the algorithm took {$a->steps} steps; at most {$a->max} are allowed.';
$string['efficiencypenalty'] = 'Penalty for an answer that is not efficient enough (%)';
$string['efficiencypenalty_help'] = 'When the answer passes tests but breaks a condition of efficiency (steps, growth or blocks), this percent is taken from its grade. 100 gives no marks to such an answer, 0 only shows the message.';
$string['efficiencypenaltyapplied'] = 'Because of this, {$a} % is taken from the grade.';
$string['efficiencypenaltyrange'] = 'The penalty is a percent from 0 to 100.';
$string['emptytemplate'] = 'Empty';
$string['expected'] = 'Expected';
$string['exportcodelab'] = 'Export to CodeLab (.xml)';
$string['failed'] = 'Failed';
$string['findbug'] = 'Find-the-bug question';
$string['findbug_desc'] = 'Students see the solution with one changed expression and find the block with the bug';
$string['findbug_help'] = 'Students do not draw: they see the solution with one bug (one changed expression), can run it and choose the block with the bug. The tests are used to check that the bug is noticed and, when the fix is asked for, to check the fix. Parsons and fill-the-gaps are not used.';
$string['findbugchoose'] = 'Choose the bug.';
$string['findbugcorrect'] = 'The bug: {$a->wrong} instead of {$a->right}.';
$string['findbugfails'] = '{$a} failing test(s)';
$string['findbugfixright'] = 'Your fix passes every test.';
$string['findbugfixwrong'] = 'Your fix does not pass every test.';
$string['findbugintro'] = 'The algorithm below has one bug: one expression was changed. Run it, find the block with the bug and choose it.';
$string['findbugintrofix'] = 'The algorithm below has one bug: one expression was changed. Run it, find the block with the bug, choose it and correct the expression.';
$string['findbugneedtests'] = 'A find-the-bug question needs at least one test.';
$string['findbugnone'] = 'No change of one expression makes a test fail: add tests or change the solution.';
$string['findbugnotdetected'] = 'No test fails with this bug: choose another one or add tests.';
$string['findbugrandom'] = 'Random bug';
$string['findbugright'] = 'You found the block with the bug.';
$string['findbugsummary'] = 'Block: {$a}';
$string['findbugtests'] = 'What the algorithm should do';
$string['findbugwrong'] = 'This is not the block with the bug.';
$string['gaps'] = 'Fill the gaps';
$string['gaps_help'] = 'When more than 0, students do not draw the algorithm: they get the solution with this many expressions and conditions emptied (chosen at random when the attempt starts) and type only the missing parts. The blocks cannot be added, moved or deleted. The answer is graded with the tests. Not used in a Parsons problem.';
$string['gapsintro'] = 'Fill the gaps: type the missing expressions in the blocks marked with a blank (___). The blocks stay where they are.';
$string['got'] = 'Your output';
$string['grademethod'] = 'Grade';
$string['grademethod_all'] = 'Full marks only when all tests pass';
$string['grademethod_proportional'] = 'Share of passed tests, by their weight';
$string['gradingnote'] = 'With tests, the answer is graded automatically: the algorithm runs on the inputs of every test and its output is compared with the output of your solution. Without tests, you grade the answer manually.';
$string['growth_o1'] = '1 (constant)';
$string['growth_ologn'] = 'log n';
$string['growth_on'] = 'n (linear)';
$string['growth_on2'] = 'n² (quadratic)';
$string['growth_on3'] = 'n³ (cubic)';
$string['growth_onlogn'] = 'n log n';
$string['hiddentest'] = 'Hidden test';
$string['hidetools'] = 'Hide the generated code and the file import and export';
$string['hidetools_help'] = 'Students do not see the code panel, the .fprg import and export or the image buttons in the editor of the attempt. This discourages copying code from the diagram (or a diagram from a file); it does not lock anything. The review after the attempt shows the code as usual.';
$string['ignorecase'] = 'Capital and small letters are the same';
$string['ignorespaces'] = 'Extra spaces do not count';
$string['inputs'] = 'Input';
$string['lockall'] = 'Lock all blocks';
$string['lockedchanged'] = 'A locked block of the template was changed, moved out or deleted. The answer gets no marks.';
$string['lockedintro'] = 'Blocks with a padlock are given and cannot be changed, moved or deleted. Add your own blocks around them.';
$string['lockedtemplatehint'] = 'Locked blocks (padlock) are given to students: they cannot change, move or delete them, but can add blocks around them. Select a block and use Lock in its panel.';
$string['maxblocks'] = 'Most blocks';
$string['maxblocks_help'] = 'The answer may have at most this many blocks in all its functions (0: no limit). A short solution is often a clearer one.';
$string['maxblocksnegative'] = 'The number of blocks cannot be negative.';
$string['maxgrowth'] = 'Steps may grow at most like';
$string['maxgrowth_help'] = 'The answer runs for n = 10, 20, 50, 100, 200 and 500, its steps are counted, and the growth that fits them best must not be faster than the one chosen here (Complexity in the editor measures the same way). The size n is an Assign of a whole number such as n = 10 in the main function, or else the first value the algorithm reads; the other values it reads are random whole numbers.';
$string['maxgrowth_none'] = 'No limit';
$string['missingstructures'] = 'The algorithm must use: {$a}. The answer gets no marks.';
$string['noalgorithm'] = 'No algorithm was submitted.';
$string['noinput'] = 'The algorithm asks for more input than the test provides.';
$string['nosolution'] = 'Draw the solution: the expected outputs of the tests are computed from it.';
$string['numbers'] = 'Only the numbers (text around them may be anything)';
$string['numbers_help'] = 'Only the numbers in the output are compared, in order, so students can write any text around them. With "Only the output after the last input", prompts such as "Enter a number" do not count either.';
$string['ordercheck'] = 'Check order';
$string['ordercheck_desc'] = 'Students may check the order of their blocks';
$string['ordercheck_help'] = 'Students get a Check order button: it marks the blocks that are not in their place (in the wrong loop or branch, in the wrong order, or extra wrong blocks) without running the algorithm. The solution is not shown. Checking costs nothing, so use it for practice.';
$string['paramsets'] = 'Parameter variants (per student)';
$string['paramsets_help'] = 'Optional variants of the question, one per line as key=value pairs separated by ; or , (for example: k=3; limit=20). Placeholders like {k} and {limit} are replaced in the question text, solution, template and tests, and each student gets one variant.';
$string['parsons'] = 'Parsons problem';
$string['parsons_desc'] = 'Students get the blocks of the solution in a random order and arrange them';
$string['parsons_help'] = 'Students do not draw the algorithm: they get every block of the solution, in a random order, with loops and branches empty, and move the blocks to their places. They cannot add blocks or change their text. The answer is graded with the tests, like any other. The starting template is not used.';
$string['parsonsintro'] = 'Arrange the given blocks: move each block to its place (also into loops and branches) and delete the blocks that do not belong.';
$string['passed'] = 'Passed';
$string['pasteexercise'] = 'Paste exercise';
$string['pasteexercisebad'] = 'This is not an exercise copied with "Copy for a question".';
$string['pasteexercisedone'] = 'The solution and the options are filled in.';
$string['pasteexercisehere'] = 'Paste here what "Copy for a question" copied';
$string['pleasebreakalg'] = 'Please enter counterexample input values.';
$string['pleasedrawalgorithm'] = 'Please draw an algorithm: add at least one block.';
$string['pleasefindbug'] = 'Please choose the block with the bug.';
$string['pleasepredict'] = 'Please type the value.';
$string['pleasetrace'] = 'Please fill in at least one cell of the table.';
$string['pluginname'] = 'Algorithm';
$string['pluginname_help'] = 'The student draws an algorithm as a flowchart in the question and can run it. With tests, the answer is graded automatically; without tests, the teacher grades it.';
$string['pluginnameadding'] = 'Adding an Algorithm question';
$string['pluginnameediting'] = 'Editing an Algorithm question';
$string['pluginnamesummary'] = 'The student draws an algorithm as a flowchart and can run it. Graded automatically with tests computed from the teacher\'s solution, or manually.';
$string['predict'] = 'Prediction question';
$string['predict_desc'] = 'Students type the value of a variable before a block of the solution runs';
$string['predict_help'] = 'Students do not draw: they see the solution with one block marked and type the value the variable has just before that block runs. The value is computed from the solution with the inputs below. While the question is open the algorithm cannot be run; after the attempt it can. Numbers are compared as numbers (with the tolerance), text without the quotes. Tests, Parsons and fill-the-gaps are not used.';
$string['predictanswer'] = 'Value computed from the solution';
$string['predictblock'] = 'Block';
$string['predictcorrect'] = 'The correct value is: {$a}';
$string['predictinputs'] = 'Input values';
$string['predictneedvar'] = 'Enter the name of the variable.';
$string['predictnovalue'] = 'The solution has no value for that variable before that block (check the block, the variable, the time and the inputs).';
$string['predictnth'] = 'Which time the block runs';
$string['predictnth_help'] = '1 asks about the first time the block runs, 2 about the second time and so on. 0 asks about the last time.';
$string['predictprompt'] = 'What is the value of {$a->var} just before the marked block runs, run number {$a->nth}?';
$string['predictpromptlast'] = 'What is the value of {$a->var} just before the marked block runs for the last time?';
$string['predictsolutionfails'] = 'The solution stops with an error before that value is known: {$a}';
$string['predicttoolong'] = 'The value is too long (at most {$a} characters).';
$string['predictvar'] = 'Variable';
$string['privacy:metadata'] = 'The Algorithm question type does not store any personal data. Answers are stored by the Moodle question engine. The browser keeps a few display settings (code and variables shown or hidden) in its local storage.';
$string['responsesummary'] = 'Algorithm with {$a->blocks} block(s) in {$a->functions} function(s)';
$string['rule_aihints'] = 'You may ask the AI for a hint after an error or a failed test; it does not give the solution.';
$string['rule_ignorecase'] = 'Capital and small letters are the same.';
$string['rule_ignorespaces'] = 'Extra spaces do not count.';
$string['rule_maxblocks'] = 'At most {$a} blocks.';
$string['rule_maxgrowth'] = 'The steps must grow at most like {$a}.';
$string['rule_numbers'] = 'The tests compare only the numbers your algorithm writes, in order.';
$string['rule_numbersafter'] = 'The tests compare only the numbers your algorithm writes after the last input, in order; the text around them may be anything.';
$string['rule_stepfactor'] = 'In every test at most {$a} times the steps of the teacher\'s solution.';
$string['rule_strictinit'] = 'Every variable, array element and field must get a value before it is used.';
$string['rule_structures'] = 'The algorithm must use: {$a}.';
$string['rule_text'] = 'The tests compare everything your algorithm writes.';
$string['rule_textafter'] = 'The tests compare what your algorithm writes after the last input.';
$string['rule_tolerance'] = 'Numbers may differ by {$a}.';
$string['showtests'] = 'Tests in the attempt';
$string['showtests_desc'] = 'Students can run the tests that are not hidden while they work';
$string['solution'] = 'Solution';
$string['solutionandtests'] = 'Solution and tests';
$string['solutionblocks'] = 'The solution has {$a} blocks, more than this limit.';
$string['solutionfails'] = 'The solution fails on test {$a->n}: {$a->error}';
$string['solutiongrowth'] = 'The steps of the solution grow like {$a}, faster than this limit.';
$string['solutionnogrowth'] = 'The growth of the solution cannot be measured: it needs a size n (an Assign such as n = 10, or the first Input) and must run for n = 10, 20 and 50.';
$string['stepfactor'] = 'Steps compared with the solution';
$string['stepfactor_help'] = 'The answer may take at most this many times the steps of the teacher\'s solution in every test (0: no limit). With 1.5 an answer may need half as many steps more than the solution. A step is one block run, as in the step counter of the editor.';
$string['stepfactorrange'] = 'Use 0 for no limit, or a number from 1.';
$string['strictinit'] = 'Strict initialization';
$string['strictinit_desc'] = 'A variable must get a value before it is used';
$string['strictinit_help'] = 'As in C, C++ and Java: reading a variable, an array element or a record field before it has a value stops the algorithm with an error (in the student\'s runs and in grading), and the generated C, C++, Java and C# code declares variables without a start value. Without this option a declared variable starts as 0, an empty text or false.';
$string['structure_array'] = 'array';
$string['structure_dowhile'] = 'Do loop';
$string['structure_for'] = 'For loop';
$string['structure_if'] = 'If';
$string['structure_matrix'] = 'matrix';
$string['structure_record'] = 'record';
$string['structure_while'] = 'While loop';
$string['structures'] = 'Required structures';
$string['structures_help'] = 'If the answer does not use every structure ticked here, it gets no marks, even when the tests pass.';
$string['studenteditor'] = 'Student editor';
$string['template'] = 'Starting template';
$string['test'] = 'Test';
$string['testerror'] = 'Test {$a}: stopped with an error';
$string['testfailed'] = 'Test {$a}: different output';
$string['testpassed'] = 'Test {$a}: passed';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Add tests and type their inputs, one value per line ("" for an empty value). A test can also call one of the functions of the algorithm: choose the function and type its arguments, for example 2, 3; the value it returns is compared. The expected outputs are computed from your solution when the question is saved. Each test has a weight (1 unless you change it): a test with weight 2 counts twice. Hidden tests are graded but students do not see their inputs and outputs.';
$string['testssummary'] = 'Tests passed: {$a->passed} of {$a->total}';
$string['tolerance'] = 'Tolerance for numbers';
$string['tolerance_help'] = 'Numbers in the output may differ from the expected ones by at most this much, for example 0.01. The rest of the line must be the same. 0 compares the numbers exactly.';
$string['tolerancenegative'] = 'The tolerance cannot be negative.';
$string['toolarge'] = 'The algorithm is too large: it may have at most {$a} blocks.';
$string['tracecell'] = '{$a->var}, run {$a->run}';
$string['tracecorrect'] = 'The correct table:';
$string['tracenone'] = 'No table: one value';
$string['traceprompt'] = 'Fill in the table: the value of each variable just before the marked block runs, in its first {$a} runs.';
$string['tracerows'] = 'Trace table rows';
$string['tracerows_help'] = '0 asks for one value (the fields below). A number from 1 to 12 asks for a table: a row for each of the first runs of the marked block and a column for each variable listed in Variables. Each cell is worth the same; numbers are compared as numbers (with the tolerance), text without the quotes.';
$string['tracerun'] = 'Run {$a}';
$string['tracevars'] = 'Variables (columns)';
$string['unlockall'] = 'Unlock all blocks';
$string['usetemplate'] = 'Students start from a separate template instead of an empty diagram';
$string['weight'] = 'Weight';

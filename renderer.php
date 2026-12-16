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
 * Algorithm question renderer.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_algorithm\local\tester;

/**
 * Renders the question text and the flowchart editor (or, when review is read-only, the runnable diagram).
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_algorithm_renderer extends qtype_renderer {
    /**
     * Generate the display of the question formulation and the response controls.
     *
     * @param question_attempt $qa the attempt
     * @param question_display_options $options display options
     * @return string HTML
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options) {
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $answer = (string) $qa->get_last_qt_var('answer', '');
        $containerid = $inputname . '_algorithm';

        $result = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        if ($question->is_trace()) {
            return $result . $this->trace_table($qa, $options, $answer);
        }
        if ($question->predict) {
            return $result . $this->prediction($qa, $options, $answer);
        }
        if ($question->findbug) {
            return $result . $this->find_bug($qa, $options, $answer);
        }
        if ($question->breakalg) {
            return $result . $this->break_algorithm($qa, $options, $answer);
        }
        // The editor is the answer field: a group with a legend for screen readers, described by the rules.
        $rulesid = $inputname . '_rules';
        $legend = get_string('answerlegend', 'qtype_algorithm');
        $answerhtml = html_writer::tag('legend', $legend, ['class' => 'sr-only visually-hidden']);
        if ($question->parsons && !$options->readonly) {
            $intro = get_string('parsonsintro', 'qtype_algorithm');
            $answerhtml .= html_writer::tag('p', $intro, ['class' => 'qtype_algorithm_parsons']);
        } else if ($question->gaps > 0 && !$options->readonly) {
            $intro = get_string('gapsintro', 'qtype_algorithm');
            $answerhtml .= html_writer::tag('p', $intro, ['class' => 'qtype_algorithm_parsons']);
        } else if (!$options->readonly && $question->has_locked_blocks()) {
            $intro = get_string('lockedintro', 'qtype_algorithm');
            $answerhtml .= html_writer::tag('p', $intro, ['class' => 'qtype_algorithm_parsons']);
        }
        $containerattrs = ['id' => $containerid, 'class' => 'qtype_algorithm_container'];
        if ($question->has_tests()) {
            $answerhtml .= $this->rules($question, $rulesid);
            $containerattrs['aria-describedby'] = $rulesid;
        }
        $answerhtml .= html_writer::empty_tag('input', [
            'type' => 'hidden', 'name' => $inputname, 'id' => $inputname, 'value' => $answer,
        ]);
        $answerhtml .= html_writer::tag('div', '', $containerattrs);
        $result .= html_writer::tag('fieldset', $answerhtml, ['class' => 'qtype_algorithm_answer']);

        if ($qa->get_state() == question_state::$invalid) {
            $result .= html_writer::nonempty_tag(
                'div',
                $question->get_validation_error(['answer' => $answer]),
                ['class' => 'validationerror']
            );
        }

        // Only the tests that are not hidden reach the browser.
        $tests = [];
        if ($question->has_tests() && $question->showtests) {
            foreach ($question->tests as $tc) {
                if (empty($tc['hidden'])) {
                    $test = ['inputs' => (string) $tc['inputs'], 'expected' => (string) ($tc['expected'] ?? '')];
                    if (!empty($tc['call'])) {
                        $test['call'] = (string) $tc['call'];
                    }
                    $tests[] = $test;
                }
            }
        }
        $tutor = null;
        if (!$options->readonly && $question->aihints && class_exists('\local_labtutor\local\tutor')) {
            $tutor = \local_labtutor\local\tutor::config($this->page->context, (int) $question->id);
            if ($tutor !== null) {
                $tutor['task'] = \core_text::substr(trim(html_to_text($question->questiontext, 0, false)), 0, 2000);
            }
        }
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'init', [
            $containerid, $inputname, (bool) $options->readonly, current_language(),
            get_string('noalgorithm', 'qtype_algorithm'),
            ['template' => $question->start_program($qa), 'tests' => $tests, 'check' => $question->check_options(),
                'codeConfig' => $question->code_config($this->page->context),
                'hidetools' => (bool) $question->hidetools, 'parsons' => (bool) $question->parsons,
                'gaps' => $question->gaps > 0, 'classwork' => $this->class_work($qa),
                'tutor' => $tutor, 'live' => $this->live_options($question, $options),
                'ordercheck' => $question->parsons && $question->ordercheck && !$options->readonly
                    ? ['usageid' => (int) $qa->get_usage_id(), 'slot' => (int) $qa->get_slot()] : null],
        ]);
        return $result;
    }

    /**
     * A trace table: the diagram with the asked block marked and a table to fill, a row for each run of the block and a
     * column for each variable. The cells are kept as JSON in a hidden field (see initTrace).
     *
     * @param question_attempt $qa the attempt
     * @param question_display_options $options display options
     * @param string $answer the rows so far (JSON)
     * @return string HTML
     */
    protected function trace_table(question_attempt $qa, question_display_options $options, string $answer): string {
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $containerid = $inputname . '_algorithm';
        $tableid = $inputname . '_trace';
        $cells = $question->trace_cells();
        $marks = null;
        if ($options->readonly && $options->correctness) {
            $marks = ['expected' => $cells['rows'], 'cells' => $question->trace_grade(['answer' => $answer])['cells']];
        }
        $html = html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype_algorithm_container']);
        $html .= html_writer::tag('p', get_string('traceprompt', 'qtype_algorithm', $question->tracerows), ['class' => 'mt-2']);
        $html .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $inputname, 'id' => $inputname,
            'value' => $answer]);
        $html .= html_writer::tag('div', '', ['id' => $tableid, 'class' => 'qtype_algorithm_trace']);
        if ($qa->get_state() == question_state::$invalid) {
            $html .= html_writer::nonempty_tag(
                'div',
                $question->get_validation_error(['answer' => $answer]),
                ['class' => 'validationerror']
            );
        }
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'initPredict', [
            $containerid, (bool) $options->readonly, current_language(), $question->solution, $question->predictblock,
            $question->code_config($this->page->context),
        ]);
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'initTrace', [
            $tableid, $inputname, (bool) $options->readonly, $question->trace_variables(),
            max(1, count($cells['rows'])), $marks,
        ]);
        return html_writer::tag('fieldset', html_writer::tag('legend', get_string('answerlegend', 'qtype_algorithm'), [
            'class' => 'sr-only visually-hidden']) . $html, ['class' => 'qtype_algorithm_answer']);
    }

    /**
     * A prediction question: the diagram with the asked block marked and the field for the value.
     *
     * @param question_attempt $qa the attempt
     * @param question_display_options $options display options
     * @param string $answer the value typed so far
     * @return string HTML
     */
    protected function prediction(question_attempt $qa, question_display_options $options, string $answer): string {
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $containerid = $inputname . '_algorithm';
        $label = get_string($question->predictnth === 0 ? 'predictpromptlast' : 'predictprompt', 'qtype_algorithm', (object) [
            'var' => s($question->predictvar), 'nth' => $question->predictnth,
        ]);
        $attrs = ['type' => 'text', 'name' => $inputname, 'id' => $inputname, 'value' => $answer, 'size' => 24,
            'class' => 'form-control d-inline-block w-auto', 'maxlength' => qtype_algorithm_question::MAX_PREDICT_LENGTH,
            'autocomplete' => 'off'];
        if ($options->readonly) {
            $attrs['readonly'] = 'readonly';
        }
        $html = html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype_algorithm_container']);
        $html .= html_writer::tag('label', $label, ['for' => $inputname, 'class' => 'mt-2 d-block']);
        $html .= html_writer::empty_tag('input', $attrs);
        if ($qa->get_state() == question_state::$invalid) {
            $html .= html_writer::nonempty_tag(
                'div',
                $question->get_validation_error(['answer' => $answer]),
                ['class' => 'validationerror']
            );
        }
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'initPredict', [
            $containerid, (bool) $options->readonly, current_language(), $question->solution, $question->predictblock,
            $question->code_config($this->page->context),
        ]);
        return html_writer::tag('fieldset', html_writer::tag('legend', get_string('answerlegend', 'qtype_algorithm'), [
            'class' => 'sr-only visually-hidden']) . $html, ['class' => 'qtype_algorithm_answer']);
    }

    /**
     * A find-the-bug question: the algorithm with the bug (it can be run), the tests it should pass, the choice of the
     * block and the fields of the fix.
     *
     * @param question_attempt $qa the attempt
     * @param question_display_options $options display options
     * @param string $answer the chosen block so far
     * @return string HTML
     */
    protected function find_bug(question_attempt $qa, question_display_options $options, string $answer): string {
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $fixname = $qa->get_qt_field_name('fix');
        $fix = (string) $qa->get_last_qt_var('fix', '');
        $containerid = $inputname . '_algorithm';
        $choiceid = $inputname . '_choice';
        $html = html_writer::tag('legend', get_string('answerlegend', 'qtype_algorithm'), ['class' => 'sr-only visually-hidden']);
        $html .= html_writer::tag('p', get_string($question->bugfix ? 'findbugintrofix' : 'findbugintro', 'qtype_algorithm'));
        $html .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $inputname, 'id' => $inputname,
            'value' => $answer]);
        $html .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => $fixname, 'id' => $fixname, 'value' => $fix]);
        $html .= html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype_algorithm_container']);
        $html .= $this->visible_tests($question);
        $html .= html_writer::tag('div', '', ['id' => $choiceid, 'class' => 'qtype_algorithm_bugchoice']);
        if ($qa->get_state() == question_state::$invalid) {
            $html .= html_writer::nonempty_tag(
                'div',
                $question->get_validation_error(['answer' => $answer, 'fix' => $fix]),
                ['class' => 'validationerror']
            );
        }
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'initFindbug', [
            $containerid, $inputname, $fixname, $choiceid, (bool) $options->readonly, current_language(),
            $question->buggy_program(), (bool) $question->bugfix, $question->code_config($this->page->context),
        ]);
        return html_writer::tag('fieldset', $html, ['class' => 'qtype_algorithm_answer']);
    }

    /**
     * The tests a find-the-bug question shows: inputs and the output the algorithm should give.
     *
     * @param qtype_algorithm_question $question the question
     * @return string HTML, '' when the tests are not shown
     */
    protected function visible_tests(qtype_algorithm_question $question): string {
        if (!$question->showtests) {
            return '';
        }
        $table = new html_table();
        $table->attributes['class'] = 'generaltable qtype_algorithm_results w-auto mt-2';
        $table->caption = get_string('findbugtests', 'qtype_algorithm');
        $table->head = [get_string('test', 'qtype_algorithm'), get_string('inputs', 'qtype_algorithm'),
            get_string('expected', 'qtype_algorithm')];
        $pre = fn($text) => html_writer::tag('pre', s($text), ['class' => 'mb-0']);
        foreach (array_values($question->tests) as $i => $tc) {
            if (empty($tc['hidden'])) {
                $inputs = tester::call_text($tc) ?? implode(', ', tester::parse_inputs($tc['inputs'] ?? ''));
                $table->data[] = [$i + 1, $pre($inputs), $pre((string) ($tc['expected'] ?? ''))];
            }
        }
        return $table->data ? html_writer::table($table) : '';
    }

    /**
     * The class view of this question for the teacher (the answers of the students as small diagrams), when the
     * question is shown in a quiz to someone who may see its reports.
     *
     * @param question_attempt $qa
     * @return array|null cmid and slot for qtype_algorithm_get_class_answers, or null
     */
    protected function class_work(question_attempt $qa): ?array {
        $cm = $this->page->cm;
        if (!$cm || $cm->modname !== 'quiz' || !$qa->get_slot()) {
            return null;
        }
        if (!has_capability('mod/quiz:viewreports', context_module::instance($cm->id))) {
            return null;
        }
        return ['cmid' => (int) $cm->id, 'slot' => (int) $qa->get_slot()];
    }

    /**
     * Follow the teacher (filter_algorithm 2.21 or later): the teacher of the course broadcasts the algorithm of the
     * question, the other users who attempt it may follow. Null when the filter is missing or the question is only shown.
     *
     * @param qtype_algorithm_question $question the question
     * @param question_display_options $options display options
     * @return array|null contextid, workkey, broadcast, follow and whether a student may copy the algorithm
     */
    protected function live_options(qtype_algorithm_question $question, question_display_options $options): ?array {
        if ($options->readonly || !isloggedin() || isguestuser() || !get_capability_info('filter/algorithm:broadcast')) {
            return null;
        }
        $context = $this->page->context;
        if (!$context->get_course_context(false)) {
            return null;
        }
        $broadcast = has_capability('filter/algorithm:broadcast', $context);
        return ['contextid' => (int) $context->id, 'workkey' => 'q' . (int) $question->id, 'broadcast' => $broadcast,
            'follow' => !$broadcast, 'copy' => !$question->parsons && $question->gaps == 0];
    }

    /**
     * How the algorithm is checked: what is compared and which structures it must use.
     *
     * @param qtype_algorithm_question $question the question
     * @param string $id id of the list
     * @return string HTML
     */
    protected function rules(qtype_algorithm_question $question, string $id = ''): string {
        $items = [get_string($question->numbers ? ($question->afterinput ? 'rule_numbersafter' : 'rule_numbers') :
            ($question->afterinput ? 'rule_textafter' : 'rule_text'), 'qtype_algorithm')];
        foreach (['ignorecase', 'ignorespaces'] as $option) {
            if ($question->$option) {
                $items[] = get_string('rule_' . $option, 'qtype_algorithm');
            }
        }
        if ($question->tolerance > 0) {
            $items[] = get_string('rule_tolerance', 'qtype_algorithm', format_float($question->tolerance, -1));
        }
        if ($question->structures) {
            $names = array_map(fn($s) => get_string('structure_' . $s, 'qtype_algorithm'), $question->structures);
            $items[] = get_string('rule_structures', 'qtype_algorithm', implode(', ', $names));
        }
        if ($question->stepfactor > 0) {
            $items[] = get_string('rule_stepfactor', 'qtype_algorithm', format_float($question->stepfactor, -1));
        }
        if ($question->maxgrowth !== '') {
            $name = get_string('growth_' . $question->maxgrowth, 'qtype_algorithm');
            $items[] = get_string('rule_maxgrowth', 'qtype_algorithm', $name);
        }
        if ($question->maxblocks > 0) {
            $items[] = get_string('rule_maxblocks', 'qtype_algorithm', $question->maxblocks);
        }
        if ($question->strictinit) {
            $items[] = get_string('rule_strictinit', 'qtype_algorithm');
        }
        $hasai = \tiny_algorithm\local\ai_hint::available($this->page->context)
            || (class_exists('\local_labtutor\local\tutor')
                && \local_labtutor\local\tutor::available($this->page->context, (int) $question->id));
        if ($question->aihints && $hasai) {
            $items[] = get_string('rule_aihints', 'qtype_algorithm');
        }
        return html_writer::alist($items, ['class' => 'qtype_algorithm_rules'] + ($id === '' ? [] : ['id' => $id]));
    }

    /**
     * Result of every test for the response (hidden tests show only whether they passed).
     *
     * @param question_attempt $qa the attempt
     * @return string HTML
     */
    public function specific_feedback(question_attempt $qa) {
        $question = $qa->get_question();
        if ($question->findbug) {
            return $this->find_bug_feedback($question, $qa->get_last_qt_data());
        }
        if ($question->breakalg) {
            return $this->break_algorithm_feedback($question, $qa->get_last_qt_data());
        }
        if (!$question->has_tests()) {
            return '';
        }
        $response = $qa->get_last_qt_data();
        if (!$question->is_gradable_response($response)) {
            return '';
        }
        $out = '';
        $missing = $question->missing_structures($response);
        if ($missing) {
            $names = array_map(fn($s) => get_string('structure_' . $s, 'qtype_algorithm'), $missing);
            $out .= html_writer::div(
                get_string('missingstructures', 'qtype_algorithm', implode(', ', $names)),
                'alert alert-warning'
            );
        }
        if ($question->locked_changed($response)) {
            $out .= html_writer::div(get_string('lockedchanged', 'qtype_algorithm'), 'alert alert-warning');
        }
        $problems = $question->efficiency_problems($response);
        if ($problems) {
            $lines = [];
            foreach ($problems as $p) {
                $a = (object) $p['a'];
                if ($p['problem'] === 'growth') {
                    $a->growth = get_string('growth_' . $a->growth, 'qtype_algorithm');
                    $a->max = get_string('growth_' . $a->max, 'qtype_algorithm');
                }
                $lines[] = get_string('efficiency_' . $p['problem'], 'qtype_algorithm', $a);
            }
            if ($question->efficiencypenalty > 0) {
                $lines[] = get_string('efficiencypenaltyapplied', 'qtype_algorithm', $question->efficiencypenalty);
            }
            $list = html_writer::alist($lines, ['class' => 'mb-0']);
            $out .= html_writer::div($list, 'alert alert-warning qtype_algorithm_efficiency');
        }
        $results = $question->test_results($response);
        $table = new html_table();
        $table->attributes['class'] = 'generaltable qtype_algorithm_results';
        $table->head = [get_string('test', 'qtype_algorithm'), get_string('inputs', 'qtype_algorithm'),
            get_string('expected', 'qtype_algorithm'), get_string('got', 'qtype_algorithm'), ''];
        // A weight column only when the teacher gave the tests different weights.
        $weights = array_map([qtype_algorithm_question::class, 'test_weight'], $question->tests);
        $weighted = count(array_unique($weights)) > 1;
        if ($weighted) {
            $table->head[] = get_string('weight', 'qtype_algorithm');
        }
        $pre = fn($text) => html_writer::tag('pre', s($text), ['class' => 'mb-0']);
        foreach ($question->tests as $i => $tc) {
            $r = $results[$i] ?? ['pass' => false, 'actual' => '', 'error' => null];
            $mark = $r['pass'] ? $this->output->pix_icon('i/valid', get_string('passed', 'qtype_algorithm')) :
                $this->output->pix_icon('i/invalid', get_string('failed', 'qtype_algorithm'));
            if (!empty($tc['hidden'])) {
                $cells = [$i + 1, html_writer::span(get_string('hiddentest', 'qtype_algorithm'), 'text-muted'), '', '', $mark];
            } else {
                $got = $pre($r['actual']);
                if ($r['error']) {
                    $got .= html_writer::div(s($r['error']), 'text-danger');
                }
                $call = tester::call_text($tc);
                $inputs = $call ?? implode(', ', tester::parse_inputs($tc['inputs']));
                $cells = [$i + 1, $pre($inputs), $pre($tc['expected'] ?? ''), $got, $mark];
            }
            if ($weighted) {
                $cells[] = format_float($weights[$i], -1);
            }
            $row = new html_table_row($cells);
            $row->attributes['class'] = $r['pass'] ? 'qtype_algorithm_pass' : 'qtype_algorithm_fail';
            $table->data[] = $row;
        }
        $passed = count(array_filter($results, fn($r) => $r['pass']));
        $out .= html_writer::div(get_string(
            'testssummary',
            'qtype_algorithm',
            (object) ['passed' => $passed, 'total' => count($question->tests)]
        ), 'mb-2');
        return $out . html_writer::table($table);
    }

    /**
     * The teacher's solution as a runnable diagram.
     *
     * @param question_attempt $qa the attempt
     * @return string HTML
     */
    public function correct_response(question_attempt $qa) {
        $question = $qa->get_question();
        if ($question->findbug) {
            return $this->find_bug_answer($qa);
        }
        if ($question->breakalg) {
            return $this->break_algorithm_answer($qa);
        }
        if ($question->is_trace()) {
            $rows = $question->trace_cells()['rows'];
            if (!$rows) {
                return '';
            }
            $table = new html_table();
            $table->attributes['class'] = 'generaltable qtype_algorithm_trace_correct';
            $table->head = array_merge([''], array_map('s', $question->trace_variables()));
            foreach ($rows as $i => $row) {
                $table->data[] = array_merge([get_string('tracerun', 'qtype_algorithm', $i + 1)], array_map('s', $row));
            }
            return html_writer::div(get_string('tracecorrect', 'qtype_algorithm'), 'mb-1') . html_writer::table($table);
        }
        if ($question->predict) {
            $value = $question->predict_value()['value'];
            return $value === null ? '' : get_string('predictcorrect', 'qtype_algorithm', s($value));
        }
        if (!$question->get_correct_response()) {
            return '';
        }
        $id = $qa->get_qt_field_name('solution');
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'showSolution', [$id, $question->solution,
            current_language(), $question->code_config($this->page->context)]);
        return html_writer::div(get_string('correctsolution', 'qtype_algorithm'), 'mb-1') .
            html_writer::div('', 'qtype_algorithm_container', ['id' => $id]);
    }

    /**
     * Whether the student chose the block with the bug and whether the fix passes the tests.
     *
     * @param qtype_algorithm_question $question the question
     * @param array $response the response
     * @return string HTML
     */
    protected function find_bug_feedback(qtype_algorithm_question $question, array $response): string {
        if (!$question->is_gradable_response($response)) {
            return '';
        }
        $result = $question->findbug_result($response);
        $lines = [get_string($result['block'] ? 'findbugright' : 'findbugwrong', 'qtype_algorithm')];
        if ($result['fix'] !== null) {
            $lines[] = get_string($result['fix'] ? 'findbugfixright' : 'findbugfixwrong', 'qtype_algorithm');
        }
        return html_writer::alist($lines, ['class' => 'mb-0']);
    }

    /**
     * The block with the bug, marked in the diagram, and the text it had in the solution.
     *
     * @param question_attempt $qa the attempt
     * @return string HTML
     */
    protected function find_bug_answer(question_attempt $qa): string {
        $question = $qa->get_question();
        $solution = qtype_algorithm_question::decode_answer($question->solution);
        $block = $solution ? \qtype_algorithm\local\findbug::block($solution, $question->bugblock) : null;
        if (!$block) {
            return '';
        }
        $id = $qa->get_qt_field_name('bug');
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'showBug', [$id, $question->buggy_program(),
            $question->bugblock, current_language(), $question->code_config($this->page->context)]);
        $a = (object) ['wrong' => s($question->bugtext), 'right' => s((string) ($block[$question->bugfield] ?? ''))];
        return html_writer::div(get_string('findbugcorrect', 'qtype_algorithm', $a), 'mb-1') .
            html_writer::div('', 'qtype_algorithm_container', ['id' => $id]);
    }

    /**
     * Break-the-algorithm (counterexample) question: runnable buggy algorithm and a textarea for counterexample inputs.
     *
     * @param question_attempt $qa the attempt
     * @param question_display_options $options display options
     * @param string $answer last submitted inputs
     * @return string HTML
     */
    protected function break_algorithm(question_attempt $qa, question_display_options $options, string $answer): string {
        $question = $qa->get_question();
        $inputname = $qa->get_qt_field_name('answer');
        $containerid = $inputname . '_algorithm';
        $html = html_writer::tag('legend', get_string('answerlegend', 'qtype_algorithm'), ['class' => 'sr-only visually-hidden']);
        $html .= html_writer::tag('p', get_string('breakalgintro', 'qtype_algorithm'));
        $html .= html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype_algorithm_container']);
        $attrs = ['name' => $inputname, 'id' => $inputname, 'rows' => 4, 'class' => 'form-control mt-1 w-auto', 'cols' => 40];
        if ($options->readonly) {
            $attrs['readonly'] = 'readonly';
        }
        $html .= html_writer::tag(
            'label',
            get_string('breakalginputlabel', 'qtype_algorithm'),
            ['for' => $inputname, 'class' => 'mt-2 d-block font-weight-bold fw-bold']
        );
        $html .= html_writer::tag('textarea', s($answer), $attrs);
        if ($qa->get_state() == question_state::$invalid) {
            $html .= html_writer::nonempty_tag(
                'div',
                $question->get_validation_error(['answer' => $answer]),
                ['class' => 'validationerror']
            );
        }
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'showSolution', [
            $containerid, $question->buggy_program(), current_language(), $question->code_config($this->page->context),
        ]);
        return html_writer::tag('fieldset', $html, ['class' => 'qtype_algorithm_answer']);
    }

    /**
     * Feedback for a break-the-algorithm response: whether the input broke the buggy algorithm.
     *
     * @param qtype_algorithm_question $question the question
     * @param array $response the response
     * @return string HTML
     */
    protected function break_algorithm_feedback(qtype_algorithm_question $question, array $response): string {
        if (!$question->is_gradable_response($response)) {
            return '';
        }
        $res = $question->breakalg_result($response);
        if ($res['status'] === 'invalid') {
            return html_writer::div(
                get_string('breakalginvalid', 'qtype_algorithm', s((string) $res['solutionerror'])),
                'alert alert-warning mb-0'
            );
        }
        if ($res['status'] === 'same') {
            return html_writer::div(
                get_string('breakalgsame', 'qtype_algorithm', s(trim($res['expected']))),
                'alert alert-info mb-0'
            );
        }
        if ($res['error'] !== null) {
            return html_writer::div(
                get_string('breakalgrighterr', 'qtype_algorithm', s($res['error'])),
                'alert alert-success mb-0'
            );
        }
        $a = (object) ['expected' => s(trim($res['expected'])), 'actual' => s(trim($res['actual']))];
        return html_writer::div(get_string('breakalgright', 'qtype_algorithm', $a), 'alert alert-success mb-0');
    }

    /**
     * Example counterexample (if any test detects the bug) and the teacher's correct solution.
     *
     * @param question_attempt $qa the attempt
     * @return string HTML
     */
    protected function break_algorithm_answer(question_attempt $qa): string {
        $question = $qa->get_question();
        $example = $question->breakalg_example();
        $out = '';
        if ($example !== null) {
            $out .= html_writer::div(get_string('breakalgexample', 'qtype_algorithm'), 'mb-1') .
                html_writer::tag('pre', s($example), ['class' => 'mb-2']);
        }
        return $out . $this->find_bug_answer($qa);
    }
}

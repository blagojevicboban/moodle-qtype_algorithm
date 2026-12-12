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
        if ($question->predict) {
            return $result . $this->prediction($qa, $options, $answer);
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
        $this->page->requires->js_call_amd('qtype_algorithm/attempt', 'init', [
            $containerid, $inputname, (bool) $options->readonly, current_language(),
            get_string('noalgorithm', 'qtype_algorithm'),
            ['template' => $question->start_program($qa), 'tests' => $tests, 'check' => $question->check_options(),
                'codeConfig' => $question->code_config($this->page->context),
                'hidetools' => (bool) $question->hidetools, 'parsons' => (bool) $question->parsons,
                'gaps' => $question->gaps > 0, 'classwork' => $this->class_work($qa),
                'ordercheck' => $question->parsons && $question->ordercheck && !$options->readonly
                    ? ['usageid' => (int) $qa->get_usage_id(), 'slot' => (int) $qa->get_slot()] : null],
        ]);
        return $result;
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
        if ($question->aihints && \tiny_algorithm\local\ai_hint::available($this->page->context)) {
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
}

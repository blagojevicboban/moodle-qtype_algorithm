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
 * Test helpers for the Algorithm question type.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Test helper class for qtype_algorithm.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_algorithm_test_helper extends question_test_helper {
    /**
     * List of available test question templates.
     *
     * @return string[]
     */
    public function get_test_questions(): array {
        return ['sumtwo'];
    }

    /**
     * Sample solution JSON that reads two integers and outputs their sum.
     *
     * @return string
     */
    private static function sumtwo_solution(): string {
        return json_encode([
            'functions' => [[
                'name' => 'Main',
                'params' => [],
                'returnType' => '',
                'body' => [
                    ['id' => 'b1', 'type' => 'declare', 'name' => 'a', 'varType' => 'Integer'],
                    ['id' => 'b2', 'type' => 'declare', 'name' => 'b', 'varType' => 'Integer'],
                    ['id' => 'b3', 'type' => 'input', 'target' => 'a'],
                    ['id' => 'b4', 'type' => 'input', 'target' => 'b'],
                    ['id' => 'b5', 'type' => 'output', 'expr' => 'a + b'],
                ],
            ]],
        ]);
    }

    /**
     * Form data for creating a sample auto-graded Algorithm question.
     *
     * @return stdClass
     */
    public function get_algorithm_question_form_data_sumtwo(): stdClass {
        $fromform = new stdClass();
        $fromform->name = 'Sum of two numbers';
        $fromform->questiontext = [
            'text' => 'Draw a flowchart that reads two integers and outputs their sum.',
            'format' => FORMAT_HTML,
        ];
        $fromform->defaultmark = 1.0;
        $fromform->generalfeedback = ['text' => '', 'format' => FORMAT_HTML];
        $fromform->solution = self::sumtwo_solution();
        $fromform->template = '';
        $fromform->tests = "2\n3\n===\n5\n---\n10\n-4\n===\n6";
        $fromform->afterinput = 1;
        $fromform->numbers = 0;
        $fromform->structures = '';
        $fromform->showtests = 1;
        $fromform->grademethod = 'partial';
        $fromform->ignorecase = 0;
        $fromform->ignorespaces = 1;
        $fromform->tolerance = '0.001';
        $fromform->hidetools = 0;
        $fromform->parsons = 0;
        $fromform->distractors = 0;
        $fromform->gaps = 0;
        $fromform->ordercheck = 0;
        $fromform->strictinit = 0;
        $fromform->stepfactor = 0;
        $fromform->maxgrowth = '';
        $fromform->maxblocks = 0;
        $fromform->efficiencypenalty = 0;
        $fromform->aihints = 0;
        $fromform->predict = 0;
        $fromform->predictblock = '';
        $fromform->predictvar = '';
        $fromform->predictnth = 1;
        $fromform->predictinputs = '';
        $fromform->tracevars = '';
        $fromform->tracerows = 0;
        $fromform->findbug = 0;
        $fromform->bugblock = '';
        $fromform->bugfield = '';
        $fromform->bugtext = '';
        $fromform->bugfix = 0;
        $fromform->breakalg = 0;
        $fromform->paramsets = '';
        return $fromform;
    }
}

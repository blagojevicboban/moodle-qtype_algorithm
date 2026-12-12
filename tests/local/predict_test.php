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

namespace qtype_algorithm\local;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/type/algorithm/question.php');

/**
 * Unit tests of prediction questions: the value before a block and the comparison of the typed value.
 *
 * @package    qtype_algorithm
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\local\tester
 * @covers     \qtype_algorithm\local\interpreter
 */
final class predict_test extends \advanced_testcase {
    /**
     * The sum of 1 to 4, with the output block last.
     *
     * @return array model
     */
    protected static function program(): array {
        return ['version' => 1, 'name' => 'Program', 'functions' => [['name' => 'Main', 'params' => [], 'returnType' => null,
            'body' => [
                ['id' => 'b1', 'type' => 'declare', 'name' => 's', 'varType' => 'Integer', 'size' => ''],
                ['id' => 'b2', 'type' => 'declare', 'name' => 'i', 'varType' => 'Integer', 'size' => ''],
                ['id' => 'b3', 'type' => 'assign', 'target' => 's', 'expr' => '0'],
                ['id' => 'b4', 'type' => 'for', 'variable' => 'i', 'start' => '1', 'end' => '4', 'step' => '1', 'body' => [
                    ['id' => 'b5', 'type' => 'assign', 'target' => 's', 'expr' => 's + i'],
                ]],
                ['id' => 'b6', 'type' => 'output', 'expr' => 's', 'newline' => true],
            ]]]];
    }

    public function test_value_before_a_block(): void {
        $program = self::program();
        $this->assertSame(['value' => '10', 'error' => null], tester::value_before($program, '', 'b6', 's', 1));
        $this->assertSame('3', tester::value_before($program, '', 'b5', 's', 3)['value']);
        $this->assertSame('6', tester::value_before($program, '', 'b5', 'S', 0)['value']);
        $this->assertNull(tester::value_before($program, '', 'b5', 's', 9)['value']);
        $this->assertNull(tester::value_before($program, '', 'b6', 'missing', 1)['value']);
    }

    public function test_same_value(): void {
        $this->assertTrue(tester::same_value('10', ' 10 '));
        $this->assertTrue(tester::same_value('2.5', '2.50'));
        $this->assertFalse(tester::same_value('10', '11'));
        $this->assertTrue(tester::same_value('10', '10.2', ['tolerance' => 0.5]));
        $this->assertTrue(tester::same_value('abc', '"abc"'));
        $this->assertFalse(tester::same_value('abc', 'ABC'));
        $this->assertTrue(tester::same_value('abc', 'ABC', ['ignorecase' => true]));
        $this->assertTrue(tester::same_value('[1, 2, 3]', '[1,2, 3]'));
        $this->assertFalse(tester::same_value('10', ''));
    }

    public function test_question_grades_the_typed_value(): void {
        $question = new \qtype_algorithm_question();
        $question->predict = true;
        $question->solution = base64_encode(json_encode(self::program()));
        $question->predictblock = 'b6';
        $question->predictvar = 's';
        $question->predictnth = 1;
        $this->assertFalse($question->has_tests());
        $this->assertSame(['answer' => '10'], $question->get_correct_response());
        $this->assertFalse($question->is_complete_response(['answer' => ' ']));
        $this->assertTrue($question->is_complete_response(['answer' => '10']));
        $this->assertEquals(1, $question->grade_response(['answer' => '10'])[0]);
        $this->assertEquals(0, $question->grade_response(['answer' => '9'])[0]);
        $this->assertSame('10', $question->summarise_response(['answer' => '10']));
        $this->assertTrue($question->is_too_large(['answer' => str_repeat('1', 201)]));
    }
}

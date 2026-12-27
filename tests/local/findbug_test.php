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
 * Unit tests of find-the-bug questions: the algorithm with the bug, the chosen block and the fix.
 *
 * @package    qtype_algorithm
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\local\findbug
 * @covers     \qtype_algorithm_question
 */
final class findbug_test extends \advanced_testcase {
    /**
     * The sum of 1 to n.
     *
     * @return array model
     */
    protected static function program(): array {
        return ['version' => 1, 'name' => 'Program', 'functions' => [['name' => 'Main', 'params' => [], 'returnType' => null,
            'body' => [
                ['id' => 'b1', 'type' => 'declare', 'name' => 's, i, n', 'varType' => 'Integer', 'size' => ''],
                ['id' => 'b2', 'type' => 'input', 'target' => 'n'],
                ['id' => 'b3', 'type' => 'assign', 'target' => 's', 'expr' => '0'],
                ['id' => 'b4', 'type' => 'for', 'variable' => 'i', 'start' => '1', 'end' => 'n', 'step' => '1', 'body' => [
                    ['id' => 'b5', 'type' => 'assign', 'target' => 's', 'expr' => 's + i'],
                ]],
                ['id' => 'b6', 'type' => 'output', 'expr' => 's', 'newline' => true],
            ]]]];
    }

    /**
     * A find-the-bug question: the end of the loop is n - 1.
     *
     * @param bool $fix the student also types the fix
     * @return \qtype_algorithm_question
     */
    protected static function question(bool $fix): \qtype_algorithm_question {
        $question = new \qtype_algorithm_question();
        $question->findbug = true;
        $question->bugfix = $fix;
        $question->solution = base64_encode(json_encode(self::program()));
        $question->bugblock = 'b4';
        $question->bugfield = 'end';
        $question->bugtext = 'n - 1';
        $question->tests = [['inputs' => '4', 'expected' => '10'], ['inputs' => '1', 'expected' => '1']];
        return $question;
    }

    public function test_fields_of_a_nested_block_change(): void {
        $model = findbug::with_fields(self::program(), 'b5', ['expr' => 's - i', 'target' => 'x']);
        $this->assertSame('s - i', $model['functions'][0]['body'][3]['body'][0]['expr']);
        $this->assertSame('s', $model['functions'][0]['body'][3]['body'][0]['target']);
        $this->assertNull(findbug::with_fields(self::program(), 'nothing', ['expr' => '1']));
        $this->assertSame('b5', findbug::block(self::program(), 'b5')['id']);
        $this->assertSame(['start' => '1', 'end' => 'n', 'step' => '1'], findbug::fields_of(findbug::block(self::program(), 'b4')));
        $this->assertSame(['end' => 'n'], findbug::decode_fix('{"end": "n", "variable": "k"}'));
        $this->assertSame([], findbug::decode_fix('not json'));
    }

    public function test_the_student_sees_the_bug_not_the_solution(): void {
        $question = self::question(false);
        $buggy = $question->buggy_model();
        $this->assertSame('n - 1', $buggy['functions'][0]['body'][3]['end']);
        $this->assertStringNotContainsString('"end":"n"', base64_decode($question->buggy_program()));
        $results = tester::run_tests($buggy, $question->tests);
        $this->assertFalse($results[0]['pass']);
    }

    public function test_the_block_alone_gives_the_mark(): void {
        $question = self::question(false);
        $this->assertFalse($question->has_tests());
        $this->assertFalse($question->is_complete_response(['answer' => '']));
        $this->assertFalse($question->is_complete_response(['answer' => 'nothing']));
        $this->assertTrue($question->is_complete_response(['answer' => 'b5']));
        $this->assertEquals(1, $question->grade_response(['answer' => 'b4'])[0]);
        $this->assertEquals(0, $question->grade_response(['answer' => 'b5'])[0]);
        $this->assertSame('b4', $question->get_correct_response()['answer']);
    }

    public function test_the_fix_is_checked_by_the_tests(): void {
        $this->resetAfterTest();
        $question = self::question(true);
        $this->assertEquals(1, $question->grade_response(['answer' => 'b4', 'fix' => '{"start":"1","end":"n","step":"1"}'])[0]);
        // Another fix that passes the tests is right too.
        $this->assertEquals(1, $question->grade_response(['answer' => 'b4', 'fix' => '{"end":"n - 1 + 1"}'])[0]);
        $this->assertEquals(0.5, $question->grade_response(['answer' => 'b4', 'fix' => '{"end":"n + 1"}'])[0]);
        $this->assertEquals(0.5, $question->grade_response(['answer' => 'b4'])[0]);
        $this->assertEquals(0, $question->grade_response(['answer' => 'b5', 'fix' => '{"expr":"s + i"}'])[0]);
        $this->assertStringContainsString('end: n', $question->summarise_response(['answer' => 'b4', 'fix' => '{"end":"n"}']));
    }

    public function test_structural_mutations_swap_and_remove(): void {
        $model = [
            'functions' => [[
                'name' => 'Main',
                'params' => [],
                'returnType' => '',
                'body' => [
                    [
                        'id' => 'b1',
                        'type' => 'if',
                        'cond' => 'x > 0',
                        'then' => [['id' => 'b2', 'type' => 'output', 'expr' => '"pos"']],
                        'else' => [['id' => 'b3', 'type' => 'output', 'expr' => '"neg"']],
                    ],
                ],
            ]],
        ];
        $swapped = findbug::with_fields($model, 'b1', [findbug::SWAP_BRANCHES_FIELD => 'else / then']);
        $this->assertSame('"neg"', $swapped['functions'][0]['body'][0]['then'][0]['expr']);
        $this->assertSame('"pos"', $swapped['functions'][0]['body'][0]['else'][0]['expr']);

        $removed = findbug::with_fields($model, 'b2', [findbug::REMOVE_BLOCK_FIELD => '(removed)']);
        $this->assertCount(0, $removed['functions'][0]['body'][0]['then']);
    }
}

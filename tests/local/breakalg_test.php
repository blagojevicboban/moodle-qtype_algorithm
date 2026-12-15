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

/**
 * Tests for Break-the-algorithm (counterexample) evaluation.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\local\breakalg
 */
final class breakalg_test extends \basic_testcase {
    /**
     * Build a simple program that reads x and outputs "yes" when x >= 10, else "no".
     *
     * @param string $cond condition of the If block
     * @return array
     */
    private static function threshold_program(string $cond): array {
        return [
            'version' => 1,
            'functions' => [[
                'name' => 'Main',
                'params' => [],
                'returnType' => '',
                'body' => [
                    ['id' => 'b1', 'type' => 'declare', 'name' => 'x', 'varType' => 'Integer', 'size' => ''],
                    ['id' => 'b2', 'type' => 'input', 'target' => 'x'],
                    [
                        'id' => 'b3',
                        'type' => 'if',
                        'cond' => $cond,
                        'then' => [['id' => 'b4', 'type' => 'output', 'expr' => '"yes"', 'newline' => true]],
                        'else' => [['id' => 'b5', 'type' => 'output', 'expr' => '"no"', 'newline' => true]],
                    ],
                ],
            ]],
        ];
    }

    /**
     * A boundary input (10) separates x >= 10 from x > 10, while 5 gives the same output.
     */
    public function test_counterexample_detection(): void {
        $sol = self::threshold_program('x >= 10');
        $bug = self::threshold_program('x > 10');

        $same = breakalg::evaluate($sol, $bug, "5\n");
        $this->assertFalse($same['valid']);
        $this->assertSame('same', $same['status']);
        $this->assertSame('no', trim($same['expected']));

        $hit = breakalg::evaluate($sol, $bug, "10\n");
        $this->assertTrue($hit['valid']);
        $this->assertSame('counterexample', $hit['status']);
        $this->assertSame('yes', trim($hit['expected']));
        $this->assertSame('no', trim($hit['actual']));
        $this->assertNull($hit['error']);

        $bad = breakalg::evaluate($sol, $bug, "notanumber\n");
        $this->assertFalse($bad['valid']);
        $this->assertSame('invalid', $bad['status']);
        $this->assertNotNull($bad['solutionerror']);

        $empty = breakalg::evaluate($sol, $bug, "   \n");
        $this->assertFalse($empty['valid']);
        $this->assertSame('empty', $empty['status']);
    }

    /**
     * An input that causes a runtime error in the buggy algorithm (but not in the solution) is a valid counterexample.
     */
    public function test_counterexample_runtime_error(): void {
        $sol = [
            'version' => 1,
            'functions' => [[
                'name' => 'Main',
                'params' => [],
                'returnType' => '',
                'body' => [
                    ['id' => 'b1', 'type' => 'declare', 'name' => 'x', 'varType' => 'Integer', 'size' => ''],
                    ['id' => 'b2', 'type' => 'input', 'target' => 'x'],
                    ['id' => 'b3', 'type' => 'output', 'expr' => '10 / (x + 1)', 'newline' => true],
                ],
            ]],
        ];
        $bug = findbug::with_fields($sol, 'b3', ['expr' => '10 / x']);
        $hit = breakalg::evaluate($sol, $bug, "0\n");
        $this->assertTrue($hit['valid']);
        $this->assertSame('counterexample', $hit['status']);
        $this->assertNotNull($hit['error']);
    }
}

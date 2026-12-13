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
 * Unit tests of trace tables: the variables of a text, the rows of the solution, grading cell by cell.
 *
 * @package    qtype_algorithm
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\local\trace
 */
final class trace_test extends \advanced_testcase {
    /**
     * Read n, s = 0, for i = 1 to n: s = s + i (block "ad"), write s.
     *
     * @return array
     */
    protected static function solution(): array {
        return ['version' => 1, 'functions' => [['name' => 'Main', 'params' => [], 'returnType' => null, 'body' => [
            ['id' => 'd', 'type' => 'declare', 'name' => 'n, s, i', 'varType' => 'Integer', 'size' => ''],
            ['id' => 'in', 'type' => 'input', 'target' => 'n'],
            ['id' => 'a0', 'type' => 'assign', 'target' => 's', 'expr' => '0'],
            ['id' => 'f', 'type' => 'for', 'variable' => 'i', 'start' => '1', 'end' => 'n', 'step' => '1', 'body' => [
                ['id' => 'ad', 'type' => 'assign', 'target' => 's', 'expr' => 's + i'],
            ]],
            ['id' => 'o', 'type' => 'output', 'expr' => 's', 'newline' => true],
        ]]]];
    }

    /**
     * Names are kept when valid, once, in order, at most six.
     */
    public function test_variables(): void {
        $this->assertSame(['i', 's'], trace::variables('i, s,  i; 2x, a-b'));
        $this->assertCount(trace::MAX_VARS, trace::variables('a b c d e f g h'));
        $this->assertSame([], trace::variables(' '));
    }

    /**
     * One row for each run of the block, fewer when the block runs fewer times.
     */
    public function test_cells(): void {
        $found = trace::cells(self::solution(), '3', 'ad', ['i', 's'], 5);
        $this->assertNull($found['error']);
        $this->assertSame([['1', '0'], ['2', '1'], ['3', '3']], $found['rows']);
    }

    /**
     * Each right cell is worth the same, an empty cell is wrong, numbers are compared as numbers.
     */
    public function test_grade(): void {
        $expected = [['1', '0'], ['2', '1']];
        $all = trace::grade($expected, '[["1","0"],["2.0","1"]]');
        $this->assertSame([4, 4], [$all['right'], $all['total']]);
        $part = trace::grade($expected, '[["1","0"],["3",""]]');
        $this->assertSame([2, 4], [$part['right'], $part['total']]);
        $this->assertSame([[true, true], [false, false]], $part['cells']);
        $this->assertSame(0, trace::grade($expected, 'not json')['right']);
        $this->assertSame('1, 0; 2, 1', trace::summary('[["1","0"],["2","1"]]'));
    }
}

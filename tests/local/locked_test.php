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
 * Unit tests of locked blocks: a changed, moved out or deleted locked block is found, anything else is allowed.
 *
 * @package    qtype_algorithm
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\local\locked
 */
final class locked_test extends \advanced_testcase {
    /**
     * A template: a locked loop with an unlocked block inside, and an unlocked output.
     *
     * @return array
     */
    protected static function template(): array {
        return ['version' => 1, 'functions' => [['name' => 'Main', 'params' => [], 'returnType' => null, 'body' => [
            ['id' => 'w', 'type' => 'while', 'cond' => 'i < 5', 'locked' => true, 'body' => [
                ['id' => 'a', 'type' => 'assign', 'target' => 'i', 'expr' => 'i + 1'],
            ]],
            ['id' => 'o', 'type' => 'output', 'expr' => 'i', 'newline' => true],
        ]]]];
    }

    /**
     * Adding blocks, editing unlocked blocks and a comment on a locked block are allowed.
     */
    public function test_allowed_changes(): void {
        $this->assertSame([], locked::violations(null, self::template()));
        $answer = self::template();
        $answer['functions'][0]['body'][0]['body'][0]['expr'] = 'i + 2';
        $answer['functions'][0]['body'][0]['note'] = 'my note';
        $answer['functions'][0]['body'][] = ['id' => 'x', 'type' => 'output', 'expr' => '1', 'newline' => true];
        $this->assertSame([], locked::violations(self::template(), $answer));
        unset($answer['functions'][0]['body'][1]);
        $this->assertSame([], locked::violations(self::template(), $answer));
    }

    /**
     * A changed field or a deleted locked block is a violation, also when it was moved into another block.
     */
    public function test_violations(): void {
        $answer = self::template();
        $answer['functions'][0]['body'][0]['cond'] = 'i < 50';
        $this->assertSame(['w'], locked::violations(self::template(), $answer));
        $answer = self::template();
        $answer['functions'][0]['body'] = [$answer['functions'][0]['body'][1]];
        $this->assertSame(['w'], locked::violations(self::template(), $answer));
        $this->assertSame(['w'], locked::violations(self::template(), null));
        // Moved into another block: still found by its id and unchanged.
        $answer = self::template();
        $loop = $answer['functions'][0]['body'][0];
        $answer['functions'][0]['body'] = [['id' => 'q', 'type' => 'while', 'cond' => 'true', 'body' => [$loop]]];
        $this->assertSame([], locked::violations(self::template(), $answer));
    }
}

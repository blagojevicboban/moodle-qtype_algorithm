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
 * Tests for parameterized question variants.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\local\params
 */
final class params_test extends \basic_testcase {
    /**
     * Parsing variants ignores blank lines and comments and splits by ; or ,.
     */
    public function test_parse_variants(): void {
        $variants = params::parse("# Variants\nk=3; limit=20\n\nk=5, limit=30\n");
        $this->assertCount(2, $variants);
        $this->assertSame(['k' => '3', 'limit' => '20'], $variants[0]);
        $this->assertSame(['k' => '5', 'limit' => '30'], $variants[1]);
    }

    /**
     * Placeholders are replaced in text and recursively inside diagram blocks.
     */
    public function test_substitute_text_and_model(): void {
        $map = ['k' => '7', 'limit' => '50'];
        $this->assertSame('Multiples of 7 up to 50', params::substitute_text('Multiples of {k} up to {limit}', $map));
        $model = [
            'version' => 1,
            'functions' => [[
                'name' => 'Main',
                'params' => [],
                'returnType' => '',
                'body' => [[
                    'id' => 'b1',
                    'type' => 'for',
                    'variable' => 'i',
                    'start' => '1',
                    'end' => '{limit}',
                    'step' => '1',
                    'body' => [[
                        'id' => 'b2',
                        'type' => 'if',
                        'cond' => 'i % {k} == 0',
                        'then' => [['id' => 'b3', 'type' => 'output', 'expr' => 'i', 'newline' => true]],
                        'else' => [],
                    ]],
                ]],
            ]],
        ];
        $sub = params::substitute_model($model, $map);
        $this->assertSame('50', $sub['functions'][0]['body'][0]['end']);
        $this->assertSame('i % 7 == 0', $sub['functions'][0]['body'][0]['body'][0]['cond']);
    }
}

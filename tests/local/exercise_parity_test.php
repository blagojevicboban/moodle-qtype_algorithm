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
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');
require_once($CFG->dirroot . '/question/type/algorithm/question.php');

/**
 * The Parsons and fill-the-gaps exercises of a page (tiny_algorithm, in the browser) are the problems this plugin makes.
 *
 * @package    qtype_algorithm
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\local\parsons
 * @covers     \qtype_algorithm\local\gaps
 * @covers     \qtype_algorithm\local\order
 */
final class exercise_parity_test extends \advanced_testcase {
    public function test_same_as_the_browser(): void {
        $cases = json_decode(file_get_contents(__DIR__ . '/../fixtures/exercise.json'), true);
        $this->assertNotEmpty($cases);
        foreach ($cases as $case) {
            $solution = base64_encode(json_encode($case['solution']));
            $parsons = json_decode(base64_decode(parsons::build($solution, 0, $case['seed'])), true);
            $this->assertEquals($case['parsons'], $parsons, $case['name']);
            $filled = json_decode(base64_decode(gaps::build($solution, $case['gaps'], $case['seed'])), true);
            $this->assertEquals($case['filled'], $filled, $case['name']);
            $this->assertEquals($case['order'], order::check($case['parsons'], $case['solution']), $case['name']);
            $this->assertEquals($case['solved'], order::check($case['solution'], $case['solution']), $case['name']);
        }
    }
}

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

namespace qtype_algorithm\privacy;

/**
 * Tests of the privacy provider of qtype_algorithm.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_algorithm\privacy\provider
 */
final class provider_test extends \core_privacy\tests\provider_testcase {
    /**
     * The null provider returns the privacy:metadata language string key.
     */
    public function test_get_reason(): void {
        $reason = provider::get_reason();
        $this->assertSame('privacy:metadata', $reason);
        $this->assertNotEmpty(get_string($reason, 'qtype_algorithm'));
    }
}

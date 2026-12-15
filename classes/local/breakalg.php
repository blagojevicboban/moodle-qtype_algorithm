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
 * Break-the-algorithm (counterexample) questions: the student receives a buggy version of the solution and must
 * enter input values (one per line) on which the solution succeeds while the buggy algorithm fails or writes a
 * different output.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class breakalg {
    /** Longest counterexample input accepted from a student. */
    const MAX_INPUT_LENGTH = 4000;

    /**
     * Evaluate a student's counterexample input against the solution and the buggy algorithm.
     *
     * @param array $solution the teacher's correct algorithm model
     * @param array $buggy the buggy algorithm model shown to the student
     * @param string $inputs the student's input values, one per line
     * @param array $check comparison options of the question (afterinput, numbers, ignorecase, ignorespaces, tolerance)
     * @return array ['valid' => bool, 'status' => 'counterexample'|'same'|'invalid'|'empty',
     *     'expected' => string, 'actual' => string, 'error' => ?string, 'solutionerror' => ?string]
     */
    public static function evaluate(array $solution, array $buggy, string $inputs, array $check = []): array {
        if (trim($inputs) === '') {
            return [
                'valid' => false,
                'status' => 'empty',
                'expected' => '',
                'actual' => '',
                'error' => null,
                'solutionerror' => null,
            ];
        }
        $sol = tester::run_program($solution, $inputs);
        if ($sol['error'] !== null) {
            return [
                'valid' => false,
                'status' => 'invalid',
                'expected' => '',
                'actual' => '',
                'error' => null,
                'solutionerror' => $sol['error'],
            ];
        }
        $bug = tester::run_program($buggy, $inputs);
        $expected = tester::checked_output($sol, $check);
        $actual = tester::checked_output($bug, $check);
        if ($bug['error'] !== null) {
            return [
                'valid' => true,
                'status' => 'counterexample',
                'expected' => $expected,
                'actual' => '',
                'error' => $bug['error'],
                'solutionerror' => null,
            ];
        }
        if (tester::first_diff_line($expected, $actual, $check) !== -1) {
            return [
                'valid' => true,
                'status' => 'counterexample',
                'expected' => $expected,
                'actual' => $actual,
                'error' => null,
                'solutionerror' => null,
            ];
        }
        return [
            'valid' => false,
            'status' => 'same',
            'expected' => $expected,
            'actual' => $actual,
            'error' => null,
            'solutionerror' => null,
        ];
    }

    /**
     * Find an example counterexample from the teacher's tests, if any test detects the bug.
     *
     * @param array $solution the teacher's correct algorithm model
     * @param array $buggy the buggy algorithm model
     * @param array $tests list of tests
     * @param array $check comparison options
     * @return string|null input text of the first test that breaks the buggy algorithm, or null
     */
    public static function example_input(array $solution, array $buggy, array $tests, array $check = []): ?string {
        foreach ($tests as $tc) {
            if (!is_array($tc) || !empty($tc['call'])) {
                continue;
            }
            $inputs = (string) ($tc['inputs'] ?? '');
            if (trim($inputs) === '') {
                continue;
            }
            $res = self::evaluate($solution, $buggy, $inputs, $check);
            if ($res['valid']) {
                return $inputs;
            }
        }
        return null;
    }
}

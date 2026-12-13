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
 * Trace tables: a prediction question that asks the values of several variables just before a block runs, in the first
 * runs of that block (one row for each run, one column for each variable).
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class trace {
    /** Most rows of the table. */
    const MAX_ROWS = 12;

    /** Most columns (variables) of the table. */
    const MAX_VARS = 6;

    /** Longest answer (JSON of the rows). */
    const MAX_ANSWER_LENGTH = 4000;

    /**
     * The variables of a text such as "i, s, n": valid names, no repeats, at most MAX_VARS.
     *
     * @param string $text names separated by commas or spaces
     * @return string[]
     */
    public static function variables(string $text): array {
        $names = preg_split('/[\s,;]+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        $valid = [];
        foreach ($names as $name) {
            if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name) && !in_array($name, $valid, true)) {
                $valid[] = $name;
            }
        }
        return array_slice($valid, 0, self::MAX_VARS);
    }

    /**
     * The values the solution has before the block runs, for each of the first runs.
     *
     * @param array $model the solution
     * @param string $inputs input values, one per line
     * @param string $block id of the block
     * @param string[] $vars names of the variables
     * @param int $rows how many runs
     * @return array ['rows' => rows of texts ('' for a variable without a value), 'error' => message or null]
     */
    public static function cells(array $model, string $inputs, string $block, array $vars, int $rows): array {
        $table = [];
        for ($run = 1; $run <= $rows; $run++) {
            $row = [];
            $any = false;
            foreach ($vars as $name) {
                $found = tester::value_before($model, $inputs, $block, $name, $run);
                if ($found['error'] !== null) {
                    return ['rows' => $table, 'error' => $found['error']];
                }
                $any = $any || $found['value'] !== null;
                $row[] = (string) ($found['value'] ?? '');
            }
            if (!$any) {
                break; // The block did not run this many times.
            }
            $table[] = $row;
        }
        return ['rows' => $table, 'error' => null];
    }

    /**
     * The rows of an answer.
     *
     * @param string $answer JSON of the rows
     * @return array rows of texts
     */
    public static function rows_of(string $answer): array {
        $data = $answer === '' || strlen($answer) > self::MAX_ANSWER_LENGTH ? null : json_decode($answer, true);
        $rows = [];
        foreach (is_array($data) ? $data : [] as $row) {
            $rows[] = array_map(fn($c) => is_scalar($c) ? trim((string) $c) : '', is_array($row) ? array_values($row) : []);
        }
        return $rows;
    }

    /**
     * Grade an answer cell by cell.
     *
     * @param array $expected rows of the values of the solution
     * @param string $answer JSON of the student's rows
     * @param array $check 'ignorecase', 'tolerance'
     * @return array ['right' => cells right, 'total' => cells, 'cells' => rows of true / false]
     */
    public static function grade(array $expected, string $answer, array $check = []): array {
        $given = self::rows_of($answer);
        $right = 0;
        $total = 0;
        $cells = [];
        foreach ($expected as $r => $row) {
            foreach ($row as $c => $value) {
                $total++;
                $text = $given[$r][$c] ?? '';
                $ok = $value === '' ? $text === '' : tester::same_value($value, $text, $check);
                $cells[$r][$c] = $ok;
                $right += (int) $ok;
            }
        }
        return ['right' => $right, 'total' => $total, 'cells' => $cells];
    }

    /**
     * A readable summary of an answer, for reports.
     *
     * @param string $answer JSON of the rows
     * @return string
     */
    public static function summary(string $answer): string {
        return implode('; ', array_map(fn($row) => implode(', ', $row), self::rows_of($answer)));
    }
}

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
 * Find-the-bug questions: the solution with one expression changed (the bug the teacher chose with
 * tiny_algorithm/mutate), and the fix a student types for the block they think is wrong.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class findbug {
    /** Fields of each kind of block that a bug may change (the same list is in tiny_algorithm/mutate). */
    const FIELDS = [
        'assign' => ['expr'], 'output' => ['expr'], 'if' => ['cond'], 'switch' => ['expr'], 'while' => ['cond'],
        'dowhile' => ['cond'], 'for' => ['start', 'end', 'step'], 'call' => ['expr'], 'return' => ['expr'],
    ];

    /** Longest text of one field of a fix. */
    const MAX_FIELD_LENGTH = 500;

    /** Longest fix of a response (JSON of the texts by field). */
    const MAX_FIX_LENGTH = 6000;

    /** Keys of a block that hold other blocks. */
    const CHILDREN = ['then', 'else', 'body', 'default'];

    /**
     * The algorithm with new texts in some fields of one block (only the fields a bug may change).
     *
     * @param array $model algorithm model
     * @param string $id id of the block
     * @param array $fields new texts by field
     * @return array|null the changed algorithm, null when the block is not there
     */
    public static function with_fields(array $model, string $id, array $fields): ?array {
        if ($id === '') {
            return null;
        }
        $found = false;
        foreach ($model['functions'] as $k => $f) {
            if (is_array($f) && is_array($f['body'] ?? null) && self::change($model['functions'][$k]['body'], $id, $fields)) {
                $found = true;
                break;
            }
        }
        return $found ? $model : null;
    }

    /** Special field markers for structural mutations (shared with tiny_algorithm/mutate). */
    const SWAP_BRANCHES_FIELD = '__swap_branches__';
    /** Marker for removing a statement block. */
    const REMOVE_BLOCK_FIELD = '__remove__';

    /**
     * Change the block with this id in a list of blocks (and the lists inside it).
     *
     * @param array $list blocks
     * @param string $id id of the block
     * @param array $fields new texts by field
     * @return bool whether the block was found
     */
    protected static function change(array &$list, string $id, array $fields): bool {
        foreach ($list as $i => $b) {
            if (!is_array($b)) {
                continue;
            }
            if ((string) ($b['id'] ?? '') === $id) {
                if (array_key_exists(self::REMOVE_BLOCK_FIELD, $fields)) {
                    array_splice($list, $i, 1);
                    return true;
                }
                if (array_key_exists(self::SWAP_BRANCHES_FIELD, $fields) && ($b['type'] ?? '') === 'if') {
                    $tmp = $list[$i]['then'] ?? [];
                    $list[$i]['then'] = $list[$i]['else'] ?? [];
                    $list[$i]['else'] = $tmp;
                    return true;
                }
                foreach (self::FIELDS[$b['type'] ?? ''] ?? [] as $field) {
                    if (array_key_exists($field, $fields) && is_scalar($fields[$field])) {
                        $list[$i][$field] = \core_text::substr((string) $fields[$field], 0, self::MAX_FIELD_LENGTH);
                    }
                }
                return true;
            }
            foreach (self::CHILDREN as $key) {
                if (!empty($b[$key]) && is_array($b[$key]) && self::change($list[$i][$key], $id, $fields)) {
                    return true;
                }
            }
            foreach ($b['cases'] ?? [] as $ci => $cs) {
                if (is_array($cs) && is_array($cs['body'] ?? null) && self::change($list[$i]['cases'][$ci]['body'], $id, $fields)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * The block with this id, or null.
     *
     * @param array $model algorithm model
     * @param string $id id of the block
     * @return array|null
     */
    public static function block(array $model, string $id): ?array {
        $found = null;
        $visit = function (array $list) use (&$visit, &$found, $id): void {
            foreach ($list as $b) {
                if ($found !== null || !is_array($b)) {
                    continue;
                }
                if ((string) ($b['id'] ?? '') === $id) {
                    $found = $b;
                    return;
                }
                foreach (self::CHILDREN as $key) {
                    if (!empty($b[$key]) && is_array($b[$key])) {
                        $visit($b[$key]);
                    }
                }
                foreach ($b['cases'] ?? [] as $cs) {
                    if (is_array($cs) && is_array($cs['body'] ?? null)) {
                        $visit($cs['body']);
                    }
                }
            }
        };
        foreach ($model['functions'] ?? [] as $f) {
            if (is_array($f) && is_array($f['body'] ?? null)) {
                $visit($f['body']);
            }
        }
        return $found;
    }

    /**
     * The fix of a response: texts by field, only short texts of fields a bug may change.
     *
     * @param string $fix JSON object sent by the browser
     * @return array
     */
    public static function decode_fix(string $fix): array {
        $data = $fix === '' || strlen($fix) > self::MAX_FIX_LENGTH ? null : json_decode($fix, true, 3);
        if (!is_array($data)) {
            return [];
        }
        $allowed = array_unique(array_merge(...array_values(self::FIELDS)));
        $out = [];
        foreach ($allowed as $field) {
            if (isset($data[$field]) && is_scalar($data[$field])) {
                $out[$field] = \core_text::substr((string) $data[$field], 0, self::MAX_FIELD_LENGTH);
            }
        }
        return $out;
    }

    /**
     * The text of every field of a block a bug may change.
     *
     * @param array $block the block
     * @return array texts by field
     */
    public static function fields_of(array $block): array {
        $out = [];
        foreach (self::FIELDS[$block['type'] ?? ''] ?? [] as $field) {
            $out[$field] = (string) ($block[$field] ?? '');
        }
        return $out;
    }
}

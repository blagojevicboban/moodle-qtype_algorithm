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
 * Locked blocks: blocks of the starting template a student may not change, move or delete (block.locked).
 * The editor enforces it for the student; this class checks the answer on the server, whatever the browser sent.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class locked {
    /** Keys of a block that do not belong to what it says (children, comments and marks). */
    const IGNORED = ['then', 'else', 'body', 'default', 'note', 'collapsed', 'gaps', 'locked', 'cases'];

    /**
     * The locked blocks of a model, by id.
     *
     * @param array $model algorithm model
     * @return array id => block
     */
    public static function blocks_of(array $model): array {
        $found = [];
        foreach ($model['functions'] ?? [] as $function) {
            self::collect((array) ($function['body'] ?? []), $found);
        }
        return $found;
    }

    /**
     * Collect the locked blocks of a list (and of the lists inside it).
     *
     * @param array $list list of blocks
     * @param array $found result, id => block
     */
    protected static function collect(array $list, array &$found): void {
        foreach ($list as $block) {
            if (!is_array($block)) {
                continue;
            }
            if (!empty($block['locked']) && isset($block['id'])) {
                $found[(string) $block['id']] = $block;
            }
            foreach (['then', 'else', 'body', 'default'] as $key) {
                if (!empty($block[$key]) && is_array($block[$key])) {
                    self::collect($block[$key], $found);
                }
            }
            foreach ((array) ($block['cases'] ?? []) as $case) {
                if (is_array($case) && !empty($case['body']) && is_array($case['body'])) {
                    self::collect($case['body'], $found);
                }
            }
        }
    }

    /**
     * What a block says, without its children and marks.
     *
     * @param array $block block
     * @return array
     */
    protected static function content(array $block): array {
        $content = array_diff_key($block, array_flip(self::IGNORED));
        if (isset($block['cases']) && is_array($block['cases'])) {
            $content['cases'] = array_map(fn($c) => is_array($c) ? (string) ($c['value'] ?? '') : '', $block['cases']);
        }
        ksort($content);
        return $content;
    }

    /**
     * The locked blocks of the template that are missing from the answer or were changed.
     *
     * @param array|null $template the starting template (decoded), null for none
     * @param array|null $answer the student's algorithm (decoded)
     * @return string[] ids of the blocks that were changed or removed
     */
    public static function violations(?array $template, ?array $answer): array {
        $want = $template ? self::blocks_of($template) : [];
        if (!$want) {
            return [];
        }
        $have = [];
        foreach ($answer['functions'] ?? [] as $function) {
            self::index((array) ($function['body'] ?? []), $have);
        }
        $bad = [];
        foreach ($want as $id => $block) {
            if (!isset($have[$id]) || self::content($have[$id]) != self::content($block)) {
                $bad[] = (string) $id;
            }
        }
        return $bad;
    }

    /**
     * Index all blocks of a list by id.
     *
     * @param array $list list of blocks
     * @param array $index result
     */
    protected static function index(array $list, array &$index): void {
        foreach ($list as $block) {
            if (!is_array($block)) {
                continue;
            }
            if (isset($block['id'])) {
                $index[(string) $block['id']] = $block;
            }
            foreach (['then', 'else', 'body', 'default'] as $key) {
                if (!empty($block[$key]) && is_array($block[$key])) {
                    self::index($block[$key], $index);
                }
            }
            foreach ((array) ($block['cases'] ?? []) as $case) {
                if (is_array($case) && !empty($case['body']) && is_array($case['body'])) {
                    self::index($case['body'], $index);
                }
            }
        }
    }
}

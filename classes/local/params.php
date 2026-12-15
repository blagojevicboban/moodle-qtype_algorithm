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
 * Parameterized question variants: each non-empty line in paramsets defines one variant as "key=value" pairs
 * separated by ";" or "," (e.g. "k=3; limit=20"). Placeholders "{key}" are replaced in the question text, the
 * solution and template diagrams, and the test inputs/expected outputs.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class params {
    /** Most variants accepted per question. */
    const MAX_VARIANTS = 50;

    /** Block keys that hold nested block lists. */
    const CHILDREN = ['then', 'else', 'body', 'default'];

    /** Block string fields where {param} placeholders are substituted. */
    const TEXT_FIELDS = ['expr', 'cond', 'start', 'end', 'step', 'text', 'note', 'size', 'size2', 'value'];

    /**
     * Parse the paramsets text into a list of parameter maps.
     *
     * @param string $text one variant per line, key=value pairs separated by ; or ,
     * @return array[] list of [name => value] maps
     */
    public static function parse(string $text): array {
        $variants = [];
        $lines = preg_split('/\r\n|\r|\n/', $text);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $map = [];
            foreach (preg_split('/[;,]/', $line) as $pair) {
                $pair = trim($pair);
                if ($pair === '' || strpos($pair, '=') === false) {
                    continue;
                }
                [$k, $v] = explode('=', $pair, 2);
                $k = trim($k);
                if (preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $k)) {
                    $map[$k] = trim($v);
                }
            }
            if ($map) {
                $variants[] = $map;
                if (count($variants) >= self::MAX_VARIANTS) {
                    break;
                }
            }
        }
        return $variants;
    }

    /**
     * Replace {key} placeholders in text.
     *
     * @param string $text source text
     * @param array $map [key => value]
     * @return string
     */
    public static function substitute_text(string $text, array $map): string {
        if (!$map || strpos($text, '{') === false) {
            return $text;
        }
        $replace = [];
        foreach ($map as $k => $v) {
            $replace['{' . $k . '}'] = (string) $v;
        }
        return strtr($text, $replace);
    }

    /**
     * Replace {key} placeholders in a decoded algorithm model.
     *
     * @param array $model decoded model
     * @param array $map [key => value]
     * @return array
     */
    public static function substitute_model(array $model, array $map): array {
        if (!$map) {
            return $model;
        }
        foreach ($model['functions'] ?? [] as $fi => $fn) {
            if (is_array($fn) && is_array($fn['body'] ?? null)) {
                $model['functions'][$fi]['body'] = self::substitute_blocks($fn['body'], $map);
            }
        }
        return $model;
    }

    /**
     * Replace {key} placeholders in a list of blocks recursively.
     *
     * @param array $list blocks
     * @param array $map [key => value]
     * @return array
     */
    protected static function substitute_blocks(array $list, array $map): array {
        foreach ($list as $i => $b) {
            if (!is_array($b)) {
                continue;
            }
            foreach (self::TEXT_FIELDS as $field) {
                if (isset($b[$field]) && is_string($b[$field])) {
                    $list[$i][$field] = self::substitute_text($b[$field], $map);
                }
            }
            foreach (self::CHILDREN as $key) {
                if (!empty($b[$key]) && is_array($b[$key])) {
                    $list[$i][$key] = self::substitute_blocks($b[$key], $map);
                }
            }
            foreach ($b['cases'] ?? [] as $ci => $cs) {
                if (!is_array($cs)) {
                    continue;
                }
                if (isset($cs['value']) && is_string($cs['value'])) {
                    $list[$i]['cases'][$ci]['value'] = self::substitute_text($cs['value'], $map);
                }
                if (is_array($cs['body'] ?? null)) {
                    $list[$i]['cases'][$ci]['body'] = self::substitute_blocks($cs['body'], $map);
                }
            }
        }
        return $list;
    }

    /**
     * Substitute {key} in a base64-encoded algorithm string.
     *
     * @param string $encoded base64 JSON
     * @param array $map [key => value]
     * @return string
     */
    public static function substitute_encoded(string $encoded, array $map): string {
        if (!$map || $encoded === '') {
            return $encoded;
        }
        $model = \qtype_algorithm_question::decode_answer($encoded);
        if (!$model) {
            return $encoded;
        }
        $sub = self::substitute_model($model, $map);
        $json = json_encode($sub, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $json === false ? $encoded : base64_encode($json);
    }

    /**
     * Substitute {key} in tests and recompute expected outputs from the substituted solution when non-manual.
     *
     * @param array $tests question tests
     * @param array $map [key => value]
     * @param string $solution base64-encoded substituted solution
     * @param array $check comparison options
     * @param bool $strictinit strict initialization flag
     * @return array
     */
    public static function substitute_tests(
        array $tests,
        array $map,
        string $solution,
        array $check = [],
        bool $strictinit = false
    ): array {
        if (!$map || !$tests) {
            return $tests;
        }
        $replaced = [];
        foreach ($tests as $tc) {
            if (!is_array($tc)) {
                continue;
            }
            $tc['inputs'] = self::substitute_text((string) ($tc['inputs'] ?? ''), $map);
            if (!empty($tc['manual'])) {
                $tc['expected'] = self::substitute_text((string) ($tc['expected'] ?? ''), $map);
            }
            $replaced[] = $tc;
        }
        if ($solution !== '' && class_exists('\qtype_algorithm')) {
            $computed = \qtype_algorithm::compute_tests($solution, $replaced, $check, $strictinit);
            if (!empty($computed['tests'])) {
                return $computed['tests'];
            }
        }
        return $replaced;
    }
}

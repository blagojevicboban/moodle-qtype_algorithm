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
 * Runs an algorithm on the server, step for step like the browser interpreter (tiny_algorithm/interpreter),
 * so that a grade computed here matches what the student sees with Run and Test.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class interpreter {
    /** Largest array a Declare block may create (as MAX_ARRAY_SIZE in tiny_algorithm/interpreter). */
    const MAX_ARRAY_SIZE = 100000;

    /** Most nested calls of user functions below the main one (as MAX_CALL_DEPTH in tiny_algorithm/interpreter). */
    const MAX_CALL_DEPTH = 200;

    /** Most characters of output (as MAX_OUTPUT in tiny_algorithm/interpreter). */
    const MAX_OUTPUT = 100000;

    /** Most characters a string may have (as MAX_STRING in tiny_algorithm/interpreter). */
    const MAX_STRING = 100000;

    /**
     * Most array elements the calls running at the same time may hold together (as MAX_CELLS in tiny_algorithm/interpreter).
     * Each row of a matrix also counts, as ROW_CELLS elements.
     */
    const MAX_CELLS = 1000000;

    /** Elements a row of a matrix counts as (as ROW_CELLS in tiny_algorithm/interpreter). */
    const ROW_CELLS = 10;

    /** Declaring an array costs one more step for every this many elements (as CELLS_PER_STEP in tiny_algorithm/interpreter). */
    const CELLS_PER_STEP = 20;

    /** Seed of Random in tests and grading (as RANDOM_SEED in tiny_algorithm/interpreter). */
    const RANDOM_SEED = 20261110;

    /** Modulus of the random numbers (Park-Miller). */
    const MODULUS = 2147483647;

    /** @var array the algorithm model */
    protected array $program;

    /** @var array user functions by lower case name */
    protected array $funcs = [];

    /** @var array record types by lower case name */
    protected array $records = [];

    /** @var array parsed expressions by source text */
    protected array $cache = [];

    /** @var int step limit */
    protected int $maxsteps;

    /** @var int steps so far */
    protected int $steps = 0;

    /** @var int blocks run so far (the steps of the JavaScript interpreter, without the cost of new arrays) */
    protected int $ticks = 0;

    /** @var callable returns the next input value as text */
    protected $input;

    /** @var array output so far: [text, number of inputs read before it] */
    protected array $output = [];

    /** @var int inputs read so far */
    protected int $inputs = 0;

    /** @var string|null value returned by the call of a function test */
    protected ?string $result = null;

    /** @var int function calls running now */
    protected int $depth = 0;

    /** @var int characters written so far (UTF-16 units, as JavaScript counts them) */
    protected int $written = 0;

    /** @var int array elements held by the variables declared in the calls running now */
    protected int $cells = 0;

    /** @var string[] files by name (as files in tiny_algorithm/interpreter) */
    protected array $fs = [];

    /** @var array|null the file open for reading: name, lines, pos */
    protected ?array $readfile = null;

    /** @var string|null the name of the file open for writing */
    protected ?string $writefile = null;

    /** @var int|null state of the seeded random numbers, null for really random numbers */
    protected ?int $random = null;

    /** @var array arguments of the outermost call */
    protected array $topargs = [];

    /** @var array|null a prediction question's probe: id of the block, name of the variable, which time (0 for the last) */
    protected ?array $probe = null;

    /** @var int how many times the probe block has run */
    protected int $probehits = 0;

    /** @var string|null the value the probe read, as text */
    protected ?string $probevalue = null;

    /**
     * Prepare a run.
     *
     * @param array $program algorithm model (decoded JSON)
     * @param int $maxsteps step limit
     * @param int|null $seed seed of Random (tests and grading), null for really random numbers
     */
    public function __construct(array $program, int $maxsteps = 1000000, ?int $seed = null) {
        $this->program = $program;
        $this->maxsteps = $maxsteps;
        if ($seed !== null) {
            $this->random = abs($seed) % self::MODULUS ?: 1;
        }
        foreach ($program['functions'] ?? [] as $f) {
            $this->funcs[strtolower((string) ($f['name'] ?? ''))] = $f;
        }
        foreach (is_array($program['files'] ?? null) ? $program['files'] : [] as $name => $text) {
            $this->fs[(string) $name] = (string) $text;
        }
    }

    /**
     * The files the algorithm wrote or was given (name => text).
     *
     * @return string[]
     */
    public function files(): array {
        return $this->fs;
    }

    /**
     * Run the algorithm.
     *
     * @param callable $input function (string $name, string $type): string giving the next input; it may throw
     * @param string|null $call a call such as Sum(2, 3) to evaluate instead of running the main function
     * @return array output pieces [text, number of inputs read before it]
     * @throws algorithm_error when the algorithm stops with an error ($this->output() still has what it wrote)
     */
    public function run(callable $input, ?string $call = null): array {
        $this->input = $input;
        $functions = $this->program['functions'] ?? [];
        if (!$functions) {
            throw new algorithm_error('badexpression');
        }
        foreach ($functions as $f) {
            self::check_loops($f['body'] ?? [], false);
        }
        $this->records = record::types($this->program);
        if ($call !== null) {
            // A function test: evaluate the call (its arguments are values) and keep what the function returns, then
            // the arrays written in the call as the function left them.
            $node = expr::parse($call, true);
            $value = $this->eval_node($node, []);
            $text = $value === null ? '' : self::show($value);
            $fn = $node['k'] === 'call' ? ($this->funcs[strtolower($node['name'])] ?? null) : null;
            foreach ($fn['params'] ?? [] as $i => $p) {
                if (!empty($p['array']) && ($node['args'][$i]['k'] ?? '') === 'arr') {
                    $text .= ($text === '' ? '' : "\n") . $p['name'] . ' = ' . self::show($this->topargs[$i] ?? null);
                }
            }
            $this->result = $text;
            return $this->output;
        }
        $main = $this->funcs['main'] ?? $functions[0];
        $this->call_function($main, []);
        return $this->output;
    }

    /**
     * The value of a variable just before a block runs (the n-th time it runs, or the last time when n is 0): what a
     * prediction question asks. The run stops as soon as the value is read.
     *
     * @param callable $input function (string $name, string $type): string giving the next input
     * @param string $id id of the block
     * @param string $name name of the variable
     * @param int $nth which time the block runs, 0 for the last time
     * @return string|null the value as text, null when the block did not run that often or the variable is not there
     * @throws algorithm_error when the algorithm stops with an error before the value is read
     */
    public function value_before(callable $input, string $id, string $name, int $nth): ?string {
        $this->probe = ['id' => $id, 'name' => $name, 'nth' => max(0, $nth)];
        $this->probehits = 0;
        $this->probevalue = null;
        try {
            $this->run($input);
        } catch (probe_done $e) {
            return $this->probevalue;
        }
        return $this->probevalue;
    }

    /**
     * Read the probe's variable when its block is about to run.
     *
     * @param array $env variables of the function call
     * @throws probe_done when the value asked for has been read
     */
    protected function probe_hit(array $env): void {
        $this->probehits++;
        $nth = $this->probe['nth'];
        if ($nth > 0 && $this->probehits !== $nth) {
            return;
        }
        $v = $env[strtolower($this->probe['name'])] ?? null;
        if ($v === null) {
            $this->probevalue = null;
        } else {
            $this->probevalue = $v->value === null ? '' : self::show($v->value);
        }
        if ($nth > 0) {
            throw new probe_done();
        }
    }

    /**
     * Break and Continue may only be inside a loop of their own function; checked before the algorithm starts.
     *
     * @param mixed $list blocks
     * @param bool $inloop whether the blocks are inside a loop
     */
    protected static function check_loops($list, bool $inloop): void {
        foreach (is_array($list) ? $list : [] as $b) {
            $type = is_array($b) ? ($b['type'] ?? '') : '';
            if (($type === 'break' || $type === 'continue') && !$inloop) {
                throw new algorithm_error('notinloop', ['block' => $type === 'break' ? 'Break' : 'Continue']);
            }
            $loop = $inloop || in_array($type, ['for', 'while', 'dowhile'], true);
            foreach (['then', 'else', 'body', 'default'] as $k) {
                self::check_loops(is_array($b) ? ($b[$k] ?? []) : [], $loop);
            }
            if (is_array($b) && !empty($b['cases']) && is_array($b['cases'])) {
                foreach ($b['cases'] as $cs) {
                    self::check_loops(is_array($cs) ? ($cs['body'] ?? []) : [], $loop);
                }
            }
        }
    }

    /**
     * The value of a typed input line: only a whole number for Integer, a number for Real, true or false for Boolean
     * (as parseInputValue in tiny_algorithm/interpreter).
     *
     * @param string $text the line
     * @param mixed $type type of the variable
     * @return mixed
     */
    public static function parse_input_value(string $text, $type) {
        if ($type === 'String') {
            return $text;
        }
        $t = js::trim($text);
        if ($type === 'Boolean') {
            $ok = preg_match('/^(true|false)$/i', $t);
        } else if ($type === 'Integer') {
            $ok = preg_match('/^[+-]?\d+$/', $t);
        } else {
            $ok = preg_match('/^[+-]?(\d+\.?\d*|\.\d+)([eE][+-]?\d+)?$/', $t);
        }
        if (!$ok) {
            throw new algorithm_error('invalidinput', ['text' => $text, 'type' => js::to_string($type)]);
        }
        return $type === 'Boolean' ? strtolower($t) === 'true' : js::to_number($t);
    }

    /**
     * Flowgorithm ToFixed(x, n): the number as text with n decimals (as toFixed in tiny_algorithm/interpreter).
     *
     * @param mixed $x number
     * @param mixed $n decimals (0 to 20)
     * @return string
     */
    protected static function to_fixed($x, $n): string {
        $k = js::trunc(js::to_number($n));
        $k = is_nan($k) ? 0 : (int) min(20, max(0, $k));
        $p = pow(10, $k);
        $v = js::round(js::to_number($x) * $p) / $p;
        if (!is_finite($v) || abs($v) >= 1e21) {
            return js::to_string($v);
        }
        $text = number_format($v, $k, '.', '');
        return $text[0] === '-' && (float) $text == 0 ? substr($text, 1) : $text;
    }

    /**
     * Next random number, at least 0 and less than 1.
     *
     * @return float
     */
    protected function next_random(): float {
        if ($this->random === null) {
            return mt_rand() / (mt_getrandmax() + 1);
        }
        $this->random = ($this->random * 48271) % self::MODULUS;
        return $this->random / self::MODULUS;
    }

    /**
     * A value as a function test shows it: arrays as [1, 2, 3], matrices as [[1, 2], [3, 4]] (as show() in the browser).
     *
     * @param mixed $v value
     * @return string
     */
    protected static function show($v): string {
        if ($v instanceof js_array) {
            return '[' . implode(', ', array_map([self::class, 'show'], $v->items)) . ']';
        }
        return js::fmt($v);
    }

    /**
     * Check the shape of an array written in a test call and give its elements the type of the parameter.
     *
     * @param array $p parameter
     * @param js_array $value the array
     */
    protected static function from_literal(array $p, js_array $value): void {
        $matrix = !empty($p['matrix']);
        $rows = $matrix ? $value->items : [$value];
        $width = $matrix && $rows && $rows[0] instanceof js_array ? count($rows[0]->items) : 0;
        $count = 0;
        foreach ($rows as $row) {
            $bad = !($row instanceof js_array) || ($matrix && count($row->items) !== $width);
            foreach ($bad ? [] : $row->items as $x) {
                $bad = $bad || $x instanceof js_array;
            }
            if ($bad) {
                throw new algorithm_error('argshape', ['name' => $p['name']]);
            }
            $count += count($row->items);
        }
        if ($count > self::MAX_ARRAY_SIZE) {
            throw new algorithm_error('arraysize', ['size' => (string) $count, 'max' => (string) self::MAX_ARRAY_SIZE]);
        }
        foreach ($rows as $row) {
            foreach ($row->items as $i => $x) {
                $row->items[$i] = self::coerce($p['type'] ?? null, $x, $p['name']);
            }
        }
    }

    /**
     * Value a function test's call returned, as text (null when no call was made or it did not finish).
     *
     * @return string|null
     */
    public function result(): ?string {
        return $this->result;
    }

    /**
     * Output written so far.
     *
     * @return array pieces [text, number of inputs read before it]
     */
    public function output(): array {
        return $this->output;
    }

    /**
     * Steps so far: one per block run, as the step events of the JavaScript interpreter (new arrays not counted).
     *
     * @return int
     */
    public function ticks(): int {
        return $this->ticks;
    }

    /**
     * Number of inputs read so far.
     *
     * @return int
     */
    public function inputs_read(): int {
        return $this->inputs;
    }

    /**
     * Parsed expression (cached).
     *
     * @param mixed $src expression text
     * @return array AST
     */
    protected function ast($src): array {
        $src = js::to_string($src);
        if (!isset($this->cache[$src])) {
            $this->cache[$src] = expr::parse($src);
        }
        return $this->cache[$src];
    }

    /**
     * Is there text (not only spaces)?
     *
     * @param mixed $s value
     * @return bool
     */
    protected static function has_text($s): bool {
        return $s !== null && trim(js::to_string($s)) !== '';
    }

    /**
     * Initial value of a variable.
     *
     * @param mixed $type variable type
     * @return mixed
     */
    protected static function default_value($type) {
        return ['Integer' => 0.0, 'Real' => 0.0, 'String' => '', 'Boolean' => false][$type] ?? null;
    }

    /**
     * Convert a value for a variable of a type.
     *
     * @param mixed $type variable type
     * @param mixed $value value
     * @param string $name variable name (for the error message)
     * @return mixed
     */
    protected function typed($type, $value, string $name) {
        $def = $this->records[strtolower(js::to_string($type))] ?? null;
        if ($def === null) {
            if ($value instanceof record) {
                throw new algorithm_error('recordvalue', ['name' => $name, 'type' => js::to_string($type)]);
            }
            return self::coerce($type, $value, $name);
        }
        if (!($value instanceof record) || strtolower($value->def['name']) !== strtolower($def['name'])) {
            throw new algorithm_error('assignrecord', ['value' => js::fmt($value), 'name' => $name, 'type' => $def['name']]);
        }
        return $value->copy();
    }

    /**
     * Initial value of a variable, also of a record type.
     *
     * @param mixed $type type
     * @return mixed
     */
    protected function initial($type) {
        // Strict initialization: a declared variable, element or field has no value until it gets one.
        $strict = ($this->program['strictInit'] ?? false) === true;
        $def = $this->records[strtolower(js::to_string($type))] ?? null;
        if ($def !== null) {
            return new record($def, null, $strict);
        }
        return $strict ? no_value::get() : self::default_value($type);
    }

    /**
     * The record a field belongs to and the key of the field (p.x, a[i].x).
     *
     * @param array $n fld node
     * @param array $env variables
     * @return array [record, lower case field name, field type]
     */
    protected function field_of(array $n, array $env): array {
        $rec = $this->eval_node($n['e'], $env);
        if (!($rec instanceof record)) {
            throw new algorithm_error('notrecord', ['name' => $n['e']['name'] ?? '']);
        }
        $key = strtolower($n['name']);
        foreach ($rec->def['fields'] as $f) {
            if (strtolower($f['name']) === $key) {
                return [$rec, $key, $f];
            }
        }
        throw new algorithm_error('nofield', ['name' => $n['name'], 'record' => $rec->def['name']]);
    }

    /**
     * Convert a value for a variable of a type (a record type gets a copy of a record of that type).
     *
     * @param mixed $type variable type
     * @param mixed $value value
     * @param string $name variable name (for the error message)
     * @return mixed
     */
    protected static function coerce($type, $value, string $name) {
        $bad = is_bool($value) || (is_string($value) && is_nan(js::to_number($value)));
        switch ($type) {
            case 'Integer':
                if ($bad) {
                    throw new algorithm_error('assigninteger', ['value' => js::to_string($value), 'name' => $name]);
                }
                return js::trunc(js::to_number($value));
            case 'Real':
                if ($bad) {
                    throw new algorithm_error('assignreal', ['value' => js::to_string($value), 'name' => $name]);
                }
                return js::to_number($value);
            case 'Boolean':
                if (!is_bool($value)) {
                    throw new algorithm_error('assignboolean', ['value' => js::to_string($value), 'name' => $name]);
                }
                return $value;
            default:
                return js::to_string($value);
        }
    }

    /**
     * Count a step; too many steps stop the algorithm.
     */
    protected function tick(): void {
        if (++$this->steps > $this->maxsteps) {
            throw new algorithm_error('steplimit');
        }
        $this->ticks++;
    }

    /**
     * Count the elements of a new array (the old array of the same variable is freed) and the steps they cost.
     *
     * @param object|null $old the variable the declaration replaces
     * @param int $count elements of the new array
     */
    protected function reserve(?object $old, int $count): void {
        $this->cells += $count - (int) ($old->cells ?? 0);
        if ($this->cells > self::MAX_CELLS) {
            throw new algorithm_error('memorylimit', ['max' => (string) self::MAX_CELLS]);
        }
        $this->steps += intdiv($count, self::CELLS_PER_STEP);
        if ($this->steps > $this->maxsteps) {
            throw new algorithm_error('steplimit');
        }
    }

    /**
     * A block that uses files (as runFile in tiny_algorithm/interpreter).
     *
     * @param array $b block
     * @param array $env variables
     */
    protected function run_file(array $b, array $env): void {
        switch ($b['type']) {
            case 'open':
                $name = js::fmt($this->eval_str($b['file'] ?? '', $env));
                $mode = $b['mode'] ?? 'read';
                if ($mode === 'write' || $mode === 'append') {
                    $this->fs[$name] = $mode === 'append' && isset($this->fs[$name]) ? $this->fs[$name] : '';
                    $this->writefile = $name;
                    return;
                }
                if (!isset($this->fs[$name])) {
                    throw new algorithm_error('filenotfound', ['name' => $name]);
                }
                $lines = preg_split('/\r?\n/', $this->fs[$name]);
                if (end($lines) === '') {
                    array_pop($lines);
                }
                $this->readfile = ['name' => $name, 'lines' => $lines, 'pos' => 0];
                return;
            case 'read':
                if ($this->readfile === null) {
                    throw new algorithm_error('noreadfile');
                }
                if ($this->readfile['pos'] >= count($this->readfile['lines'])) {
                    throw new algorithm_error('fileend', ['name' => $this->readfile['name']]);
                }
                $decl = self::lookup($env, $this->ast($b['target'] ?? '')['name']);
                $line = $this->readfile['lines'][$this->readfile['pos']++];
                $this->assign($b['target'], self::parse_input_value($line, $decl->type), $env);
                return;
            case 'write':
                if ($this->writefile === null) {
                    throw new algorithm_error('nowritefile');
                }
                $text = js::fmt($this->eval_str($b['expr'] ?? '', $env)) . "\n";
                $this->written += js::length($text);
                if ($this->written > self::MAX_OUTPUT) {
                    throw new algorithm_error('outputlimit', ['max' => (string) self::MAX_OUTPUT]);
                }
                $this->fs[$this->writefile] .= $text;
                return;
            default:
                if (($b['mode'] ?? 'read') === 'write') {
                    $this->writefile = null;
                } else {
                    $this->readfile = null;
                }
        }
    }

    /**
     * The distance or the angle of a turtle block: a number (as turtleNumber in tiny_algorithm/interpreter).
     *
     * @param mixed $text expression
     * @param array $env variables
     * @return float
     */
    protected function turtle_number($text, array $env): float {
        $v = $this->eval_str($text, $env);
        $n = is_bool($v) || $v instanceof js_array ? NAN : js::to_number($v);
        if (!is_finite($n)) {
            throw new algorithm_error('invalidinput', ['text' => js::fmt($v), 'type' => 'Real']);
        }
        return $n;
    }

    /**
     * A string made by an operator, when it is not too long (the length is counted as in JavaScript).
     *
     * @param string $text the string
     * @return string
     */
    protected static function limit_string(string $text): string {
        // A UTF-16 string is never longer than its UTF-8 bytes, so only long byte strings are measured.
        if (strlen($text) > self::MAX_STRING && js::length($text) > self::MAX_STRING) {
            throw new algorithm_error('stringlimit', ['max' => (string) self::MAX_STRING]);
        }
        return $text;
    }

    /**
     * Variable of a scope.
     *
     * @param array $env variables of the function call
     * @param string $name variable name
     * @return \stdClass
     */
    protected static function lookup(array $env, string $name): \stdClass {
        // PHP arrays have no inherited keys, so names like constructor are ordinary variables (as in the browser).
        $v = $env[strtolower($name)] ?? null;
        if (!$v) {
            throw new algorithm_error('notdeclared', ['name' => $name]);
        }
        return $v;
    }

    /**
     * Element of an array a[i] or a matrix a[i, j]: the variable, the array that holds the element and its index.
     *
     * @param array $n idx node
     * @param array $env variables
     * @return array [variable, js_array, index]
     */
    protected function array_index(array $n, array $env): array {
        $v = self::lookup($env, $n['name']);
        if (!($v->value instanceof js_array)) {
            throw new algorithm_error('notarray', ['name' => $n['name']]);
        }
        $dims = empty($v->dims) ? 1 : $v->dims;
        if ((isset($n['index2']) ? 2 : 1) !== $dims) {
            throw new algorithm_error('dimensions', ['name' => $n['name'], 'count' => (string) $dims]);
        }
        $i = $this->eval_node($n['index'], $env);
        self::check_range($v->value, $i, $n['name']);
        if (!isset($n['index2'])) {
            return [$v, $v->value, $i, js::to_string($i)];
        }
        $j = $this->eval_node($n['index2'], $env);
        $row = self::element($v->value, $i);
        if (!($row instanceof js_array)) {
            throw new algorithm_error('indexrange', ['index' => js::to_string($i), 'name' => $n['name']]);
        }
        self::check_range($row, $j, $n['name']);
        return [$v, $row, $j, js::to_string($i) . ', ' . js::to_string($j)];
    }

    /**
     * An index must be at least 0 and smaller than the length (compared as in JavaScript).
     *
     * @param js_array $a array
     * @param mixed $i index
     * @param string $name name of the variable, for the error
     */
    protected static function check_range(js_array $a, $i, string $name): void {
        if (js::compare($i, 0.0) === -1 || in_array(js::compare($i, (float) count($a->items)), [0, 1], true)) {
            throw new algorithm_error('indexrange', ['index' => js::to_string($i), 'name' => $name]);
        }
    }

    /**
     * Length of a new array, as JavaScript's Array.from({length}) reads it.
     *
     * @param mixed $size size value
     * @return int
     */
    protected static function array_length($size): int {
        $length = js::to_number($size);
        return is_nan($length) || $length < 0 ? 0 : (int) js::trunc($length);
    }

    /**
     * Element of an array (undefined for an index that is not a whole number).
     *
     * @param js_array $a array
     * @param mixed $i index
     * @return mixed
     */
    protected static function element(js_array $a, $i) {
        return js::is_integer($i) ? ($a->items[(int) $i] ?? null) : null;
    }

    /**
     * Binary operator.
     *
     * @param string $op operator
     * @param mixed $l left value
     * @param mixed $r right value
     * @return mixed
     */
    protected static function binary(string $op, $l, $r) {
        // A record only joins a text (& or + with a string).
        if (($l instanceof record || $r instanceof record) && $op !== '&' && !($op === '+' && (is_string($l) || is_string($r)))) {
            throw new algorithm_error('recordop', ['op' => $op]);
        }
        switch ($op) {
            case '+':
                if (is_string($l) || is_string($r)) {
                    return self::limit_string(js::fmt($l) . js::fmt($r));
                }
                return js::to_number($l) + js::to_number($r);
            case '&':
                return self::limit_string(js::fmt($l) . js::fmt($r));
            case '-':
                return js::to_number($l) - js::to_number($r);
            case '*':
                return js::to_number($l) * js::to_number($r);
            case '/':
            case '%':
                if (is_float($r) && $r == 0) {
                    throw new algorithm_error('divzero');
                }
                $a = js::to_number($l);
                $b = js::to_number($r);
                return $op === '/' ? fdiv($a, $b) : fmod($a, $b);
            case '^':
                return @pow(js::to_number($l), js::to_number($r));
            case '==':
                return js::strict_equals($l, $r);
            case '!=':
                return !js::strict_equals($l, $r);
            case '<':
                return js::compare($l, $r) === -1;
            case '<=':
                return in_array(js::compare($l, $r), [-1, 0], true);
            case '>':
                return js::compare($l, $r) === 1;
            case '>=':
                return in_array(js::compare($l, $r), [0, 1], true);
            default:
                throw new algorithm_error('badoperator', ['op' => $op]);
        }
    }

    /**
     * Built-in function.
     *
     * @param string $name lower case name
     * @param array $args argument values
     * @return mixed
     */
    protected static function builtin(string $name, array $args) {
        $a = $args[0] ?? null;
        $num = fn() => js::to_number($a);
        switch ($name) {
            case 'abs':
                return abs($num());
            case 'sqrt':
                return sqrt($num());
            case 'sin':
                return sin($num());
            case 'cos':
                return cos($num());
            case 'tan':
                return tan($num());
            case 'log':
                return log($num());
            case 'exp':
                return exp($num());
            case 'floor':
                return floor($num());
            case 'ceiling':
                return ceil($num());
            case 'round':
                return js::round($num());
            case 'int':
                return js::trunc($num());
            case 'sign':
            case 'sgn':
                $x = $num();
                return is_nan($x) ? NAN : (float) ($x <=> 0);
            case 'arcsin':
                return asin($num());
            case 'arccos':
                return acos($num());
            case 'arctan':
                return atan($num());
            case 'log10':
                return log10($num());
            case 'tofixed':
                return self::to_fixed($a, $args[1] ?? null);
            case 'len':
            case 'size':
                return (float) ($a instanceof js_array ? count($a->items) : js::length(js::to_string($a)));
            case 'char':
                if (count($args) < 2 || $args[1] === null) {
                    return js::from_char_code($a);
                }
                $text = js::to_string($a);
                $k = js::to_number($args[1]);
                if (!js::is_integer($k) || $k < 0 || $k >= js::length($text)) {
                    throw new algorithm_error('charindex', ['index' => js::to_string($args[1]), 'text' => $text]);
                }
                return js::char_at($text, (int) $k);
            case 'tochar':
                return js::from_char_code($a);
            case 'tocode':
                if (js::to_string($a) === '') {
                    throw new algorithm_error('tocodeempty');
                }
                return (float) js::code_at(js::to_string($a), 0);
            case 'toint':
            case 'tointeger':
                return js::trunc($num());
            case 'toreal':
                return $num();
            case 'tostring':
                return js::to_string($a);
            case 'isnumeric':
                return $a !== '' && !is_nan($num());
            case 'pi':
                return M_PI;
        }
        return null;
    }

    /** Names of the built-in functions. */
    const BUILTINS = ['abs', 'sqrt', 'sin', 'cos', 'tan', 'log', 'exp', 'floor', 'ceiling', 'round', 'int', 'sign', 'random',
        'len', 'char', 'tochar', 'tocode', 'toint', 'toreal', 'tostring', 'isnumeric', 'pi', 'arcsin', 'arccos', 'arctan',
        'log10', 'sgn', 'size', 'tofixed', 'tointeger'];

    /**
     * Value of an expression.
     *
     * @param array $n AST node
     * @param array $env variables
     * @return mixed
     */
    protected function eval_node(array $n, array $env) {
        switch ($n['k']) {
            case 'num':
            case 'str':
            case 'bool':
                return $n['v'];
            case 'var':
                // Pi without a variable of that name is the number pi (as in Flowgorithm).
                if (strtolower($n['name']) === 'pi' && !isset($env['pi'])) {
                    return M_PI;
                }
                $v = self::lookup($env, $n['name']);
                if ($v->value instanceof no_value) {
                    throw new algorithm_error('noinit', ['name' => $v->name]);
                }
                return $v->value;
            case 'idx':
                [, $list, $i, $at] = $this->array_index($n, $env);
                $item = self::element($list, $i);
                if ($item instanceof no_value) {
                    throw new algorithm_error('noinitelement', ['name' => $n['name'], 'index' => $at]);
                }
                return $item;
            case 'fld':
                [$rec, $key, $field] = $this->field_of($n, $env);
                if ($rec->values[$key] instanceof no_value) {
                    throw new algorithm_error('noinitfield', ['name' => $rec->def['name'] . '.' . $field['name']]);
                }
                return $rec->values[$key];
            case 'arr':
                $items = [];
                foreach ($n['items'] as $item) {
                    $items[] = $this->eval_node($item, $env);
                }
                $array = new js_array($items);
                $array->literal = true;
                return $array;
            case 'un':
                $e = $this->eval_node($n['e'], $env);
                if ($e instanceof record && $n['op'] !== '+') {
                    throw new algorithm_error('recordop', ['op' => $n['op']]);
                }
                if ($n['op'] === '-') {
                    return -js::to_number($e);
                }
                return $n['op'] === '!' ? !js::truthy($e) : $e;
            case 'bin':
                $l = $this->eval_node($n['l'], $env);
                if ($n['op'] === '&&') {
                    return js::truthy($l) ? js::truthy($this->eval_node($n['r'], $env)) : false;
                }
                if ($n['op'] === '||') {
                    return js::truthy($l) ? true : js::truthy($this->eval_node($n['r'], $env));
                }
                return self::binary($n['op'], $l, $this->eval_node($n['r'], $env));
            case 'call':
                $args = [];
                foreach ($n['args'] as $arg) {
                    $args[] = $this->eval_node($arg, $env);
                }
                $lname = strtolower($n['name']);
                if (isset($this->funcs[$lname])) {
                    return $this->call_function($this->funcs[$lname], $args);
                }
                if ($lname === 'append') {
                    return $this->append($n, $args, $env);
                }
                if ($lname === 'random') {
                    return floor($this->next_random() * js::to_number($args[0] ?? null));
                }
                if ($lname === 'eof') {
                    if ($this->readfile === null) {
                        throw new algorithm_error('noreadfile');
                    }
                    return $this->readfile['pos'] >= count($this->readfile['lines']);
                }
                if (in_array($lname, self::BUILTINS, true)) {
                    foreach ($args as $a) {
                        if ($a instanceof record) {
                            throw new algorithm_error('recordop', ['op' => $n['name']]);
                        }
                    }
                    return self::builtin($lname, $args);
                }
                throw new algorithm_error('unknownfunction', ['name' => $n['name']]);
            default:
                throw new algorithm_error('badexpression');
        }
    }

    /**
     * Append(a, value): add an element at the end of a one-dimensional array (as append in tiny_algorithm/interpreter).
     *
     * @param array $n the call node
     * @param array $args evaluated arguments
     * @param array $env variables
     * @return null
     */
    protected function append(array $n, array $args, array $env) {
        if (count($n['args']) !== 2) {
            throw new algorithm_error('argcount', ['name' => $n['name'], 'count' => '2']);
        }
        $target = $n['args'][0];
        if (($target['k'] ?? '') !== 'var') {
            throw new algorithm_error('notarray', ['name' => $n['name']]);
        }
        $v = self::lookup($env, $target['name']);
        $isrecord = isset($this->records[strtolower(js::to_string($v->type))]);
        if (($v->dims ?? 0) !== 1 || !($v->value instanceof js_array) || $isrecord) {
            throw new algorithm_error('notarray', ['name' => $target['name']]);
        }
        $count = count($v->value->items) + 1;
        if ($count > self::MAX_ARRAY_SIZE) {
            throw new algorithm_error('arraysize', ['size' => (string) $count, 'max' => (string) self::MAX_ARRAY_SIZE]);
        }
        $this->cells += 1;
        if ($this->cells > self::MAX_CELLS) {
            throw new algorithm_error('memorylimit', ['max' => (string) self::MAX_CELLS]);
        }
        $v->cells = (int) ($v->cells ?? 0) + 1;
        $v->value->items[] = $this->typed($v->type, $args[1], $target['name']);
        return null;
    }

    /**
     * Value of an expression given as text.
     *
     * @param mixed $src expression text
     * @param array $env variables
     * @return mixed
     */
    protected function eval_str($src, array $env) {
        return $this->eval_node($this->ast($src), $env);
    }

    /**
     * Store a value in a variable or array element.
     *
     * @param mixed $target assignment target (text)
     * @param mixed $value value
     * @param array $env variables
     */
    protected function assign($target, $value, array $env): void {
        $t = $this->ast($target);
        if ($t['k'] === 'var') {
            $v = self::lookup($env, $t['name']);
            $v->value = $this->typed($v->type, $value, $t['name']);
        } else if ($t['k'] === 'idx') {
            [$v, $list, $i] = $this->array_index($t, $env);
            $value = $this->typed($v->type, $value, $t['name']);
            if (js::is_integer($i)) {
                $list->items[(int) $i] = $value;
            }
        } else if ($t['k'] === 'fld') {
            [$rec, $key, $field] = $this->field_of($t, $env);
            $rec->values[$key] = self::coerce($field['type'], $value, $rec->def['name'] . '.' . $field['name']);
        } else {
            throw new algorithm_error('badtarget');
        }
    }

    /**
     * Run blocks in order.
     *
     * @param mixed $list blocks
     * @param array $env variables
     * @return array|null ['return', value] when a Return block ran, ['break'] or ['continue'] inside a loop
     */
    protected function run_list($list, array &$env): ?array {
        foreach (is_array($list) ? $list : [] as $b) {
            $r = $this->run_block($b, $env);
            if ($r) {
                return $r;
            }
        }
        return null;
    }

    /**
     * Input block: read the next value.
     *
     * @param array $b block
     * @param array $env variables
     */
    protected function run_input(array $b, array $env): void {
        $t = $this->ast($b['target'] ?? '');
        $type = $t['k'] === 'fld' ? $this->field_of($t, $env)[2]['type'] : self::lookup($env, $t['name'])->type;
        if (isset($this->records[strtolower(js::to_string($type))])) {
            throw new algorithm_error('inputrecord', ['name' => (string) ($b['target'] ?? '')]);
        }
        $text = (string) ($this->input)((string) ($b['target'] ?? ''), (string) $type);
        $this->inputs++;
        $this->assign($b['target'], self::parse_input_value($text, $type), $env);
    }

    /**
     * For block.
     *
     * @param array $b block
     * @param array $env variables
     * @return array|null return marker
     */
    protected function run_for(array $b, array &$env): ?array {
        $start = $this->eval_str($b['start'] ?? '', $env);
        $end = $this->eval_str($b['end'] ?? '', $env);
        $step = self::has_text($b['step'] ?? null) ? $this->eval_str($b['step'], $env) : 1.0;
        if (is_float($step) && $step == 0) {
            throw new algorithm_error('forstepzero');
        }
        $key = strtolower((string) ($b['variable'] ?? ''));
        if (!isset($env[$key])) {
            $env[$key] = (object) ['type' => 'Integer', 'value' => 0.0, 'name' => $b['variable']];
        }
        $up = js::compare($step, 0.0) === 1;
        for ($i = $start; in_array(js::compare($i, $end), $up ? [-1, 0] : [0, 1], true); $i = self::binary('+', $i, $step)) {
            $env[$key]->value = $i;
            $r = $this->run_list($b['body'] ?? [], $env);
            if ($r && $r[0] === 'break') {
                break;
            }
            if ($r && $r[0] !== 'continue') {
                return $r;
            }
            $this->tick();
        }
        return null;
    }

    /**
     * Run one block.
     *
     * @param mixed $b block
     * @param array $env variables
     * @return array|null return marker
     */
    protected function run_block($b, array &$env): ?array {
        $this->tick();
        if (!is_array($b)) {
            return null;
        }
        if ($this->probe !== null && ($b['id'] ?? null) === $this->probe['id']) {
            $this->probe_hit($env);
        }
        switch ($b['type'] ?? '') {
            case 'declare':
                // A second size makes a matrix (rows, columns).
                $size = self::has_text($b['size'] ?? null) ? $this->eval_str($b['size'], $env) : null;
                $size2 = $size !== null && self::has_text($b['size2'] ?? null) ? $this->eval_str($b['size2'], $env) : null;
                $total = $size === null ? 0 : js::to_number($size) * ($size2 === null ? 1 : js::to_number($size2));
                // Each dimension is checked too: a matrix with no columns still makes its rows.
                if ($size !== null && ($total > self::MAX_ARRAY_SIZE || js::to_number($size) > self::MAX_ARRAY_SIZE)) {
                    $shown = $size2 === null ? js::to_string($size) : js::to_string($size) . ' x ' . js::to_string($size2);
                    throw new algorithm_error('arraysize', ['size' => $shown, 'max' => (string) self::MAX_ARRAY_SIZE]);
                }
                $vartype = $b['varType'] ?? null;
                if (
                    self::has_text($vartype) && !in_array($vartype, record::BASIC_TYPES, true) &&
                        !isset($this->records[strtolower(js::to_string($vartype))])
                ) {
                    throw new algorithm_error('unknowntype', ['type' => js::to_string($vartype)]);
                }
                if ($size2 !== null && isset($this->records[strtolower(js::to_string($vartype))])) {
                    throw new algorithm_error('recordmatrix', ['type' => js::to_string($vartype)]);
                }
                $names = array_filter(array_map('trim', explode(',', js::to_string($b['name'] ?? ''))), 'strlen');
                $count = $size === null ? 0 :
                    self::array_length($size) * ($size2 === null ? 1 : self::array_length($size2) + self::ROW_CELLS);
                foreach ($names as $nm) {
                    $this->reserve($env[strtolower($nm)] ?? null, $count);
                    $type = $b['varType'] ?? null;
                    if ($size === null) {
                        $value = $this->initial($type);
                    } else {
                        $length = self::array_length($size);
                        $value = new js_array([]);
                        for ($k = 0; $k < $length; $k++) {
                            if ($size2 === null) {
                                $value->items[$k] = $this->initial($type);
                                continue;
                            }
                            $row = [];
                            for ($c = 0, $width = self::array_length($size2); $c < $width; $c++) {
                                $row[] = $this->initial($type);
                            }
                            $value->items[$k] = new js_array($row);
                        }
                    }
                    $dims = $size === null ? 0 : ($size2 === null ? 1 : 2);
                    $env[strtolower($nm)] = (object) ['name' => $nm, 'type' => $type, 'value' => $value, 'dims' => $dims,
                        'cells' => $count];
                }
                break;
            case 'assign':
                $this->assign($b['target'] ?? '', $this->eval_str($b['expr'] ?? '', $env), $env);
                break;
            case 'input':
                $this->run_input($b, $env);
                break;
            case 'output':
                $v = $this->eval_str($b['expr'] ?? '', $env);
                $text = js::fmt($v) . (($b['newline'] ?? true) === false ? '' : "\n");
                $this->written += js::length($text);
                if ($this->written > self::MAX_OUTPUT) {
                    throw new algorithm_error('outputlimit', ['max' => (string) self::MAX_OUTPUT]);
                }
                $this->output[] = [$text, $this->inputs];
                break;
            case 'if':
                $branch = js::truthy($this->eval_str($b['cond'] ?? '', $env)) ? ($b['then'] ?? []) : ($b['else'] ?? []);
                return $this->run_list($branch, $env);
            case 'switch':
                $val = $this->eval_str($b['expr'] ?? '', $env);
                $cases = is_array($b['cases'] ?? null) ? $b['cases'] : [];
                foreach ($cases as $cs) {
                    if (!is_array($cs)) {
                        continue;
                    }
                    foreach (expr::split_case_values((string) ($cs['value'] ?? '')) as $part) {
                        $cv = $this->eval_str($part, $env);
                        if (js::strict_equals($val, $cv)) {
                            return $this->run_list($cs['body'] ?? [], $env);
                        }
                    }
                }
                return $this->run_list($b['default'] ?? [], $env);
            case 'while':
                while (js::truthy($this->eval_str($b['cond'] ?? '', $env))) {
                    $r = $this->run_list($b['body'] ?? [], $env);
                    if ($r && $r[0] === 'break') {
                        break;
                    }
                    if ($r && $r[0] !== 'continue') {
                        return $r;
                    }
                    $this->tick();
                }
                break;
            case 'dowhile':
                do {
                    $r = $this->run_list($b['body'] ?? [], $env);
                    if ($r && $r[0] === 'break') {
                        break;
                    }
                    if ($r && $r[0] !== 'continue') {
                        return $r;
                    }
                    $this->tick();
                } while (js::truthy($this->eval_str($b['cond'] ?? '', $env)));
                break;
            case 'for':
                return $this->run_for($b, $env);
            case 'call':
                $this->eval_str($b['expr'] ?? '', $env);
                break;
            case 'forward':
            case 'turn':
                // Turtle graphics draws only in the browser; the value is checked as there.
                $this->turtle_number($b[$b['type'] === 'forward' ? 'distance' : 'angle'] ?? '', $env);
                break;
            case 'pen':
            case 'home':
            case 'clear':
                break;
            case 'open':
            case 'read':
            case 'write':
            case 'close':
                $this->run_file($b, $env);
                break;
            case 'return':
                return ['return', self::has_text($b['expr'] ?? null) ? $this->eval_str($b['expr'], $env) : null];
            case 'break':
                return ['break'];
            case 'continue':
                return ['continue'];
        }
        return null;
    }

    /**
     * Call a user function.
     *
     * @param array $fn function model
     * @param array $args argument values
     * @return mixed return value (null when none)
     */
    protected function call_function(array $fn, array $args) {
        $params = $fn['params'] ?? [];
        if (count($args) !== count($params)) {
            throw new algorithm_error('argcount', ['name' => $fn['name'], 'count' => (string)count($params)]);
        }
        if ($this->depth > self::MAX_CALL_DEPTH) {
            throw new algorithm_error('calldepth', ['max' => (string) self::MAX_CALL_DEPTH]);
        }
        $env = [];
        if ($this->depth === 0) {
            $this->topargs = $args;
        }
        foreach ($params as $i => $p) {
            if (empty($p['array'])) {
                if ($args[$i] instanceof js_array) {
                    throw new algorithm_error('argshape', ['name' => $p['name']]);
                }
                $env[strtolower($p['name'])] = (object) ['name' => $p['name'], 'type' => $p['type'] ?? null,
                    'value' => $this->typed($p['type'] ?? null, $args[$i], $p['name'])];
                continue;
            }
            // An array or a matrix is passed by reference; its shape must match the parameter.
            $value = $args[$i];
            if ($value instanceof js_array && $value->literal) {
                self::from_literal($p, $value);
            }
            $dims = empty($p['matrix']) ? 1 : 2;
            if (!($value instanceof js_array)) {
                throw new algorithm_error('notarray', ['name' => $p['name']]);
            }
            if ($value->items && ($value->items[0] instanceof js_array) !== ($dims === 2)) {
                throw new algorithm_error('dimensions', ['name' => $p['name'], 'count' => (string) $dims]);
            }
            $env[strtolower($p['name'])] = (object) ['name' => $p['name'], 'type' => $p['type'] ?? null, 'value' => $value,
                'dims' => $dims];
        }
        $this->depth++;
        try {
            $r = $this->run_list($fn['body'] ?? [], $env);
        } finally {
            $this->depth--;
            foreach ($env as $v) {
                $this->cells -= (int) ($v->cells ?? 0);
            }
        }
        return $r ? ($r[1] ?? null) : null;
    }
}

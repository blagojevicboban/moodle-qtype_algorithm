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

/**
 * Algorithm question definition class.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use qtype_algorithm\local\breakalg;
use qtype_algorithm\local\findbug;
use qtype_algorithm\local\params;
use qtype_algorithm\local\growth;
use qtype_algorithm\local\tester;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

/**
 * Represents an Algorithm question. The response is the algorithm model (base64 encoded JSON) produced by tiny_algorithm.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_algorithm_question extends question_graded_automatically {
    /** @var string the teacher's algorithm (base64 encoded JSON) */
    public $solution = '';

    /** @var string algorithm the students start from (base64 encoded JSON), '' for an empty diagram */
    public $template = '';

    /** @var array tests: inputs, hidden, weight, call (a function test), expected */
    public $tests = [];

    /** @var bool compare only the output after the last input */
    public $afterinput = false;

    /** @var bool compare only the numbers in the output */
    public $numbers = false;

    /** @var array structures the algorithm must use (if, for, while, dowhile, array, matrix) */
    public $structures = [];

    /** @var bool students may run the tests that are not hidden during the attempt */
    public $showtests = true;

    /** @var int 0: share of passed tests (by weight), 1: all tests must pass */
    public $grademethod = 0;

    /** @var bool capital and small letters are the same in the comparison */
    public $ignorecase = false;

    /** @var bool extra spaces do not count in the comparison */
    public $ignorespaces = false;

    /** @var float numbers may differ by this much */
    public $tolerance = 0.0;

    /** @var bool hide the generated code and the file import and export from students */
    public $hidetools = false;

    /** @var bool a Parsons problem: students arrange the blocks of the solution */
    public $parsons = false;

    /** @var int extra wrong blocks of a Parsons problem */
    public $distractors = 0;

    /** @var int number of emptied expressions of a fill-the-gaps problem, 0 for none */
    public $gaps = 0;

    /** @var bool students of a Parsons problem may check the order of their blocks */
    public $ordercheck = false;

    /** @var bool strict initialization: a variable must get a value before it is read */
    public $strictinit = false;

    /** @var float at most this many times the steps of the solution in every test, 0 for no limit */
    public $stepfactor = 0.0;

    /** @var string the fastest growth allowed (on, onlogn, on2), '' for no limit */
    public $maxgrowth = '';

    /** @var int most blocks of the answer, 0 for no limit */
    public $maxblocks = 0;

    /** @var int percent taken from the grade when the answer is not efficient enough */
    public $efficiencypenalty = 50;

    /** @var bool students may ask the AI of the site for hints about errors and failed tests */
    public $aihints = false;

    /** @var bool a prediction question: the student types a value of the algorithm instead of drawing */
    public $predict = false;

    /** @var string id of the block before which the value is read */
    public $predictblock = '';

    /** @var string name of the variable whose value is asked for */
    public $predictvar = '';

    /** @var int the time the block runs (0 for the last time) */
    public $predictnth = 1;

    /** @var string input values of the run, one per line */
    public $predictinputs = '';

    /** @var bool a find-the-bug question: the student sees the solution with one changed expression and finds it */
    public $findbug = false;

    /** @var bool a break-the-algorithm (counterexample) question: the student enters inputs that break the buggy algorithm */
    public $breakalg = false;

    /** @var string parameter variants (one per line, key=value pairs separated by ; or ,) */
    public $paramsets = '';

    /** @var bool whether variant parameters have been applied to this question instance */
    protected $variantapplied = false;

    /** @var string id of the block with the bug */
    public $bugblock = '';

    /** @var string field of the block the bug changed */
    public $bugfield = '';

    /** @var string the changed text of that field */
    public $bugtext = '';

    /** @var bool the student also types the fix (half of the mark for the block, half for a fix that passes the tests) */
    public $bugfix = false;

    /** @var array whether the fix of a response passes the tests, by fix */
    protected $fixcache = [];

    /** Longest value a student may type in a prediction question. */
    const MAX_PREDICT_LENGTH = 200;

    /** @var string variables (columns) of a trace table, separated by commas */
    public $tracevars = '';

    /** @var int rows of a trace table (the first runs of the block), 0 for a prediction of one value */
    public $tracerows = 0;

    /** @var array|null the cells of a trace table, computed once: rows of values and the error */
    protected $traced = null;

    /** @var array|null the value of a prediction question, computed once: value and error */
    protected $predicted = null;

    /** @var array efficiency problems by response */
    protected $efficiencycache = [];

    /** @var array results by response, so that grading and feedback run the tests once */
    protected $resultcache = [];

    /** @var array the last decoded response: its text, the model and the number of blocks */
    protected $decoded = ['answer' => null, 'model' => null, 'blocks' => 0];

    /** Longest stored response (base64 encoded JSON) that is decoded. */
    const MAX_ANSWER_LENGTH = 500000;

    /** Most blocks a response may have. */
    const MAX_BLOCKS = 2000;

    /** Deepest JSON nesting of a response (blocks inside loops and branches). */
    const MAX_DEPTH = 64;

    /**
     * Code languages for the views of this question: the site and the course, and the language of the question (chosen
     * with its solution), which comes before the course unless the course forces its own.
     *
     * @param \context $context where the question is shown
     * @return array as tiny_algorithm\local\code_language::for_context
     */
    public function code_config(\context $context): array {
        $config = \tiny_algorithm\local\code_language::for_context($context);
        $solution = self::decode_answer($this->solution);
        $lang = is_array($solution) ? (string) ($solution['codeLang'] ?? '') : '';
        if (!$config['force'] && in_array($lang, $config['allowed'], true)) {
            $config['default'] = $lang;
            $config['force'] = true;
            $config['lock'] = $config['lock'] || !empty($solution['codeLock']);
        }
        // AI hints only in a question that allows them; the service checks the question again.
        $config['ai'] = !empty($config['ai']) && $this->aihints;
        // The question decides strict initialization; the editor does not offer to change it.
        $config['strict'] = (bool) $this->strictinit;
        $config['strictForce'] = true;
        if ($config['ai']) {
            $config['questionid'] = (int) $this->id;
            $config['task'] = \core_text::substr(trim(html_to_text($this->questiontext, 0, false)), 0, 2000);
        }
        return $config;
    }

    /**
     * Number of parameterized variants defined for this question.
     *
     * @return int
     */
    public function get_num_variants() {
        $variants = params::parse($this->paramsets);
        return max(1, count($variants));
    }

    /**
     * Apply a parameter variant map to the question text, solution, template, tests and bug/predict fields.
     *
     * @param array $map [key => value]
     */
    protected function apply_variant_params(array $map): void {
        if (!$map || $this->variantapplied) {
            return;
        }
        $this->variantapplied = true;
        $this->questiontext = params::substitute_text($this->questiontext, $map);
        $this->solution = params::substitute_encoded($this->solution, $map);
        $this->template = params::substitute_encoded($this->template, $map);
        $this->predictinputs = params::substitute_text($this->predictinputs, $map);
        $this->bugtext = params::substitute_text($this->bugtext, $map);
        $this->tests = params::substitute_tests($this->tests, $map, $this->solution, $this->check_options(), $this->strictinit);
    }

    /**
     * A Parsons problem gets its blocks in a random order when the attempt starts, a fill-the-gaps problem its gaps;
     * parameterized questions pick their variant here and keep it in the attempt.
     *
     * @param question_attempt_step $step the first step of the attempt
     * @param int $variant variant number
     */
    public function start_attempt(question_attempt_step $step, $variant) {
        $variants = params::parse($this->paramsets);
        if ($variants) {
            $idx = max(0, ((int) $variant - 1) % count($variants));
            $map = $variants[$idx];
            $step->set_qt_var('_variantparams', json_encode($map, JSON_UNESCAPED_UNICODE));
            $this->apply_variant_params($map);
        }
        if ($this->parsons) {
            $seed = random_int(1, 2147483646);
            $step->set_qt_var('_parsons', \qtype_algorithm\local\parsons::build($this->solution, $this->distractors, $seed));
        } else if ($this->gaps > 0) {
            $seed = random_int(1, 2147483646);
            $step->set_qt_var('_gaps', \qtype_algorithm\local\gaps::build($this->solution, $this->gaps, $seed));
        }
    }

    /**
     * Restore variant parameters when an existing attempt is loaded.
     *
     * @param question_attempt_step $step the first step
     */
    public function apply_attempt_state(question_attempt_step $step) {
        parent::apply_attempt_state($step);
        $raw = (string) $step->get_qt_var('_variantparams');
        if ($raw !== '') {
            $map = json_decode($raw, true);
            if (is_array($map)) {
                $this->apply_variant_params($map);
            }
        }
    }

    /**
     * The algorithm a student starts from: the blocks of a Parsons problem, the solution with gaps, else the template.
     *
     * @param question_attempt $qa the attempt
     * @return string base64 encoded JSON, '' for an empty diagram
     */
    public function start_program(question_attempt $qa): string {
        if ($this->parsons) {
            $start = (string) $qa->get_step(0)->get_qt_var('_parsons');
            if ($start !== '') {
                return $start;
            }
            // An attempt started before the question became a Parsons problem.
            $seed = (int) $qa->get_database_id();
            return \qtype_algorithm\local\parsons::build($this->solution, $this->distractors, $seed);
        }
        if ($this->gaps > 0) {
            $start = (string) $qa->get_step(0)->get_qt_var('_gaps');
            // An attempt started before the question became a fill-the-gaps problem gets gaps chosen by its id.
            return $start !== '' ? $start
                : \qtype_algorithm\local\gaps::build($this->solution, $this->gaps, (int) $qa->get_database_id());
        }
        return $this->template;
    }

    /**
     * Is the question graded automatically (it has a solution and tests)?
     *
     * @return bool
     */
    public function has_tests(): bool {
        return !$this->predict && !$this->findbug && !$this->breakalg && $this->tests &&
            self::decode_answer($this->solution) !== null;
    }

    /**
     * Questions with tests use the quiz behaviour, the others are graded manually.
     *
     * @param question_attempt $qa the attempt
     * @param string $preferredbehaviour the quiz behaviour
     * @return question_behaviour
     */
    public function make_behaviour(question_attempt $qa, $preferredbehaviour) {
        if (!$this->predict && !$this->findbug && !$this->breakalg && !$this->has_tests()) {
            return question_engine::make_behaviour('manualgraded', $qa, $preferredbehaviour);
        }
        return parent::make_behaviour($qa, $preferredbehaviour);
    }

    /**
     * What is compared in the tests.
     *
     * @return array
     */
    public function check_options(): array {
        return ['afterinput' => (bool) $this->afterinput, 'numbers' => (bool) $this->numbers,
            'ignorecase' => (bool) $this->ignorecase, 'ignorespaces' => (bool) $this->ignorespaces,
            'tolerance' => (float) $this->tolerance];
    }

    /**
     * Required structures the response does not use.
     *
     * @param array $response the response
     * @return string[]
     */
    public function missing_structures(array $response): array {
        $model = $this->decode_response($response);
        return array_values(array_diff($this->structures, $model ? tester::structures($model) : []));
    }

    /**
     * Does the question set an efficiency condition (steps, growth or blocks)?
     *
     * @return bool
     */
    public function has_efficiency(): bool {
        return $this->stepfactor > 0 || $this->maxgrowth !== '' || $this->maxblocks > 0;
    }

    /**
     * Most steps the answer may take in a test.
     *
     * @param array $tc test with the steps of the solution
     * @return int|null null when there is no limit
     */
    public function step_limit(array $tc): ?int {
        if (!($this->stepfactor > 0) || !isset($tc['steps']) || !is_numeric($tc['steps'])) {
            return null;
        }
        return (int) ceil($this->stepfactor * max(1, (int) $tc['steps']));
    }

    /**
     * The growth of a response, measured once (the cache keeps it for the review).
     *
     * @param array $model the decoded response
     * @param string $answer the response as stored
     * @return string|null growth key, null when it cannot be measured
     */
    protected function measured_growth(array $model, string $answer): ?string {
        $cache = \cache::make('qtype_algorithm', 'results');
        $key = sha1(json_encode(['growth', get_config('qtype_algorithm', 'version'), $answer]));
        $found = $cache->get($key);
        if (!is_array($found)) {
            $points = growth::measure($model);
            $found = ['key' => $points === null ? null : growth::classify($points)];
            $cache->set($key, $found);
        }
        return $found['key'];
    }

    /**
     * What makes a response not efficient enough: too many steps in a test, a growth faster than allowed, too many
     * blocks.
     *
     * @param array $response the response
     * @return array [['problem' => steps|growth|growthunknown|blocks, 'a' => values for the message]]
     */
    public function efficiency_problems(array $response): array {
        $answer = (string) ($response['answer'] ?? '');
        if (!$this->has_efficiency()) {
            return [];
        }
        if (array_key_exists($answer, $this->efficiencycache)) {
            return $this->efficiencycache[$answer];
        }
        $problems = [];
        $model = $this->is_too_large($response) ? null : $this->decode_response($response);
        if ($model) {
            if ($this->maxblocks > 0 && $this->decoded['blocks'] > $this->maxblocks) {
                $problems[] = ['problem' => 'blocks', 'a' => ['blocks' => $this->decoded['blocks'], 'max' => $this->maxblocks]];
            }
            $results = $this->test_results($response);
            foreach (array_values($this->tests) as $i => $tc) {
                $limit = $this->step_limit($tc);
                $steps = $results[$i]['steps'] ?? null;
                if ($limit !== null && empty($results[$i]['error']) && $steps !== null && $steps > $limit) {
                    $problems[] = ['problem' => 'steps', 'a' => ['n' => $i + 1, 'steps' => $steps, 'max' => $limit]];
                }
            }
            if ($this->maxgrowth !== '') {
                $key = $this->measured_growth($model, $answer);
                if ($key === null) {
                    $problems[] = ['problem' => 'growthunknown', 'a' => []];
                } else if (!growth::within($key, $this->maxgrowth)) {
                    $problems[] = ['problem' => 'growth', 'a' => ['growth' => $key, 'max' => $this->maxgrowth]];
                }
            }
        }
        $this->efficiencycache[$answer] = $problems;
        return $problems;
    }

    /**
     * Run the tests against a response.
     *
     * @param array $response the response
     * @return array results of tester::run_tests, empty when the response is not an algorithm
     */
    public function test_results(array $response): array {
        $answer = (string) ($response['answer'] ?? '');
        if (!array_key_exists($answer, $this->resultcache)) {
            $model = $this->is_too_large($response) ? null : $this->decode_response($response);
            $this->resultcache[$answer] = $model ? $this->cached_results($model, $answer) : [];
        }
        return $this->resultcache[$answer];
    }

    /**
     * Test results from the cache, or from running the tests (the review of an attempt then does not run them again).
     *
     * @param array $model the decoded response
     * @param string $answer the response as stored
     * @return array results of tester::run_tests
     */
    protected function cached_results(array $model, string $answer): array {
        $cache = \cache::make('qtype_algorithm', 'results');
        // The messages are in the user's language, and a new version of the plugin may give other results.
        // The tests read the files of the question (its solution), not files a student changed in the answer.
        $solution = self::decode_answer($this->solution);
        $files = is_array($solution['files'] ?? null) ? $solution['files'] : [];
        $model['files'] = $files;
        // The question decides strict initialization, not the answer.
        if ($this->strictinit) {
            $model['strictInit'] = true;
        } else {
            unset($model['strictInit']);
        }
        $key = sha1(json_encode([get_config('qtype_algorithm', 'version'), current_language(), (bool) $this->strictinit,
            $this->tests, $this->check_options(), $files, $answer]));
        $results = $cache->get($key);
        if (!is_array($results)) {
            $results = tester::run_tests($model, $this->tests, $this->check_options(), get_string('noinput', 'qtype_algorithm'));
            $cache->set($key, $results);
        }
        return $results;
    }

    /**
     * Weight of a test in the grade (1 when the teacher did not set one).
     *
     * @param array $tc test
     * @return float
     */
    public static function test_weight(array $tc): float {
        return isset($tc['weight']) && is_numeric($tc['weight']) && $tc['weight'] >= 0 ? (float) $tc['weight'] : 1.0;
    }

    /**
     * Grade: the share of passed tests by their weight (or all or nothing); 0 when a required structure is missing, and
     * less by the efficiency penalty when the answer is not efficient enough.
     *
     * @param array $response the response
     * @return array [fraction, state]
     */
    public function grade_response(array $response) {
        if ($this->is_trace()) {
            $graded = $this->trace_grade($response);
            $fraction = $graded['total'] ? $graded['right'] / $graded['total'] : 0;
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        if ($this->predict) {
            $right = $this->predict_right((string) ($response['answer'] ?? ''));
            return [$right ? 1 : 0, question_state::graded_state_for_fraction($right ? 1 : 0)];
        }
        if ($this->findbug) {
            $fraction = $this->findbug_fraction($response);
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        if ($this->breakalg) {
            $fraction = $this->breakalg_fraction($response);
            return [$fraction, question_state::graded_state_for_fraction($fraction)];
        }
        $results = $this->test_results($response);
        $passed = 0;
        $weight = 0.0;
        $total = 0.0;
        foreach (array_values($this->tests) as $i => $tc) {
            $total += self::test_weight($tc);
            if (!empty($results[$i]['pass'])) {
                $passed++;
                $weight += self::test_weight($tc);
            }
        }
        $fraction = $total > 0 ? $weight / $total : 0;
        if ($this->grademethod && $passed < count($this->tests)) {
            $fraction = 0;
        }
        if ($this->missing_structures($response)) {
            $fraction = 0;
        }
        if ($fraction > 0 && $this->locked_changed($response)) {
            $fraction = 0;
        }
        if ($fraction > 0 && $this->efficiency_problems($response)) {
            $fraction *= 1 - max(0, min(100, $this->efficiencypenalty)) / 100;
        }
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * Does the starting template have locked blocks?
     *
     * @return bool
     */
    public function has_locked_blocks(): bool {
        $model = $this->template === '' || $this->parsons || $this->gaps > 0 ? null : self::decode_answer($this->template);
        return !empty($model) && !empty(\qtype_algorithm\local\locked::blocks_of($model));
    }

    /**
     * Did the student change, move out or delete a locked block of the template?
     *
     * @param array $response the response
     * @return bool
     */
    public function locked_changed(array $response): bool {
        if ($this->template === '' || $this->parsons || $this->gaps > 0) {
            return false;
        }
        $bad = \qtype_algorithm\local\locked::violations(self::decode_answer($this->template), $this->decode_response($response));
        return !empty($bad);
    }

    /**
     * For the response analysis of the quiz statistics: whether the response passed every test.
     *
     * @param array $response the response
     * @return array test index => question_classified_response
     */
    public function classify_response(array $response) {
        if (!$this->has_tests()) {
            return [];
        }
        $results = $this->is_gradable_response($response) ? $this->test_results($response) : [];
        $parts = [];
        foreach (array_keys(array_values($this->tests)) as $i) {
            if (!isset($results[$i])) {
                $parts[$i] = question_classified_response::no_response();
            } else if ($results[$i]['pass']) {
                $parts[$i] = new question_classified_response('pass', get_string('testpassed', 'qtype_algorithm', $i + 1), 1);
            } else if ($results[$i]['error'] !== null) {
                $parts[$i] = new question_classified_response('error', get_string('testerror', 'qtype_algorithm', $i + 1), 0);
            } else {
                $parts[$i] = new question_classified_response('fail', get_string('testfailed', 'qtype_algorithm', $i + 1), 0);
            }
        }
        return $parts;
    }

    /**
     * The only response variable is the encoded algorithm.
     *
     * @return array
     */
    public function get_expected_data() {
        return $this->findbug ? ['answer' => PARAM_RAW, 'fix' => PARAM_RAW] : ['answer' => PARAM_RAW];
    }

    /**
     * Decode a stored response into the algorithm model.
     *
     * @param string $answer base64 encoded JSON
     * @return array|null the model, or null when it is empty or invalid
     */
    public static function decode_answer(string $answer): ?array {
        if ($answer === '' || strlen($answer) > self::MAX_ANSWER_LENGTH) {
            return null;
        }
        $json = base64_decode($answer, true);
        $model = $json === false ? null : json_decode($json, true, self::MAX_DEPTH);
        if (!is_array($model) || empty($model['functions']) || !is_array($model['functions'])) {
            return null;
        }
        return $model;
    }

    /**
     * Count the blocks of a statement list, including nested ones.
     *
     * @param array $list list of blocks
     * @return int
     */
    protected static function count_blocks(array $list): int {
        $count = 0;
        foreach ($list as $block) {
            if (!is_array($block)) {
                continue;
            }
            $count++;
            foreach (['then', 'else', 'body', 'default'] as $child) {
                if (!empty($block[$child]) && is_array($block[$child])) {
                    $count += self::count_blocks($block[$child]);
                }
            }
            if (!empty($block['cases']) && is_array($block['cases'])) {
                foreach ($block['cases'] as $cs) {
                    if (is_array($cs) && !empty($cs['body']) && is_array($cs['body'])) {
                        $count += self::count_blocks($cs['body']);
                    }
                }
            }
        }
        return $count;
    }

    /**
     * Number of blocks of an algorithm, in all its functions.
     *
     * @param array $model algorithm model
     * @return int
     */
    public static function blocks_of(array $model): int {
        $count = 0;
        foreach ($model['functions'] ?? [] as $function) {
            $count += is_array($function) ? self::count_blocks($function['body'] ?? []) : 0;
        }
        return $count;
    }

    /**
     * Number of blocks in a response.
     *
     * @param array $response the response
     * @return int
     */
    protected function blocks_in_response(array $response): int {
        $this->decode_response($response);
        return $this->decoded['blocks'];
    }

    /**
     * Decode a response once: the question asks for the model and the number of blocks many times in a request.
     *
     * @param array $response the response
     * @return array|null the model, or null when it is empty or invalid
     */
    protected function decode_response(array $response): ?array {
        $answer = (string) ($response['answer'] ?? '');
        if ($this->decoded['answer'] !== $answer) {
            $model = self::decode_answer($answer);
            $this->decoded = ['answer' => $answer, 'model' => $model, 'blocks' => $model ? self::blocks_of($model) : 0];
        }
        return $this->decoded['model'];
    }

    /**
     * Short text summary of the response, used in reports.
     *
     * @param array $response the response
     * @return string|null
     */
    public function summarise_response(array $response) {
        if ($this->findbug) {
            return $this->findbug_summary($response);
        }
        if ($this->breakalg) {
            $val = trim((string) ($response['answer'] ?? ''));
            return $val === '' ? null : str_replace(["\r\n", "\r", "\n"], ', ', $val);
        }
        if ($this->is_trace()) {
            $summary = \qtype_algorithm\local\trace::summary((string) ($response['answer'] ?? ''));
            return trim($summary, '; ,') === '' ? null : $summary;
        }
        if ($this->predict) {
            $answer = trim((string) ($response['answer'] ?? ''));
            return $answer === '' ? null : $answer;
        }
        $model = $this->decode_response($response);
        if (!$model) {
            return null;
        }
        return get_string('responsesummary', 'qtype_algorithm', (object) [
            'blocks' => $this->blocks_in_response($response),
            'functions' => count($model['functions']),
        ]);
    }

    /**
     * A summary cannot be turned back into a response.
     *
     * @param string $summary the summary
     * @return array
     */
    public function un_summarise_response(string $summary) {
        return $this->predict && !$this->is_trace() && $summary !== '' ? ['answer' => $summary] : [];
    }

    /**
     * The teacher's solution, when there is one.
     *
     * @return array|null
     */
    public function get_correct_response() {
        if ($this->findbug) {
            $model = self::decode_answer($this->solution);
            $block = $model ? findbug::block($model, $this->bugblock) : null;
            return $block ? ['answer' => $this->bugblock,
                'fix' => json_encode(findbug::fields_of($block), JSON_UNESCAPED_UNICODE)] : null;
        }
        if ($this->breakalg) {
            $example = $this->breakalg_example();
            return $example === null ? null : ['answer' => $example];
        }
        if ($this->is_trace()) {
            $rows = $this->trace_cells()['rows'];
            return $rows ? ['answer' => json_encode($rows, JSON_UNESCAPED_UNICODE)] : null;
        }
        if ($this->predict) {
            $value = $this->predict_value()['value'];
            return $value === null ? null : ['answer' => $value];
        }
        return self::decode_answer($this->solution) ? ['answer' => $this->solution] : null;
    }

    /**
     * A response is complete when the diagram has at least one block and is not too large.
     *
     * @param array $response the response
     * @return bool
     */
    public function is_complete_response(array $response) {
        if ($this->findbug) {
            $id = (string) ($response['answer'] ?? '');
            $buggy = $id === '' || $this->is_too_large($response) ? null : $this->buggy_model();
            return $buggy !== null && findbug::block($buggy, $id) !== null;
        }
        if ($this->breakalg) {
            return trim((string) ($response['answer'] ?? '')) !== '' && !$this->is_too_large($response);
        }
        if ($this->is_trace()) {
            $cells = array_merge(...\qtype_algorithm\local\trace::rows_of((string) ($response['answer'] ?? '')) ?: [[]]);
            $filled = array_filter($cells, fn($c) => $c !== '');
            return $filled && !$this->is_too_large($response);
        }
        if ($this->predict) {
            return trim((string) ($response['answer'] ?? '')) !== '' && !$this->is_too_large($response);
        }
        return $this->blocks_in_response($response) > 0 && !$this->is_too_large($response);
    }

    /**
     * Is the response larger than the question type accepts?
     *
     * @param array $response the response
     * @return bool
     */
    public function is_too_large(array $response): bool {
        if ($this->findbug) {
            return strlen((string) ($response['answer'] ?? '')) > 64 ||
                strlen((string) ($response['fix'] ?? '')) > findbug::MAX_FIX_LENGTH;
        }
        if ($this->breakalg) {
            return mb_strlen((string) ($response['answer'] ?? '')) > breakalg::MAX_INPUT_LENGTH;
        }
        if ($this->is_trace()) {
            return strlen((string) ($response['answer'] ?? '')) > \qtype_algorithm\local\trace::MAX_ANSWER_LENGTH;
        }
        if ($this->predict) {
            return mb_strlen((string) ($response['answer'] ?? '')) > self::MAX_PREDICT_LENGTH;
        }
        return strlen((string) ($response['answer'] ?? '')) > self::MAX_ANSWER_LENGTH ||
            $this->blocks_in_response($response) > self::MAX_BLOCKS;
    }

    /**
     * The same rule decides whether a response can be graded.
     *
     * @param array $response the response
     * @return bool
     */
    public function is_gradable_response(array $response) {
        return $this->is_complete_response($response);
    }

    /**
     * Message shown when the response is not complete.
     *
     * @param array $response the response
     * @return string
     */
    public function get_validation_error(array $response) {
        if ($this->findbug) {
            return $this->is_complete_response($response) ? '' : get_string('pleasefindbug', 'qtype_algorithm');
        }
        if ($this->breakalg) {
            return $this->is_too_large($response) ? get_string('breakalgtoolong', 'qtype_algorithm', breakalg::MAX_INPUT_LENGTH)
                : ($this->is_complete_response($response) ? '' : get_string('pleasebreakalg', 'qtype_algorithm'));
        }
        if ($this->is_trace()) {
            return $this->is_too_large($response) ? get_string('toolarge', 'qtype_algorithm', self::MAX_BLOCKS)
                : ($this->is_complete_response($response) ? '' : get_string('pleasetrace', 'qtype_algorithm'));
        }
        if ($this->predict) {
            return $this->is_too_large($response) ? get_string('predicttoolong', 'qtype_algorithm', self::MAX_PREDICT_LENGTH)
                : ($this->is_complete_response($response) ? '' : get_string('pleasepredict', 'qtype_algorithm'));
        }
        if ($this->is_too_large($response)) {
            return get_string('toolarge', 'qtype_algorithm', self::MAX_BLOCKS);
        }
        return $this->is_complete_response($response) ? '' : get_string('pleasedrawalgorithm', 'qtype_algorithm');
    }

    /**
     * The value the solution has before the asked block runs, with the error that stopped the run (if any).
     *
     * @return array ['value' => text or null, 'error' => message or null]
     */
    public function predict_value(): array {
        if ($this->predicted === null) {
            $model = self::decode_answer($this->solution);
            $this->predicted = $model ? \qtype_algorithm\local\tester::value_before(
                $model,
                $this->predictinputs,
                $this->predictblock,
                $this->predictvar,
                $this->predictnth
            ) : ['value' => null, 'error' => null];
        }
        return $this->predicted;
    }

    /**
     * Is this a trace table (a prediction question with rows and variables)?
     *
     * @return bool
     */
    public function is_trace(): bool {
        return $this->predict && $this->tracerows > 0 && trim($this->tracevars) !== '';
    }

    /**
     * The variables (columns) of the trace table.
     *
     * @return string[]
     */
    public function trace_variables(): array {
        return \qtype_algorithm\local\trace::variables($this->tracevars);
    }

    /**
     * The values the solution has in each row of the trace table.
     *
     * @return array ['rows' => rows of texts, 'error' => message or null]
     */
    public function trace_cells(): array {
        if ($this->traced === null) {
            $model = self::decode_answer($this->solution);
            $this->traced = $model ? \qtype_algorithm\local\trace::cells(
                $model,
                $this->predictinputs,
                $this->predictblock,
                $this->trace_variables(),
                $this->tracerows
            ) : ['rows' => [], 'error' => null];
        }
        return $this->traced;
    }

    /**
     * Grade a response of a trace table cell by cell.
     *
     * @param array $response the response
     * @return array ['right' => cells right, 'total' => cells, 'cells' => rows of true / false]
     */
    public function trace_grade(array $response): array {
        return \qtype_algorithm\local\trace::grade(
            $this->trace_cells()['rows'],
            (string) ($response['answer'] ?? ''),
            $this->check_options()
        );
    }

    /**
     * Is the typed value the one the solution has?
     *
     * @param string $answer the student's value
     * @return bool
     */
    public function predict_right(string $answer): bool {
        $value = $this->predict_value()['value'];
        return $value !== null && \qtype_algorithm\local\tester::same_value($value, $answer, $this->check_options());
    }

    /**
     * Two responses are the same when the encoded algorithms are equal.
     *
     * @param array $prevresponse the previous response
     * @param array $newresponse the new response
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse) {
        return question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, 'answer') &&
            question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, 'fix');
    }

    /**
     * The algorithm students see in a find-the-bug question: the solution with the changed field.
     *
     * @return array|null null when the solution or the block is missing
     */
    public function buggy_model(): ?array {
        $model = self::decode_answer($this->solution);
        if (!$model || $this->bugblock === '' || $this->bugfield === '') {
            return null;
        }
        unset($model['codeLock']);
        return findbug::with_fields($model, $this->bugblock, [$this->bugfield => $this->bugtext]);
    }

    /**
     * The algorithm with the bug, base64 encoded JSON for the browser.
     *
     * @return string '' when there is none
     */
    public function buggy_program(): string {
        $model = $this->buggy_model();
        $json = $model ? json_encode($model, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : false;
        return $json === false ? '' : base64_encode($json);
    }

    /**
     * Did the student choose the block with the bug, and does their fix make every test pass?
     *
     * @param array $response the response
     * @return array ['block' => bool, 'fix' => bool|null (null without a fix to check: not asked for, or a wrong block)]
     */
    public function findbug_result(array $response): array {
        $block = $this->bugblock !== '' && (string) ($response['answer'] ?? '') === $this->bugblock;
        if (!$block || !$this->bugfix) {
            return ['block' => $block, 'fix' => null];
        }
        $fields = findbug::decode_fix((string) ($response['fix'] ?? ''));
        $key = json_encode($fields);
        if (!array_key_exists($key, $this->fixcache)) {
            $buggy = $this->buggy_model();
            $fixed = $buggy && $fields ? findbug::with_fields($buggy, $this->bugblock, $fields) : null;
            $pass = false;
            if ($fixed && $this->tests) {
                $results = $this->cached_results($fixed, 'findbug:' . $key);
                $pass = count(array_filter($results, fn($r) => $r['pass'])) === count($this->tests);
            }
            $this->fixcache[$key] = $pass;
        }
        return ['block' => true, 'fix' => $this->fixcache[$key]];
    }

    /**
     * The mark of a find-the-bug response: the right block (half of the mark when a fix is asked for) and a fix that
     * passes every test (the other half).
     *
     * @param array $response the response
     * @return float
     */
    public function findbug_fraction(array $response): float {
        $result = $this->findbug_result($response);
        if (!$result['block']) {
            return 0.0;
        }
        return $this->bugfix && !$result['fix'] ? 0.5 : 1.0;
    }

    /**
     * Summary of a find-the-bug response for the reports: the kind of the chosen block and the fix.
     *
     * @param array $response the response
     * @return string|null
     */
    protected function findbug_summary(array $response): ?string {
        $id = (string) ($response['answer'] ?? '');
        $buggy = $id === '' ? null : $this->buggy_model();
        $block = $buggy ? findbug::block($buggy, $id) : null;
        if (!$block) {
            return null;
        }
        $parts = [get_string('findbugsummary', 'qtype_algorithm', s((string) ($block['type'] ?? '')))];
        foreach (findbug::decode_fix((string) ($response['fix'] ?? '')) as $field => $value) {
            $parts[] = $field . ': ' . $value;
        }
        return implode('; ', $parts);
    }

    /**
     * Evaluate a student's counterexample response against the solution and buggy algorithm.
     *
     * @param array $response the response
     * @return array result of breakalg::evaluate()
     */
    public function breakalg_result(array $response): array {
        $solution = self::decode_answer($this->solution);
        $buggy = $this->buggy_model();
        if (!$solution || !$buggy) {
            return ['valid' => false, 'status' => 'invalid', 'expected' => '', 'actual' => '', 'error' => null,
                'solutionerror' => ''];
        }
        return breakalg::evaluate($solution, $buggy, (string) ($response['answer'] ?? ''), $this->check_options());
    }

    /**
     * Grade of a break-the-algorithm response: 1.0 for a valid counterexample, 0.0 otherwise.
     *
     * @param array $response the response
     * @return float
     */
    public function breakalg_fraction(array $response): float {
        return $this->breakalg_result($response)['valid'] ? 1.0 : 0.0;
    }

    /**
     * An example counterexample input from the teacher's tests, if any test detects the bug.
     *
     * @return string|null
     */
    public function breakalg_example(): ?string {
        $solution = self::decode_answer($this->solution);
        $buggy = $this->buggy_model();
        if (!$solution || !$buggy || !$this->tests) {
            return null;
        }
        return breakalg::example_input($solution, $buggy, $this->tests, $this->check_options());
    }
}

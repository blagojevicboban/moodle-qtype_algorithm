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
 * Builds exercise.json: the Parsons and fill-the-gaps problems and the Check order results that tiny_algorithm makes in the
 * browser. The PHP of this plugin must give the same (tests/local/exercise_parity_test.php).
 *
 * node --import <tiny>/tests/register.mjs tests/fixtures/make_exercise.mjs [<tiny dir>]
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {writeFileSync} from 'node:fs';
import {dirname, join, resolve} from 'node:path';
import {fileURLToPath, pathToFileURL} from 'node:url';

const here = dirname(fileURLToPath(import.meta.url));
const tiny = resolve(process.argv[2] || join(here, '../../../moodle-tiny_algorithm'));
const load = (name) => import(pathToFileURL(join(tiny, `amd/src/${name}.js`)).href);
const {buildParsons, buildGaps} = await load('exercise-lazy');
const {checkOrder} = await load('order-lazy');
const {TEMPLATES} = await load('templates-lazy');

const solutions = ['sum_n', 'gcd', 'bubble_sort', 'quick_sort', 'linear_search', 'fibonacci_rec'].map((id) => {
    const program = TEMPLATES.find((t) => t.id === id).build();
    let n = 0;
    // Short, fixed ids.
    return JSON.parse(JSON.stringify(program, (key, value) => (key === 'id' ? `b${++n}` : value)));
});
const cases = solutions.flatMap((solution, i) => [1, 7, 2000000000].map((seed) => {
    const parsons = buildParsons(solution, seed);
    const gaps = 1 + ((i + seed) % 4);
    return {name: `${solution.name} seed ${seed}`, solution, seed, parsons, gaps, filled: buildGaps(solution, gaps, seed),
        order: checkOrder(parsons, solution), solved: checkOrder(solution, solution)};
}));
writeFileSync(join(here, 'exercise.json'), JSON.stringify(cases) + '\n');
console.log(cases.length, 'cases');

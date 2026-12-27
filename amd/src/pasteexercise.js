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
 * "Paste exercise" of the question form: what the Algorithm editor of TinyMCE copied with "Copy for a question" fills
 * the solution and the options of a Parsons or fill-the-gaps question.
 *
 * @module     qtype_algorithm/pasteexercise
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {deserialize} from 'tiny_algorithm/model';
import {getStrings} from 'core/str';

/**
 * The exercise of a copied text.
 *
 * @param {string} text
 * @returns {?{program: Object, parsons: boolean, distractors: number, gaps: number, ordercheck: boolean}} null when the
 *     text is not an exercise
 */
export const parse = (text) => {
    try {
        const data = JSON.parse(text);
        const program = data && data.algorithmExercise === 1 ? deserialize(data.solution) : null;
        if (!program) {
            return null;
        }
        const parsons = data.kind === 'parsons';
        const within = (value, most) => Math.max(0, Math.min(most, Math.floor(Number(value)) || 0));
        const spec = {};
        if (parsons && Array.isArray(data.distractorBlocks) && data.distractorBlocks.length) {
            spec.distractors = data.distractorBlocks.slice(0, 5);
        }
        if (!parsons && Array.isArray(data.gapFields) && data.gapFields.length) {
            spec.gaps = data.gapFields.slice(0, 10);
        }
        if (Object.keys(spec).length) {
            program.exerciseSpec = spec;
        } else {
            delete program.exerciseSpec;
        }
        return {program, parsons, distractors: parsons ? within(data.distractors, 5) : 0,
            gaps: parsons ? 0 : Math.max(1, within(data.gaps, 10)), ordercheck: parsons && Boolean(data.ordercheck)};
    } catch (e) {
        return null;
    }
};

/**
 * Set a field of the form and tell the form, so dependent fields show or hide.
 *
 * @param {string} selector
 * @param {function(HTMLElement)} set
 */
const fill = (selector, set) => {
    const field = document.querySelector(selector);
    if (field) {
        set(field);
        field.dispatchEvent(new Event('change', {bubbles: true}));
    }
};

/**
 * Add the button to the form.
 *
 * @param {HTMLElement} host where the button goes
 * @param {Object} solution the editor of the solution (AlgorithmEditor)
 */
export const setup = async(host, solution) => {
    const [label, here, bad, done] = await getStrings(['pasteexercise', 'pasteexercisehere', 'pasteexercisebad',
        'pasteexercisedone'].map((key) => ({key, component: 'qtype_algorithm'})));
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'btn btn-secondary btn-sm mb-2';
    button.textContent = label;
    button.setAttribute('aria-expanded', 'false');
    // A box to paste into: it works without permission to read the clipboard.
    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'form-control mb-2';
    input.setAttribute('aria-label', here);
    input.placeholder = here;
    input.hidden = true;
    const status = document.createElement('div');
    status.setAttribute('role', 'status');
    status.className = 'small mb-2';
    host.append(button, input, status);
    button.addEventListener('click', () => {
        input.hidden = !input.hidden;
        button.setAttribute('aria-expanded', String(!input.hidden));
        status.textContent = '';
        if (!input.hidden) {
            input.focus();
        }
    });
    // Enter must not send the whole form.
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
        }
    });
    input.addEventListener('input', () => {
        const made = parse(input.value.trim());
        if (!made) {
            status.textContent = input.value.trim() ? bad : '';
            return;
        }
        solution.setProgram(made.program);
        fill('input[type="checkbox"][name="parsons"]', (field) => {
            field.checked = made.parsons;
        });
        fill('select[name="distractors"]', (field) => {
            field.value = String(made.distractors);
        });
        fill('input[type="checkbox"][name="ordercheck"]', (field) => {
            field.checked = made.ordercheck;
        });
        fill('select[name="gaps"]', (field) => {
            field.value = String(made.gaps);
        });
        input.value = '';
        input.hidden = true;
        button.setAttribute('aria-expanded', 'false');
        status.textContent = done;
    });
};

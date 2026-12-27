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
 * Question editing form: flowchart editors for the solution and the starting template, and the tests
 * (the expected outputs are shown from the solution here and computed again on the server when the question is saved).
 *
 * @module     qtype_algorithm/edit
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {AlgorithmEditor} from 'tiny_algorithm/editor';
import {TestsPanel, cleanTest, computeExpected} from 'tiny_algorithm/tests';
import {cloneProgram, createProgram, deserialize, serialize, walk} from 'tiny_algorithm/model';
import {CODELAB_LANGS, algorithmToCodelabXml} from 'tiny_algorithm/codelabexport';
import {languageLabels} from 'tiny_algorithm/codegenmeta';
import {getString} from 'core/str';
import {workspace} from 'qtype_algorithm/fullscreen';
import {load as loadStrings} from 'tiny_algorithm/langstrings';
import {setup as setupPaste} from 'qtype_algorithm/pasteexercise';
import {listBlocks, valueBefore} from 'tiny_algorithm/predict';
import {detectedMutations, mutations, openMutationReport} from 'tiny_algorithm/mutate';

/**
 * Algorithm stored in a hidden field, or null.
 *
 * @param {HTMLInputElement} input hidden field
 * @returns {object|null}
 */
const load = (input) => {
    try {
        return input.value ? deserialize(input.value) : null;
    } catch (e) {
        return null;
    }
};

/**
 * Tests stored in the hidden field.
 *
 * @param {HTMLInputElement} input hidden field
 * @returns {Array}
 */
const loadTests = (input) => {
    try {
        const tests = JSON.parse(input.value || '[]');
        return Array.isArray(tests) ? tests.filter((tc) => tc && typeof tc === 'object').map(cleanTest) : [];
    } catch (e) {
        return [];
    }
};

/**
 * The choice of the block of a prediction question and the value the solution has there.
 *
 * @param {Object} solution the editor of the solution
 * @param {string} noValue text shown when the solution has no value there
 * @returns {{refresh: Function}} refresh when the solution or a field changed
 */
const setupPredict = (solution, noValue) => {
    const field = (name) => document.querySelector(`[name="${name}"]`);
    const blockInput = field('predictblock');
    const host = document.getElementById('qtype_algorithm_predictblock');
    const answer = document.querySelector('#fitem_id_predictanswer .form-control-static');
    if (!blockInput || !host) {
        return {refresh: () => null};
    }
    const select = document.createElement('select');
    select.className = 'form-control w-auto mw-100';
    select.setAttribute('aria-labelledby', 'fitem_id_predictblockarea');
    host.append(select);
    const update = () => {
        const wanted = field('predictvar');
        const nth = field('predictnth');
        const inputs = field('predictinputs');
        if (!answer || !wanted) {
            return;
        }
        const found = valueBefore(solution.getProgram(), inputs ? inputs.value : '', blockInput.value, wanted.value.trim(),
            nth ? Math.max(0, Number(nth.value) || 0) : 1);
        answer.textContent = found.value !== null ? found.value : noValue;
    };
    const refresh = () => {
        const list = listBlocks(solution.getProgram());
        select.textContent = '';
        list.forEach((b, i) => {
            const opt = document.createElement('option');
            opt.value = b.id;
            opt.textContent = `${i + 1}. ${'\u00a0\u00a0'.repeat(b.depth)}${b.label}`;
            select.append(opt);
        });
        if (list.some((b) => b.id === blockInput.value)) {
            select.value = blockInput.value;
        } else if (list.length) {
            select.value = list[list.length - 1].id;
        }
        blockInput.value = select.value;
        update();
    };
    select.addEventListener('change', () => {
        blockInput.value = select.value;
        update();
    });
    ['predictvar', 'predictnth', 'predictinputs'].forEach((name) => {
        const input = field(name);
        if (input) {
            input.addEventListener('input', update);
        }
    });
    refresh();
    return {refresh};
};

/**
 * The choice of the bug of a find-the-bug question: the changes of one expression that make a test fail.
 *
 * @param {Object} solution the editor of the solution
 * @param {Function} getTests the tests of the form
 * @param {Function} check what the tests compare
 * @param {string} lang language code
 * @returns {Promise<{refresh: Function}>} refresh when the solution, the tests or an option changed
 */
const setupFindbug = async(solution, getTests, check, lang) => {
    const field = (name) => document.querySelector(`input[name="${name}"]`);
    const [blockInput, fieldInput, textInput] = ['bugblock', 'bugfield', 'bugtext'].map(field);
    const toggle = document.querySelector('input[type="checkbox"][name="findbug"]');
    const breakToggle = document.querySelector('input[type="checkbox"][name="breakalg"]');
    const host = document.getElementById('qtype_algorithm_bugchoice');
    if (!blockInput || !fieldInput || !textInput || !host || !toggle) {
        return {refresh: () => null};
    }
    const bugRow = host.closest('.fitem, .form-group, .row');
    const syncRow = () => {
        if (bugRow) {
            bugRow.hidden = !(toggle.checked || (breakToggle && breakToggle.checked));
        }
    };
    const [noneText, randomText, failsText, chooseText] = await Promise.all([
        getString('findbugnone', 'qtype_algorithm'), getString('findbugrandom', 'qtype_algorithm'),
        getString('findbugfails', 'qtype_algorithm', '{n}'), getString('bugchoice', 'qtype_algorithm')]);
    const select = document.createElement('select');
    select.className = 'form-control w-auto mw-100 d-inline-block me-2 mr-2';
    select.setAttribute('aria-label', chooseText);
    const random = document.createElement('button');
    random.type = 'button';
    random.className = 'btn btn-secondary btn-sm';
    random.textContent = randomText;
    const note = document.createElement('div');
    note.className = 'text-muted mt-1';
    host.append(select, random, note);
    let found = [];
    const choose = (i) => {
        const m = found[i];
        select.value = m ? String(i) : '';
        blockInput.value = m ? m.block : '';
        fieldInput.value = m ? m.field : '';
        textInput.value = m ? m.after : '';
    };
    const refresh = () => {
        syncRow();
        const isBreak = Boolean(breakToggle && breakToggle.checked);
        if (!toggle.checked && !isBreak) {
            return;
        }
        const program = solution.getProgram();
        const rawTests = getTests();
        const tests = rawTests.length ? computeExpected(program, rawTests, lang, check()).tests : [];
        found = [];
        if (tests.length) {
            found = detectedMutations(program, tests, check(), lang);
        } else if (isBreak) {
            found = mutations(program).map((m) => ({...m, failed: 0}));
        }
        const labels = new Map(listBlocks(program).map((b, i) => [b.id, `${i + 1}. ${b.label}`]));
        select.textContent = '';
        found.forEach((m, i) => {
            const opt = document.createElement('option');
            opt.value = String(i);
            const suffix = m.failed ? ` (${failsText.replace('{n}', m.failed)})` : '';
            opt.textContent = `${labels.get(m.block) || m.block} | ${m.before} \u2192 ${m.after}${suffix}`;
            select.append(opt);
        });
        const kept = found.findIndex((m) => m.block === blockInput.value && m.field === fieldInput.value &&
            m.after === textInput.value);
        choose(kept >= 0 ? kept : 0);
        select.hidden = random.hidden = !found.length;
        note.textContent = found.length ? '' : noneText;
    };
    select.addEventListener('change', () => choose(Number(select.value)));
    random.addEventListener('click', () => choose(Math.floor(Math.random() * found.length)));
    toggle.addEventListener('change', refresh);
    if (breakToggle) {
        breakToggle.addEventListener('change', refresh);
    }
    refresh();
    return {refresh};
};

/**
 * Set up the form.
 *
 * @param {string} lang language code
 * @param {Object} [codeConfig] code languages of the site and the course
 */
export const init = async(lang, codeConfig = {}) => {
    await loadStrings();
    const field = (name) => document.querySelector(`input[name="${name}"]`);
    const solutionInput = field('solution');
    const templateInput = field('template');
    const testsInput = field('tests');
    const useTemplate = document.querySelector('input[type="checkbox"][name="usetemplate"]');
    const box = (name) => document.querySelector(`input[type="checkbox"][name="${name}"]`);
    const options = ['afterinput', 'numbers', 'ignorecase', 'ignorespaces'].map(box);
    const tolerance = field('tolerance');
    const solutionHost = document.getElementById('qtype_algorithm_solution');
    const templateHost = document.getElementById('qtype_algorithm_template');
    const testsHost = document.getElementById('qtype_algorithm_tests');
    if (!solutionInput || !solutionHost || !testsHost) {
        return;
    }

    let solution = null;
    let predict = null;
    let predictTimer = null;
    let findbug = null;
    let findbugTimer = null;
    const findbugLater = () => {
        if (findbug) {
            clearTimeout(findbugTimer);
            findbugTimer = setTimeout(() => findbug.refresh(), 500);
        }
    };
    workspace(solutionHost, lang, () => solution.zoom.autoFit());
    solution = new AlgorithmEditor(solutionHost, {program: load(solutionInput), lang, chooseLanguage: true, codeConfig,
        onChange: (program) => {
            solutionInput.value = serialize(program);
            if (predict) {
                clearTimeout(predictTimer);
                predictTimer = setTimeout(() => predict.refresh(), 300);
            }
            findbugLater();
        }});
    solutionInput.value = serialize(solution.getProgram());
    const pasteHost = document.getElementById('qtype_algorithm_paste');
    if (pasteHost) {
        await setupPaste(pasteHost, solution);
    }
    predict = setupPredict(solution, await getString('predictnovalue', 'qtype_algorithm'));

    // What the tests compare, from the options of the form.
    const check = () => ({
        ...Object.fromEntries(options.map((b, i) => [['afterinput', 'numbers', 'ignorecase', 'ignorespaces'][i],
            Boolean(b && b.checked)])),
        tolerance: Math.max(0, Number(tolerance && tolerance.value) || 0),
    });
    const saveTests = (tests) => {
        testsInput.value = JSON.stringify(tests.map((tc) => {
            const stored = cleanTest(tc);
            if (!stored.manual) {
                delete stored.expected; // The server computes the expected outputs again.
            }
            return {...stored, hidden: Boolean(tc.hidden)};
        }));
        findbugLater();
    };
    const panel = new TestsPanel(testsHost, {tests: loadTests(testsInput), mode: 'teacher', lang, check: check(),
        getSolution: () => solution.getProgram(), hiddenOption: true, weightOption: true, onChange: saveTests,
        onCheckQuality: () => openMutationReport(testsHost, solution.getProgram(), panel.getTests().tests, check(), lang)});
    saveTests(panel.tests);
    [...options, tolerance].forEach((input) => input && input.addEventListener('change', () => {
        panel.check = check();
        panel.refreshExpected();
        findbugLater();
    }));
    findbug = await setupFindbug(solution, () => panel.tests, check, lang);

    // Starting template: its own editor, shown when the teacher ticks the option.
    let template = null;
    const [lockAllLabel, unlockAllLabel] = await Promise.all([
        getString('lockall', 'qtype_algorithm'), getString('unlockall', 'qtype_algorithm')]);
    const [copyLabel, emptyLabel, exportLabel] = await Promise.all([
        getString('copyfromsolution', 'qtype_algorithm'),
        getString('emptytemplate', 'qtype_algorithm'),
        getString('exportcodelab', 'qtype_algorithm')]);
    const button = (label, onclick) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'btn btn-secondary btn-sm me-2 mr-2 mb-2';
        b.textContent = label;
        b.addEventListener('click', onclick);
        return b;
    };
    const showTemplate = () => {
        const on = Boolean(useTemplate && useTemplate.checked);
        templateHost.hidden = !on;
        if (on && !template) {
            const bar = document.createElement('div');
            const host = document.createElement('div');
            templateHost.append(bar, host);
            workspace(host, lang, () => template.zoom.autoFit());
            template = new AlgorithmEditor(host, {program: load(templateInput) || cloneProgram(solution.getProgram()), lang,
                chooseLanguage: true,
                lockTools: true,
                codeConfig,
                onChange: (program) => {
                    templateInput.value = serialize(program);
                }});
            const lockAll = (on) => {
                const program = cloneProgram(template.getProgram());
                program.functions.forEach((fn) => walk(fn.body, (b) => {
                    if (on) {
                        b.locked = true;
                    } else {
                        delete b.locked;
                    }
                }));
                template.setProgram(program);
            };
            bar.append(button(copyLabel, () => template.setProgram(cloneProgram(solution.getProgram()))),
                button(emptyLabel, () => template.setProgram(createProgram())),
                button(lockAllLabel, () => lockAll(true)), button(unlockAllLabel, () => lockAll(false)));
            templateInput.value = serialize(template.getProgram());
        }
    };
    if (useTemplate && templateHost) {
        useTemplate.addEventListener('change', showTemplate);
        showTemplate();
    }

    // Export this Algorithm question (solution, optional template and tests) as a native CodeLab Moodle XML file.
    const expBar = document.createElement('div');
    expBar.className = 'd-flex align-items-center gap-2 mt-2 flex-wrap';
    const langSel = document.createElement('select');
    langSel.className = 'form-control form-control-sm w-auto';
    langSel.setAttribute('aria-label', exportLabel);
    Object.keys(CODELAB_LANGS).forEach((key) => {
        const opt = document.createElement('option');
        opt.value = key;
        opt.textContent = languageLabels[key] || key;
        langSel.append(opt);
    });
    const expBtn = button(exportLabel, () => {
        panel.refreshExpected();
        const nameEl = field('name');
        const qtEl = document.querySelector('textarea[name="questiontext[text]"]');
        const qName = (nameEl && nameEl.value.trim()) || 'Algorithm';
        const xml = algorithmToCodelabXml({
            name: qName,
            questiontext: (qtEl && qtEl.value) || '',
            solution: solution.getProgram(),
            template: template && useTemplate && useTemplate.checked ? template.getProgram() : null,
            tests: panel.tests,
            tolerance: Number(tolerance && tolerance.value) || 0.001,
        }, langSel.value);
        const blob = new Blob([xml], {type: 'application/xml;charset=utf-8'});
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `${qName.replace(/[^A-Za-z0-9_-]+/g, '_').slice(0, 40) || 'question'}-codelab-${langSel.value}.xml`;
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    });
    expBtn.className = 'btn btn-outline-secondary btn-sm';
    expBar.append(langSel, expBtn);
    testsHost.append(expBar);
};

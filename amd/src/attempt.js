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
 * Flowchart editor (attempt) or runnable diagram (review) for the Algorithm question type.
 *
 * @module     qtype_algorithm/attempt
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {AlgorithmEditor} from 'tiny_algorithm/editor';
import {AlgorithmRunner} from 'tiny_algorithm/runner';
import {TestsPanel} from 'tiny_algorithm/tests';
import {pseudoText} from 'tiny_algorithm/codegenmeta';
import {deserialize, findBlock, serialize} from 'tiny_algorithm/model';
import {workspace} from 'qtype_algorithm/fullscreen';
import {load as loadStrings} from 'tiny_algorithm/langstrings';
import {openClassView} from 'tiny_algorithm/classview';
import {showToast} from 'tiny_algorithm/dialog';
import {renderProgram} from 'tiny_algorithm/render';
import {t} from 'tiny_algorithm/strings';
import {MUTABLE_FIELDS} from 'tiny_algorithm/mutate';
import {listBlocks} from 'tiny_algorithm/predict';
import {getString, getStrings} from 'core/str';
import Ajax from 'core/ajax';

/**
 * Algorithm from its encoded form, or null.
 *
 * @param {string} text base64 encoded JSON
 * @returns {object|null}
 */
const decode = (text) => {
    try {
        return text ? deserialize(text) : null;
    } catch (e) {
        return null;
    }
};

/**
 * Number of blocks in the whole program, nested blocks included.
 *
 * @param {object} program the algorithm model
 * @returns {number}
 */
const countBlocks = (program) => {
    const count = (list) => list.reduce((sum, block) => sum + 1 + ['then', 'else', 'body']
        .reduce((inner, key) => inner + (Array.isArray(block[key]) ? count(block[key]) : 0), 0), 0);
    return program.functions.reduce((sum, fn) => sum + count(fn.body), 0);
};

/**
 * Add the Class work button (the teacher in a quiz): the answers of the students as small diagrams.
 *
 * @param {{root: HTMLElement, button: Function}} ws the toolbar of the question
 * @param {{cmid: number, slot: number}} classwork the quiz and the slot of the question
 * @param {string} lang language code
 * @param {Array} tests tests shown with the question
 * @param {Object} codeConfig code languages
 */
const addClassWork = (ws, classwork, lang, tests, codeConfig) => {
    const load = () => Ajax.call([{methodname: 'qtype_algorithm_get_class_answers',
        args: {cmid: classwork.cmid, slot: classwork.slot}}])[0].then((r) => r.answers);
    const analyse = () => Ajax.call([{methodname: 'qtype_algorithm_get_class_analysis',
        args: {cmid: classwork.cmid, slot: classwork.slot}}])[0];
    ws.button('classwork', () => openClassView(ws.root, {load, tests, lang, codeConfig, analyse}));
};

/**
 * Check order of a Parsons problem: the server says which blocks are not in their place; they are marked until the
 * diagram is drawn again.
 *
 * @param {{root: HTMLElement, button: Function}} ws the toolbar of the question
 * @param {HTMLElement} container the editor
 * @param {Function} current returns the current arrangement (base64 encoded JSON)
 * @param {{usageid: number, slot: number}} where the attempt and the slot of the question
 */
const addOrderCheck = (ws, container, current, where) => {
    const check = async() => {
        try {
            const r = await Ajax.call([{methodname: 'qtype_algorithm_check_order',
                args: {usageid: where.usageid, slot: where.slot, answer: current()}}])[0];
            container.querySelectorAll('.tiny_algorithm-misplaced').forEach((n) => n.classList.remove('tiny_algorithm-misplaced'));
            r.wrong.forEach((id) => {
                const node = container.querySelector(`.tiny_algorithm-node[data-id="${CSS.escape(id)}"]`);
                if (node) {
                    node.classList.add('tiny_algorithm-misplaced');
                }
            });
            showToast(ws.root, r.wrong.length ? t('orderresult', {placed: String(r.placed), total: String(r.total)})
                : t('orderdone'));
        } catch (e) {
            showToast(ws.root, t('ordererror'));
        }
    };
    ws.button('checkorder', check);
};

/**
 * Add the lab tutor (local_labtutor) when the teacher allowed AI hints on this question and the plugin is installed.
 *
 * @param {HTMLElement} root the workspace root
 * @param {AlgorithmEditor} editor
 * @param {Object} tutor config from local_labtutor\local\tutor::config plus task text
 */
const addTutor = async(root, editor, tutor) => {
    try {
        const {mount: mountTutor} = await import('local_labtutor/avatar');
        await mountTutor(root, {
            contextid: tutor.contextid,
            kind: 'algorithm',
            name: tutor.name,
            ai: tutor.ai,
            openquiz: tutor.openquiz || '',
            speech: Boolean(tutor.speech),
            speechlang: tutor.speechlang || '',
            questionid: tutor.questionid || 0,
            lang: () => '',
            getTask: () => tutor.task || '',
            getWork: () => {
                const p = editor.getProgram();
                return countBlocks(p) > 0 ? pseudoText(p) : '';
            },
            getProblem: () => [...root.querySelectorAll('.tiny_algorithm-error, .tiny_algorithm-test-note')]
                .map((e) => e.textContent.trim()).filter(Boolean).slice(-5).join('\n'),
            getOutcome: () => {
                // After a change of the algorithm the results on the page are those of the previous version.
                if (root.querySelector('.tiny_algorithm-tests-stale')) {
                    return '';
                }
                if (root.querySelector('.tiny_algorithm-error, .tiny_algorithm-test-mark.tiny_algorithm-fail')) {
                    return 'error';
                }
                return root.querySelector('.tiny_algorithm-test-mark.tiny_algorithm-pass') ? 'ok' : '';
            },
            explain: () => {
                const notes = [...root.querySelectorAll('.tiny_algorithm-error, .tiny_algorithm-test-note')]
                    .map((e) => e.textContent.trim()).filter(Boolean).slice(-3);
                if (!notes.length) {
                    return null;
                }
                const box = document.createElement('div');
                notes.forEach((line) => {
                    const p = document.createElement('div');
                    p.textContent = line;
                    box.append(p);
                });
                return box;
            },
            first: true,
        });
    } catch (e) {
        // Optional dependency: without local_labtutor the question works as before.
    }
};

/**
 * Follow the teacher (filter_algorithm/live) in a question: the teacher's button Broadcast live sends the algorithm of
 * the editor; a student is offered to follow it. Following shows the teacher's algorithm read-only beside the student's
 * editor, which is not touched; Take a copy puts it into the editor (an answer) and Stop following removes it. The
 * filter is optional: without it (or with an older one) the question works as before.
 *
 * @param {{root: HTMLElement, bar: HTMLElement}} ws the toolbar of the question
 * @param {HTMLElement} container the editor
 * @param {AlgorithmEditor} editor
 * @param {Object} live {contextid, workkey, broadcast, follow, copy}
 * @param {Object} opts {lang, codeConfig}
 * @param {Function} subscribe receives the callback the editor calls after each drawing
 */
const addLive = async(ws, container, editor, live, opts, subscribe) => {
    let module = null;
    try {
        module = await import('filter_algorithm/live');
    } catch (e) {
        return;
    }
    const base = {contextid: live.contextid, workkey: live.workkey};
    if (live.broadcast) {
        const bar = document.createElement('span');
        bar.className = 'filter_algorithm-live';
        ws.bar.append(bar);
        module.broadcaster({...base, bar, target: {
            getState: () => ({program: serialize(editor.getProgram()), position: null}),
            onChange: subscribe,
        }});
        return;
    }
    const bar = document.createElement('div');
    bar.className = 'filter_algorithm-live';
    ws.bar.after(bar);
    let remote = null;
    let text = '';
    const close = () => {
        if (remote) {
            remote.host.remove();
            remote = null;
        }
        text = '';
        container.hidden = false;
    };
    module.follower({...base, bar, target: {
        editable: live.copy,
        apply: (program, position) => {
            if (!remote || text !== program) {
                const model = decode(program);
                if (!model) {
                    return;
                }
                close();
                const host = document.createElement('div');
                ws.root.append(host);
                container.hidden = true;
                remote = {host, runner: new AlgorithmRunner(host, model, opts), model};
                text = program;
            }
            if (position) {
                remote.runner.follow(position);
            }
        },
        stop: (keep) => {
            if (keep && remote) {
                editor.setProgram(remote.model);
            }
            close();
        },
    }});
};

/**
 * Initialise the question.
 *
 * @param {string} containerId id of the element that receives the editor or the viewer
 * @param {string} inputId id of the hidden input that carries the answer
 * @param {boolean} readonly true when the response can no longer be changed
 * @param {string} lang language code
 * @param {string} emptyText text shown when the review has no answer
 * @param {object} [options]
 * @param {string} [options.template] algorithm to start from (base64 encoded JSON)
 * @param {Array} [options.tests] tests the student may run (inputs, expected)
 * @param {object} [options.check] what the tests compare (afterinput, numbers)
 * @param {boolean} [options.hidetools] hide the generated code and the file import and export
 * @param {boolean} [options.parsons] a Parsons problem: the given blocks are only moved, nested and deleted
 * @param {boolean} [options.gaps] a fill-the-gaps problem: only the emptied expressions of the blocks are typed
 * @param {Object} [options.codeConfig] code languages of the site, the course and the question
 * @param {Object|null} [options.ordercheck] the attempt and slot of a Parsons problem whose order can be checked
 * @param {Object|null} [options.classwork] the quiz and slot of the question, for a teacher who may see the answers of the class
 * @param {Object|null} [options.tutor] optional local_labtutor config when the teacher enabled AI hints on this question
 * @param {Object|null} [options.live] follow the teacher: {contextid, workkey, broadcast, follow, copy}, null when it is off
 */
export const init = async(containerId, inputId, readonly, lang, emptyText,
        {template = '', tests = [], check = {}, hidetools = false, codeConfig = {}, parsons = false, gaps = false,
            classwork = null, ordercheck = null, tutor = null, live = null} = {}) => {
    await loadStrings();
    const container = document.getElementById(containerId);
    const input = document.getElementById(inputId);
    if (!container || !input) {
        return;
    }
    const program = decode(input.value);

    if (readonly) {
        if (classwork) {
            addClassWork(workspace(container, lang), classwork, lang, tests, codeConfig);
        }
        if (program) {
            new AlgorithmRunner(container, program, {lang, codeConfig});
        } else {
            container.textContent = emptyText;
        }
        return;
    }

    // Toolbar above the editor (Test, Full screen); the editor and the tests go full screen together.
    let editor = null;
    const ws = workspace(container, lang, () => editor.zoom.autoFit());

    let panel = null;
    // The editor reports its first drawing too: that is not a change by the student (opening a question with a
    // template must not answer it, and a saved answer must not be marked as changed).
    // The editor also draws again during Run and Step, so a drawing is a change only when the algorithm differs from the
    // last one (stepping through the template must not answer the question or make the test results old).
    let last = null;
    let liveCallback = null;
    editor = new AlgorithmEditor(container, {
        program: program || decode(template),
        lang,
        showCode: !hidetools,
        // A Parsons or fill-the-gaps problem has no file tools (an imported diagram would replace the given blocks).
        fileTools: !hidetools && !parsons && !gaps,
        codeConfig,
        parsons,
        gaps,
        onChange: (current) => {
            if (liveCallback) {
                liveCallback();
            }
            const now = serialize(current);
            if (last === null || now === last) {
                return;
            }
            last = now;
            // An empty diagram counts as no answer, so the question is reported as not complete.
            const value = countBlocks(current) > 0 ? now : '';
            if (input.value !== value) {
                input.value = value;
                input.dispatchEvent(new Event('change', {bubbles: true}));
            }
            if (panel) {
                panel.markStale();
            }
        },
    });
    last = serialize(editor.getProgram());
    if (tests.length) {
        const host = document.createElement('div');
        host.className = 'qtype_algorithm_tests';
        container.after(host);
        panel = new TestsPanel(host, {tests, mode: 'student', lang, check, getProgram: () => editor.getProgram(), codeConfig,
            // A failed test: step through the algorithm with its inputs.
            onRunInputs: (values) => {
                editor.startWithInputs(values);
                container.scrollIntoView({block: 'nearest', behavior: 'smooth'});
            }});
        ws.bar.prepend(ws.button('runtests', () => {
            panel.run();
            host.scrollIntoView({block: 'nearest', behavior: 'smooth'});
        }, 'btn-primary'));
    }
    if (ordercheck) {
        addOrderCheck(ws, container, () => serialize(editor.getProgram()), ordercheck);
    }
    if (classwork) {
        addClassWork(ws, classwork, lang, tests, codeConfig);
    }
    if (tutor) {
        addTutor(ws.root, editor, tutor);
    }
    if (live) {
        addLive(ws, container, editor, live, {lang, codeConfig}, (callback) => {
            liveCallback = callback;
        });
    }
};

/**
 * Show the teacher's solution (review): a runnable diagram.
 *
 * @param {string} containerId id of the element that receives the diagram
 * @param {string} solution the solution (base64 encoded JSON)
 * @param {string} lang language code
 * @param {Object} [codeConfig] code languages of the site, the course and the question
 */
export const showSolution = async(containerId, solution, lang, codeConfig = {}) => {
    await loadStrings();
    const container = document.getElementById(containerId);
    const program = decode(solution);
    if (container && program) {
        new AlgorithmRunner(container, program, {lang, codeConfig});
    }
};

/**
 * A prediction question: the algorithm with the asked block marked; after the attempt it can be run.
 *
 * @param {string} containerId id of the element that receives the diagram
 * @param {boolean} readonly true when the response can no longer be changed (the algorithm can be run)
 * @param {string} lang language code
 * @param {string} solution the algorithm (base64 encoded JSON)
 * @param {string} blockId id of the block before which the value is read
 * @param {Object} [codeConfig] code languages of the site, the course and the question
 */
export const initPredict = async(containerId, readonly, lang, solution, blockId, codeConfig = {}) => {
    await loadStrings();
    const container = document.getElementById(containerId);
    const program = decode(solution);
    if (!container || !program) {
        return;
    }
    if (readonly) {
        // The attempt is over: the algorithm can be run to see the value.
        const viewer = new AlgorithmRunner(container, program, {lang, codeConfig});
        viewer.showBlock(blockId, false);
        return;
    }
    // During the attempt only the picture: running it would give the answer away.
    const wrap = document.createElement('div');
    wrap.className = 'tiny_algorithm-view-svg';
    wrap.setAttribute('role', 'group');
    wrap.setAttribute('aria-label', t('diagram'));
    wrap.innerHTML = renderProgram(program);
    container.append(wrap);
    wrap.querySelectorAll('title').forEach((n) => n.remove());
    const mark = wrap.querySelector(`[data-id="${CSS.escape(blockId)}"]`);
    if (mark) {
        mark.querySelectorAll('rect, polygon, path, ellipse').forEach((n) => {
            n.setAttribute('stroke', '#d9480f');
            n.setAttribute('stroke-width', '4');
        });
    }
};

/**
 * A trace table: a row for each run of the block and a column for each variable. The cells are kept in a hidden field as
 * JSON (rows of texts). After the attempt (with marks) a wrong cell shows the value the solution has.
 *
 * @param {string} hostId id of the element that receives the table
 * @param {string} inputId id of the hidden input with the rows
 * @param {boolean} readonly true when the response can no longer be changed
 * @param {string[]} vars names of the variables (the columns)
 * @param {number} rowCount number of rows
 * @param {?{expected: string[][], cells: boolean[][]}} marks the right values and which cells were right, or null
 */
export const initTrace = async(hostId, inputId, readonly, vars, rowCount, marks) => {
    const host = document.getElementById(hostId);
    const input = document.getElementById(inputId);
    if (!host || !input) {
        return;
    }
    let saved = [];
    try {
        saved = JSON.parse(input.value || '[]');
    } catch {
        saved = [];
    }
    const [runLabel, cellLabel] = await Promise.all([
        getString('tracerun', 'qtype_algorithm', '{n}'), getString('tracecell', 'qtype_algorithm', {'var': '{var}', run: '{n}'})]);
    const table = document.createElement('table');
    table.className = 'generaltable qtype_algorithm_trace_table';
    const head = table.createTHead().insertRow();
    head.append(document.createElement('th'));
    vars.forEach((name) => {
        const th = document.createElement('th');
        th.scope = 'col';
        th.textContent = name;
        head.append(th);
    });
    const body = table.createTBody();
    const fields = [];
    for (let r = 0; r < rowCount; r++) {
        const tr = body.insertRow();
        const th = document.createElement('th');
        th.scope = 'row';
        th.textContent = runLabel.replace('{n}', String(r + 1));
        tr.append(th);
        fields[r] = [];
        vars.forEach((name, c) => {
            const td = tr.insertCell();
            const field = document.createElement('input');
            field.type = 'text';
            field.size = 8;
            field.maxLength = 60;
            field.autocomplete = 'off';
            field.className = 'form-control form-control-sm d-inline-block w-auto';
            field.value = (saved[r] && saved[r][c]) || '';
            field.setAttribute('aria-label', cellLabel.replace('{var}', name).replace('{n}', String(r + 1)));
            field.readOnly = readonly;
            if (marks && marks.cells[r]) {
                const right = marks.cells[r][c];
                td.className = right ? 'table-success' : 'table-danger';
                if (!right) {
                    const note = document.createElement('small');
                    note.className = 'd-block';
                    note.textContent = marks.expected[r][c];
                    td.append(field, note);
                    fields[r][c] = field;
                    return;
                }
            }
            td.append(field);
            fields[r][c] = field;
        });
    }
    const save = () => {
        input.value = fields.some((row) => row.some((f) => f.value.trim() !== '')) ?
            JSON.stringify(fields.map((row) => row.map((f) => f.value.trim()))) : '';
    };
    table.addEventListener('input', save);
    host.append(table);
};

/**
 * A find-the-bug question: the algorithm with the bug can be run; the student chooses the block with the bug (in the list
 * or by a click on the diagram) and, when asked, types the corrected texts of that block.
 *
 * @param {string} containerId id of the element that receives the diagram
 * @param {string} answerId id of the hidden input with the chosen block
 * @param {string} fixId id of the hidden input with the fix (JSON of the texts by field)
 * @param {string} choiceId id of the element that receives the list and the fields of the fix
 * @param {boolean} readonly true when the response can no longer be changed
 * @param {string} lang language code
 * @param {string} buggy the algorithm with the bug (base64 encoded JSON)
 * @param {boolean} askFix the student also types the fix
 * @param {Object} [codeConfig] code languages of the site, the course and the question
 */
export const initFindbug = async(containerId, answerId, fixId, choiceId, readonly, lang, buggy, askFix, codeConfig = {}) => {
    await loadStrings();
    const container = document.getElementById(containerId);
    const answer = document.getElementById(answerId);
    const fixInput = document.getElementById(fixId);
    const choice = document.getElementById(choiceId);
    const program = decode(buggy);
    if (!container || !answer || !fixInput || !choice || !program) {
        return;
    }
    const fieldNames = [...new Set(Object.values(MUTABLE_FIELDS).flat())];
    const strings = await getStrings([{key: 'bugblock', component: 'qtype_algorithm'},
        {key: 'bugnoblock', component: 'qtype_algorithm'},
        ...fieldNames.map((f) => ({key: `bugfield_${f}`, component: 'qtype_algorithm'}))]);
    const fieldLabel = Object.fromEntries(fieldNames.map((f, i) => [f, strings[i + 2]]));
    const viewer = new AlgorithmRunner(container, program, {lang, codeConfig});

    const select = document.createElement('select');
    select.id = `${choiceId}_block`;
    select.className = 'form-control w-auto mw-100';
    select.disabled = readonly;
    const label = document.createElement('label');
    label.htmlFor = select.id;
    label.className = 'd-block mt-2';
    label.textContent = strings[0];
    const none = document.createElement('option');
    none.value = '';
    none.textContent = strings[1];
    select.append(none);
    listBlocks(program).forEach((b, i) => {
        const opt = document.createElement('option');
        opt.value = b.id;
        opt.textContent = `${i + 1}. ${'\u00a0\u00a0'.repeat(b.depth)}${b.label}`;
        select.append(opt);
    });
    const fields = document.createElement('div');
    fields.className = 'mt-2';
    choice.append(label, select, fields);

    let saved = {};
    try {
        saved = JSON.parse(fixInput.value || '{}') || {};
    } catch (e) {
        saved = {};
    }
    const store = () => {
        answer.value = select.value;
        const texts = {};
        fields.querySelectorAll('input[data-field]').forEach((input) => {
            texts[input.dataset.field] = input.value;
        });
        fixInput.value = Object.keys(texts).length ? JSON.stringify(texts) : '';
    };
    const showFields = (keep) => {
        fields.textContent = '';
        const found = select.value ? findBlock(program, select.value) : null;
        if (!askFix || !found) {
            return;
        }
        (MUTABLE_FIELDS[found.block.type] || []).forEach((name) => {
            const id = `${choiceId}_${name}`;
            const row = document.createElement('div');
            row.className = 'mb-1';
            const l = document.createElement('label');
            l.htmlFor = id;
            l.className = 'me-2 mr-2';
            l.textContent = fieldLabel[name];
            const input = document.createElement('input');
            input.type = 'text';
            input.id = id;
            input.dataset.field = name;
            input.className = 'form-control d-inline-block w-auto';
            input.size = 30;
            input.maxLength = 500;
            input.autocomplete = 'off';
            input.spellcheck = false;
            input.readOnly = readonly;
            input.value = keep && typeof saved[name] === 'string' ? saved[name] : String(found.block[name] ?? '');
            input.addEventListener('input', store);
            row.append(l, input);
            fields.append(row);
        });
    };
    select.value = [...select.options].some((o) => o.value === answer.value) ? answer.value : '';
    showFields(true);
    if (select.value) {
        viewer.showBlock(select.value, false);
    }
    if (readonly) {
        return;
    }
    select.addEventListener('change', () => {
        showFields(false);
        store();
        viewer.showBlock(select.value || null, false);
    });
    // A click on a block of the diagram chooses it.
    container.addEventListener('click', (e) => {
        const node = e.target instanceof Element ? e.target.closest('.tiny_algorithm-node[data-id]') : null;
        if (node && [...select.options].some((o) => o.value === node.dataset.id) && select.value !== node.dataset.id) {
            select.value = node.dataset.id;
            showFields(false);
            store();
        }
    });
};

/**
 * The review of a find-the-bug question: the algorithm with the bug, its block marked.
 *
 * @param {string} containerId id of the element that receives the diagram
 * @param {string} buggy the algorithm with the bug (base64 encoded JSON)
 * @param {string} blockId id of the block with the bug
 * @param {string} lang language code
 * @param {Object} [codeConfig] code languages of the site, the course and the question
 */
export const showBug = async(containerId, buggy, blockId, lang, codeConfig = {}) => {
    await loadStrings();
    const container = document.getElementById(containerId);
    const program = decode(buggy);
    if (container && program) {
        const viewer = new AlgorithmRunner(container, program, {lang, codeConfig});
        viewer.showBlock(blockId, false);
    }
};

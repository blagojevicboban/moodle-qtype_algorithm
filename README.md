# Algorithm Question Type for Moodle Quizzes

**Website:** [Algorithm on CodeLab Edu](https://codelabedu.com/flowchart-algorithm-moodle) · [playground](https://codelabedu.com/play-algorithm) · [free question packs](https://codelabedu.com/packs)

[![Moodle Plugin CI](https://github.com/blagojevicboban/moodle-qtype_algorithm/actions/workflows/ci.yml/badge.svg)](https://github.com/blagojevicboban/moodle-qtype_algorithm/actions/workflows/ci.yml)
[![Moodle](https://img.shields.io/badge/Moodle-4.5%20to%205.3-orange.svg)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](LICENSE)

**Algorithm** is a Moodle question type for quizzes in which the **student draws an algorithm as a flowchart** and can run it
before submitting. It uses the flowchart editor of
[tiny_algorithm](https://github.com/blagojevicboban/moodle-tiny_algorithm). With tests the answer is **graded automatically**:
the algorithm runs on the server on the inputs of every test and its output is compared with the output of the teacher's
solution. Without tests the teacher grades it manually.

> Status: **stable** (2.30).
>
> 🌐 **Live demo:** [demo.codelabedu.com](https://demo.codelabedu.com) (log in as a guest, or use `teacher` / `student` with password `Demo-2026`; reset every night)
>
> **Video:** [Algorithm for Moodle walkthrough](https://youtu.be/RA2PL18nB7o)

![Algorithm for Moodle interactive demo](docs/screenshots/hero.gif)

## ✨ Features

| Feature | Description |
|---------|-------------|
| ✏️ **Draw the Algorithm** | The same editor as in TinyMCE: all block types, several functions, undo / redo |
| ▶️ **Run Before Submitting** | Run / Step with breakpoints, a console, variable watch with the call stack, a trace table and generated code (pseudo-code and thirteen programming languages) |
| 🧩 **Parsons Problems** | An option of the question: students get the blocks of the solution in a random order (and up to five wrong blocks with a small mistake) and arrange and nest them; graded with the tests; optional **Check order** marks the blocks out of place |
| ✏️ **Fill the Gaps** | An option of the question: the solution with up to 10 expressions or conditions emptied (chosen at random per attempt); students type only the missing parts |
| **Prediction** | An option of the question: students see the solution with one block marked and type the value a variable has just before that block runs |
| **Find the Bug** | An option of the question: the solution with one changed expression (chosen by the teacher from the changes the tests notice); students run it, choose the block with the bug and, optionally, type the fix, which is checked by the tests |
| 🔒 **Strict Initialization** | An option of the question: a variable, array element or field must get a value before it is read (as in C, C++, Java), otherwise the run stops with an error, also in grading |
| 🙈 **Hide the Code and the File Tools** | An option of the question: students see no generated code, no `.fprg` import / export and no picture buttons |
| 🐞 **Step With a Failed Test** | A failed visible test can be stepped through with its input, which is entered by itself |
| 👩‍🏫 **Class Work** | A teacher who may see the reports of the quiz gets a **Class work** button in the question (in the review, the preview and manual grading): the last answer of every student as a small diagram with its grade, newest first, refreshed every 10 s; one click shows an answer large and runnable (on the projector), names can be hidden; separate groups are respected. The **Analysis** tab shows for each test the share of answers that pass it and the most frequent wrong outputs, the errors, the missing structures, the grades, and the solution shaded where the wrong answers lack blocks; CSV download |
| 🧑‍🏫 **Runnable Review** | In the review and on the manual grading page the teacher can run and step through the submitted diagram |
| ✅ **Automatic Grading** | Tests with inputs only; the expected outputs are computed from the teacher's solution (or typed by the teacher for a test). Grade = share of passed tests by their weight (or all or nothing) |
| 🧮 **Function Tests** | A test can call one function of the algorithm with arguments, e.g. `Sum(2, 3)` or `Sort([3, 1, 2])`, and compare the value it returns and the arrays it changed |
| 🔍 **Flexible Comparison** | Whole output, or only the output after the last input, and optionally only the numbers in it (students may write any text around them); capital letters and extra spaces can be ignored, numbers can have a tolerance |
| 💡 **Hints and Several Tries** | With the interactive behaviour the student gets your hints and the test results after each try |
| 📊 **Statistics per Test** | The response analysis of the quiz statistics shows how many answers passed each test |
| 🙈 **Hidden Tests** | Graded, but students see only whether they passed |
| 💡 **AI Hints (optional)** | An option of the question: with AI hints on in tiny_algorithm and an AI provider of the site, students may ask for a hint after an error or a failed visible test; the AI is told never to give the solution, and a quiz accepts requests only for its questions with the option on |
| ⚡ **Efficiency** | At most k times the steps of the teacher's solution in every test, steps that grow at most like n, n log n or n² (measured for n = 10 … 500, as Complexity in the editor), at most so many blocks; an answer that is right but too slow loses the penalty you set (50 % by default) and the feedback says why |
| 🧱 **Required Structures** | If, For, While, Do loop, array, matrix: an answer without them gets no marks |
| 🧪 **Test While Working** | Students run the visible tests in the browser; the server runs the same interpreter (PHP port, checked against the browser on every release) |
| ⛶ **Full Screen** | The editor (with the tests) can fill the screen, in the quiz and in the question form |
| 🧩 **Starting Template** | Students can start from a given diagram instead of an empty one |
| 🧑‍🏫 **Teacher's Solution in the Review** | Shown as a runnable diagram (“Right answer”) |
| 📝 **Manual Grading** | Questions without tests use Moodle's manual grading behaviour |
| 💾 **Autosave** | The answer is saved with the normal quiz autosave |
| ✅ **Completeness Check** | An empty diagram counts as no answer; opening a question with a starting template does not answer it |
| ⌨️ **Keyboard** | The whole question can be answered without a mouse: arrow keys between blocks, Enter to edit or insert, Delete, Escape |
| 🛡️ **Limits** | At most 2000 blocks per answer, 100000 elements per array, 200 nested calls and 100000 characters of output, so a large answer cannot slow down grading; Random gives the same numbers in every grading run |
| 🖼️ **Diagrams in the Question Text** | Give students an algorithm to analyse (needs [filter_algorithm](https://github.com/blagojevicboban/moodle-filter_algorithm)) |
| 🌐 **Languages** | English, Serbian Latin and Serbian Cyrillic, German, French, Spanish, Italian, Portuguese, Polish, Croatian, Bosnian, Slovenian, Macedonian, Slovak and Czech, also the error messages of the algorithm (in the browser and in the review) |
| 🔒 **Privacy** | GDPR compliant (Privacy API; answers are stored by the question engine, display settings stay in the browser) |

## 🖼️ Screenshots

| | |
|---|---|
| **Attempt: the student steps through the algorithm and runs the tests** | **Edit form: the teacher's solution and the starting template** |
| ![Attempt](docs/screenshots/quiz-attempt.png) | ![Edit form](docs/screenshots/edit-solution-tests.png) |
| **Interactive behaviour: test results, weights and a hint** | |
| ![Interactive](docs/screenshots/quiz-interactive.png) | ![Parsons problem](docs/screenshots/parsons.png) |

## 📋 Requirements

- **Moodle**: 4.5 LTS or newer (4.5, 5.0, 5.1, 5.2 and 5.3 tested)
- **PHP**: 8.2+
- **[tiny_algorithm](https://github.com/blagojevicboban/moodle-tiny_algorithm) 2.31.0+**: must be installed first (its `editor`,
  `runner`, `model` and `tests` modules are used)
- **[filter_algorithm](https://github.com/blagojevicboban/moodle-filter_algorithm)**: optional, for runnable diagrams in question text

## 🚀 Installation

### Via Git
```bash
cd /path/to/moodle/public/question/type          # Moodle 5.1+; use question/type in the Moodle root before 5.1
git clone https://github.com/blagojevicboban/moodle-qtype_algorithm.git algorithm
php admin/cli/upgrade.php
```

### Via Download
1. Install **tiny_algorithm** first
2. Download the [latest release](https://github.com/blagojevicboban/moodle-qtype_algorithm/releases)
3. Extract to `question/type/algorithm` (`public/question/type/algorithm` in Moodle 5.1+)
4. Visit Site Administration → Notifications

## 📖 Usage

### For Teachers

1.  **Create the question**: in a quiz or question bank choose **Add a question → Algorithm** and write the task.
2.  **Solution and tests**: draw the solution, add tests and type their inputs (one value per line, `""` for an empty value),
    tick **Hidden from students** where needed. Choose what is compared and which structures are required. The expected outputs
    are computed from the solution when you save; if the solution fails on a test, the form says so. Tick **Type the expected
    output** on a test to type its expected output yourself; it is then kept as typed.
3.  **Starting template** (optional): tick *Students start from a separate template* and draw it.
4.  **Class work**: open any attempt of the quiz (Results → Grades → Review attempt) and click **Class work** above the
    diagram to see the answers of the whole class to this question as small diagrams with their grades. The **Analysis**
    tab summarises them: tests passed, wrong outputs, errors, grades and the blocks the wrong answers lack.
5.  Without tests the question is graded manually: open **Results → Manual grading**; the diagram can be run and stepped through.

### For Students

1.  Draw the algorithm in the editor inside the question: click a **+** to add blocks, click a block to edit it.
2.  Test it with **Run** or **Step**, and with **Test** on the visible tests, then use **Check** or submit the quiz as usual.
    The feedback lists every test (hidden tests only as passed / failed).

## 🛠️ Development

```bash
# Rebuild the AMD modules after changing amd/src (from the Moodle root)
npx grunt amd --root=public/question/type/algorithm

# PHP interpreter = browser interpreter: regenerate the fixtures from tiny_algorithm and compare
node --import ../moodle-tiny_algorithm/tests/register.mjs tests/fixtures/make_parity.mjs ../moodle-tiny_algorithm
php tests/fixtures/check_parity.php

# Unit tests (from the Moodle root)
vendor/bin/phpunit --testsuite qtype_algorithm_testsuite
```

## 📁 Structure

```
question/type/algorithm/
├── amd/
│   ├── src/          # attempt.js (student), edit.js (question form)
│   └── build/        # Compiled modules
├── backup/moodle2/   # Backup and restore of the options
├── classes/external/ # get_class_answers, get_class_analysis: the answers of the class and their analysis (Class work)
├── classes/local/    # PHP interpreter: expr, interpreter, tester, js (JavaScript value semantics)
├── classes/privacy/  # Privacy provider
├── db/               # qtype_algorithm_options, upgrade, services
├── docs/screenshots/ # Screenshots for this README
├── tests/            # PHPUnit: question, question type (Moodle XML), tester
├── tests/fixtures/   # Parity check: the PHP interpreter must give the browser's output
├── lang/             # en, sr_lt, sr_cr and 12 more
├── edit_algorithm_form.php
├── question.php
├── questiontype.php
├── renderer.php
└── version.php       # Plugin metadata
```

## ⚠️ Known Limitations

- "Hide the generated code and the file import and export" discourages copying, it does not lock anything: a student
  can still open the code elsewhere (for example in a page with the same diagram).
- The upgrade to 2.4 computes the expected outputs of every test again from the solutions (typed input, the seed of
  Random and arrays in function tests changed some of them); questions whose solution now fails a test are listed in
  the upgrade output.

## 🌍 Languages

- 🇬🇧 English
- 🇷🇸 Srpski (Serbian, Latin: sr_lt)
- 🇷🇸 Српски (Serbian, Cyrillic: sr_cr)
- 🇩🇪 Deutsch (de), 🇫🇷 Français (fr), 🇪🇸 Español (es), 🇮🇹 Italiano (it), 🇵🇹 Português (pt), 🇵🇱 Polski (pl)
- 🇭🇷 Hrvatski (hr), 🇧🇦 Bosanski (bs), 🇸🇮 Slovenščina (sl), 🇲🇰 Македонски (mk), 🇸🇰 Slovenčina (sk), 🇨🇿 Čeština (cs)

The twelve translations of 2.23 were made with the help of AI and checked for the Moodle placeholders; corrections are
welcome as issues or on [AMOS](https://lang.moodle.org).

## 📝 Changelog

See [CHANGELOG.md](CHANGELOG.md).

## 📄 License

GNU GPL v3 or later - see [LICENSE](LICENSE).

## 👤 Author

**Boban Blagojević**  
[GitHub](https://github.com/blagojevicboban)

## 🙏 Credits

- [tiny_algorithm](https://github.com/blagojevicboban/moodle-tiny_algorithm) - the flowchart editor this question type builds on
- [Flowgorithm](https://www.flowgorithm.org/) - the flowchart style that inspired the project

---

Made with ❤️ for teaching programming

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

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
 * Upgrade steps for the Algorithm question type.
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the plugin.
 *
 * @param int $oldversion version before the upgrade
 * @return bool
 */
function xmldb_qtype_algorithm_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2026102800) {
        // Options table (solution, template, tests); earlier questions get a row without tests, so they stay manually graded.
        $table = new xmldb_table('qtype_algorithm_options');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('questionid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('solution', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('template', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('tests', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('afterinput', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('numbers', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('structures', XMLDB_TYPE_CHAR, '100', null, null, null, null);
        $table->add_field('showtests', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '1');
        $table->add_field('grademethod', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0');
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_key('questionid', XMLDB_KEY_FOREIGN_UNIQUE, ['questionid'], 'question', ['id']);
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        $DB->execute("INSERT INTO {qtype_algorithm_options} (questionid, afterinput, numbers, structures, showtests, grademethod)
                      SELECT q.id, 0, 0, '', 1, 0
                        FROM {question} q
                       WHERE q.qtype = 'algorithm'
                         AND NOT EXISTS (SELECT 1 FROM {qtype_algorithm_options} o WHERE o.questionid = q.id)");
        upgrade_plugin_savepoint(true, 2026102800, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026110200) {
        // The structures column may be null: a NOT NULL text column with '' as default is not allowed by XMLDB.
        $table = new xmldb_table('qtype_algorithm_options');
        $field = new xmldb_field('structures', XMLDB_TYPE_CHAR, '100', null, null, null, null, 'numbers');
        $dbman->change_field_default($table, $field);
        $dbman->change_field_notnull($table, $field);
        upgrade_plugin_savepoint(true, 2026110200, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026110202) {
        // Comparison options of 2.0: capital letters, spaces, a tolerance for numbers.
        $table = new xmldb_table('qtype_algorithm_options');
        $fields = [
            new xmldb_field('ignorecase', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'grademethod'),
            new xmldb_field('ignorespaces', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'ignorecase'),
            new xmldb_field('tolerance', XMLDB_TYPE_NUMBER, '12, 6', null, XMLDB_NOTNULL, null, '0', 'ignorespaces'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026110202, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026111000) {
        // Option of 2.4: hide the generated code and the file tools from students.
        $table = new xmldb_table('qtype_algorithm_options');
        $field = new xmldb_field('hidetools', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'tolerance');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        // 2.4 reads typed input strictly, gives Random the same numbers in every run and shows arrays of function
        // tests: the expected outputs are computed again from the solutions.
        \qtype_algorithm\local\upgrade::recompute_expected('mtrace');
        upgrade_plugin_savepoint(true, 2026111000, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026111506) {
        // Options of 2.14: Parsons problems and their extra wrong blocks.
        $table = new xmldb_table('qtype_algorithm_options');
        $fields = [
            new xmldb_field('parsons', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'hidetools'),
            new xmldb_field('distractors', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'parsons'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026111506, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026111700) {
        // Options of 2.18: efficiency (steps compared with the solution, growth, blocks) and its penalty.
        $table = new xmldb_table('qtype_algorithm_options');
        $fields = [
            new xmldb_field('stepfactor', XMLDB_TYPE_NUMBER, '8, 2', null, XMLDB_NOTNULL, null, '0', 'distractors'),
            new xmldb_field('maxgrowth', XMLDB_TYPE_CHAR, '10', null, null, null, null, 'stepfactor'),
            new xmldb_field('maxblocks', XMLDB_TYPE_INTEGER, '5', null, XMLDB_NOTNULL, null, '0', 'maxgrowth'),
            new xmldb_field('efficiencypenalty', XMLDB_TYPE_INTEGER, '3', null, XMLDB_NOTNULL, null, '50', 'maxblocks'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026111700, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026111900) {
        // Option of 2.20: AI hints in the attempt.
        $table = new xmldb_table('qtype_algorithm_options');
        $field = new xmldb_field('aihints', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'efficiencypenalty');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026111900, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026112500) {
        // Options of 2.25: fill-the-gaps problems and Check order in Parsons problems.
        $table = new xmldb_table('qtype_algorithm_options');
        $fields = [
            new xmldb_field('gaps', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'aihints'),
            new xmldb_field('ordercheck', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'gaps'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026112500, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026112600) {
        // Option of 2.26: strict initialization.
        $table = new xmldb_table('qtype_algorithm_options');
        $field = new xmldb_field('strictinit', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'ordercheck');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        upgrade_plugin_savepoint(true, 2026112600, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026121200) {
        // Prediction questions of 2.29.
        $table = new xmldb_table('qtype_algorithm_options');
        $fields = [
            new xmldb_field('predict', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'strictinit'),
            new xmldb_field('predictblock', XMLDB_TYPE_CHAR, '64', null, null, null, null, 'predict'),
            new xmldb_field('predictvar', XMLDB_TYPE_CHAR, '100', null, null, null, null, 'predictblock'),
            new xmldb_field('predictnth', XMLDB_TYPE_INTEGER, '5', null, XMLDB_NOTNULL, null, '1', 'predictvar'),
            new xmldb_field('predictinputs', XMLDB_TYPE_TEXT, null, null, null, null, null, 'predictnth'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026121200, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026121301) {
        // Find-the-bug questions of 2.30.
        $table = new xmldb_table('qtype_algorithm_options');
        $fields = [
            new xmldb_field('findbug', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'predictinputs'),
            new xmldb_field('bugblock', XMLDB_TYPE_CHAR, '64', null, null, null, null, 'findbug'),
            new xmldb_field('bugfield', XMLDB_TYPE_CHAR, '32', null, null, null, null, 'bugblock'),
            new xmldb_field('bugtext', XMLDB_TYPE_TEXT, null, null, null, null, null, 'bugfield'),
            new xmldb_field('bugfix', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'bugtext'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026121301, 'qtype', 'algorithm');
    }

    if ($oldversion < 2026121400) {
        // Trace tables of 2.32: a prediction question that asks the values of several variables in the first runs of a block.
        $table = new xmldb_table('qtype_algorithm_options');
        $fields = [
            new xmldb_field('tracevars', XMLDB_TYPE_CHAR, '255', null, null, null, null, 'predictinputs'),
            new xmldb_field('tracerows', XMLDB_TYPE_INTEGER, '3', null, XMLDB_NOTNULL, null, '0', 'tracevars'),
        ];
        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }
        upgrade_plugin_savepoint(true, 2026121400, 'qtype', 'algorithm');
    }
    if ($oldversion < 2026121502) {
        $table = new xmldb_table('qtype_algorithm_options');
        $field = new xmldb_field('breakalg', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, '0', 'bugfix');
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        $pfield = new xmldb_field('paramsets', XMLDB_TYPE_TEXT, null, null, null, null, null, 'breakalg');
        if (!$dbman->field_exists($table, $pfield)) {
            $dbman->add_field($table, $pfield);
        }
        upgrade_plugin_savepoint(true, 2026121502, 'qtype', 'algorithm');
    }
    return true;
}

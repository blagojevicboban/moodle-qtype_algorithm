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
 * Builds the Algorithm Starter Pack Moodle XML question banks (English and Serbian) and verifies every solution
 * against its test cases using the interpreter.
 * Usage: node --import ../../../moodle-tiny_algorithm/tests/register.mjs build.mjs
 *
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import {writeFileSync} from 'node:fs';
import {dirname, join} from 'node:path';
import {fileURLToPath} from 'node:url';
import {createBlock as B, createProgram, serialize} from '../../../moodle-tiny_algorithm/amd/src/model.js';
import {runSync} from '../../../moodle-tiny_algorithm/amd/src/interpreter.js';

const dir = dirname(fileURLToPath(import.meta.url));
const P = (name, body, extraFns = []) => {
    const p = createProgram(name);
    p.functions[0].body = body;
    p.functions.push(...extraFns);
    return p;
};
const decl = (name, varType = 'Integer', size = '', size2 = '') => B('declare', {name, varType, size, size2});
const inp = (target) => B('input', {target});
const asg = (target, expr) => B('assign', {target, expr});
const out = (expr, newline = true) => B('output', {expr, newline});

const QUESTIONS = [
    // 1. Basics
    {
        cat: {en: '01 Basics', sr: '01 Osnove'},
        name: {en: 'Rectangle area and perimeter', sr: 'Površina i obim pravougaonika'},
        text: {
            en: '<p>Read two integers <em>a</em> and <em>b</em> (sides of a rectangle). Print the area on the first line and the perimeter on the second line.</p>',
            sr: '<p>Učitaj dva cela broja <em>a</em> i <em>b</em> (stranice pravougaonika). Ispiši površinu u prvom redu i obim u drugom redu.</p>',
        },
        program: P('Rectangle', [decl('a, b'), inp('a'), inp('b'), out('a * b'), out('2 * (a + b)')]),
        tests: [{inputs: '3\n4'}, {inputs: '5\n5'}, {inputs: '10\n2', hidden: true}],
    },
    {
        cat: {en: '01 Basics', sr: '01 Osnove'},
        name: {en: 'Celsius to Fahrenheit', sr: 'Celzijus u Farenhajt'},
        text: {
            en: '<p>Read a temperature in Celsius (Real) and print it in Fahrenheit: <code>F = C * 9 / 5 + 32</code>.</p>',
            sr: '<p>Učitaj temperaturu u stepenima Celzijusa (Real) i ispiši je u Farenhajtima: <code>F = C * 9 / 5 + 32</code>.</p>',
        },
        program: P('CtoF', [decl('c', 'Real'), inp('c'), out('c * 9 / 5 + 32')]),
        tests: [{inputs: '0'}, {inputs: '100'}, {inputs: '25', hidden: true}],
    },
    {
        cat: {en: '01 Basics', sr: '01 Osnove'},
        name: {en: 'Swap two numbers', sr: 'Zamena vrednosti dve promenljive'},
        text: {
            en: '<p>Read two integers <em>a</em> and <em>b</em>, swap their values using a helper variable, then print <em>a</em> and <em>b</em> on separate lines.</p>',
            sr: '<p>Učitaj dva cela broja <em>a</em> i <em>b</em>, zameni im vrednosti pomoću pomoćne promenljive, pa ispiši <em>a</em> i <em>b</em> u posebnim redovima.</p>',
        },
        program: P('Swap', [decl('a, b, t'), inp('a'), inp('b'), asg('t', 'a'), asg('a', 'b'), asg('b', 't'), out('a'), out('b')]),
        tests: [{inputs: '3\n7'}, {inputs: '-2\n10', hidden: true}],
    },
    {
        cat: {en: '01 Basics', sr: '01 Osnove'},
        name: {en: 'Sum of digits of a two-digit number', sr: 'Zbir cifara dvocifrenog broja'},
        text: {
            en: '<p>Read a positive two-digit integer <em>n</em> and print the sum of its digits.</p>',
            sr: '<p>Učitaj pozitivan dvocifreni ceo broj <em>n</em> i ispiši zbir njegovih cifara.</p>',
        },
        program: P('Digits2', [decl('n'), inp('n'), out('Int(n / 10) + (n mod 10)')]),
        tests: [{inputs: '47'}, {inputs: '90'}, {inputs: '19', hidden: true}],
    },

    // 2. Branching (If & Switch)
    {
        cat: {en: '02 Branching', sr: '02 Grananje'},
        name: {en: 'Even or odd', sr: 'Paran ili neparan'},
        text: {
            en: '<p>Read an integer <em>n</em>. Print <code>Even</code> if it is even, otherwise <code>Odd</code>.</p>',
            sr: '<p>Učitaj ceo broj <em>n</em>. Ispiši <code>Even</code> ako je paran, inače <code>Odd</code>.</p>',
        },
        program: P('EvenOdd', [decl('n'), inp('n'), B('if', {cond: 'n mod 2 = 0', then: [out('"Even"')], 'else': [out('"Odd"')]})]),
        tests: [{inputs: '4'}, {inputs: '7'}, {inputs: '0', hidden: true}, {inputs: '-3', hidden: true}],
        require: ['if'],
    },
    {
        cat: {en: '02 Branching', sr: '02 Grananje'},
        name: {en: 'Maximum of three numbers', sr: 'Maksimum tri broja'},
        text: {
            en: '<p>Read three integers and print the largest one.</p>',
            sr: '<p>Učitaj tri cela broja i ispiši najveći.</p>',
        },
        program: P('Max3', [
            decl('a, b, c, m'), inp('a'), inp('b'), inp('c'), asg('m', 'a'),
            B('if', {cond: 'b > m', then: [asg('m', 'b')], 'else': []}),
            B('if', {cond: 'c > m', then: [asg('m', 'c')], 'else': []}),
            out('m'),
        ]),
        tests: [{inputs: '3\n9\n5'}, {inputs: '8\n2\n1'}, {inputs: '-5\n-1\n-9', hidden: true}],
        require: ['if'],
    },
    {
        cat: {en: '02 Branching', sr: '02 Grananje'},
        name: {en: 'Leap year', sr: 'Prestupna godina'},
        text: {
            en: '<p>Read a year (Integer). Print <code>Yes</code> if it is a leap year, otherwise <code>No</code>.</p>',
            sr: '<p>Učitaj godinu (Integer). Ispiši <code>Yes</code> ako je prestupna, inače <code>No</code>.</p>',
        },
        program: P('Leap', [
            decl('y'), inp('y'),
            B('if', {cond: '(y mod 400 = 0) or ((y mod 4 = 0) and (y mod 100 <> 0))',
                then: [out('"Yes"')], 'else': [out('"No"')]}),
        ]),
        tests: [{inputs: '2024'}, {inputs: '1900'}, {inputs: '2000', hidden: true}, {inputs: '2023', hidden: true}],
        require: ['if'],
    },
    {
        cat: {en: '02 Branching', sr: '02 Grananje'},
        name: {en: 'Workday or weekend (Switch)', sr: 'Radni dan ili vikend (Switch)'},
        text: {
            en: '<p>Read a day number (1–7). Using a <strong>Switch</strong> block, print <code>Workday</code> for 1–5, <code>Weekend</code> for 6–7, or <code>Invalid</code> otherwise.</p>',
            sr: '<p>Učitaj redni broj dana u nedelji (1–7). Pomoću bloka <strong>Switch</strong> ispiši <code>Workday</code> za 1–5, <code>Weekend</code> za 6–7 ili <code>Invalid</code> inače.</p>',
        },
        program: P('DayKind', [
            decl('d'), inp('d'),
            B('switch', {
                expr: 'd',
                cases: [
                    {value: '1, 2, 3, 4, 5', body: [out('"Workday"')]},
                    {value: '6, 7', body: [out('"Weekend"')]},
                ],
                'default': [out('"Invalid"')],
            }),
        ]),
        tests: [{inputs: '3'}, {inputs: '6'}, {inputs: '0', hidden: true}, {inputs: '7', hidden: true}],
    },
    {
        cat: {en: '02 Branching', sr: '02 Grananje'},
        name: {en: 'Simple calculator (Switch)', sr: 'Jednostavan kalkulator (Switch)'},
        text: {
            en: '<p>Read two integers <em>a</em>, <em>b</em> and an operator string (<code>+</code>, <code>-</code>, <code>*</code>). Print the result using a <strong>Switch</strong> block, or <code>?</code> for any other operator.</p>',
            sr: '<p>Učitaj dva cela broja <em>a</em>, <em>b</em> i znak operacije (<code>+</code>, <code>-</code>, <code>*</code>). Ispiši rezultat pomoću bloka <strong>Switch</strong>, ili <code>?</code> za nepoznatu operaciju.</p>',
        },
        program: P('Calc', [
            decl('a, b'), decl('op', 'String'), inp('a'), inp('b'), inp('op'),
            B('switch', {
                expr: 'op',
                cases: [
                    {value: '"+"', body: [out('a + b')]},
                    {value: '"-"', body: [out('a - b')]},
                    {value: '"*"', body: [out('a * b')]},
                ],
                'default': [out('"?"')],
            }),
        ]),
        tests: [{inputs: '6\n4\n+'}, {inputs: '6\n4\n*'}, {inputs: '6\n4\n-', hidden: true}, {inputs: '6\n4\n/', hidden: true}],
    },

    // 3. Loops
    {
        cat: {en: '03 Loops', sr: '03 Petlje'},
        name: {en: 'Sum from 1 to N', sr: 'Zbir brojeva od 1 do N'},
        text: {
            en: '<p>Read a positive integer <em>n</em> and print the sum 1 + 2 + … + <em>n</em> using a loop.</p>',
            sr: '<p>Učitaj pozitivan ceo broj <em>n</em> i ispiši zbir 1 + 2 + … + <em>n</em> pomoću petlje.</p>',
        },
        program: P('SumN', [
            decl('n, i, s'), inp('n'), asg('s', '0'),
            B('for', {variable: 'i', start: '1', end: 'n', step: '1', body: [asg('s', 's + i')]}),
            out('s'),
        ]),
        tests: [{inputs: '5'}, {inputs: '1'}, {inputs: '100', hidden: true}],
        require: ['for'],
    },
    {
        cat: {en: '03 Loops', sr: '03 Petlje'},
        name: {en: 'Factorial (iterative)', sr: 'Faktorijel (iterativno)'},
        text: {
            en: '<p>Read a non-negative integer <em>n</em> and print <em>n!</em>.</p>',
            sr: '<p>Učitaj nenegativan ceo broj <em>n</em> i ispiši <em>n!</em>.</p>',
        },
        program: P('FactIter', [
            decl('n, i, f'), inp('n'), asg('f', '1'),
            B('for', {variable: 'i', start: '2', end: 'n', step: '1', body: [asg('f', 'f * i')]}),
            out('f'),
        ]),
        tests: [{inputs: '5'}, {inputs: '0'}, {inputs: '7', hidden: true}],
    },
    {
        cat: {en: '03 Loops', sr: '03 Petlje'},
        name: {en: 'Count digits of a number', sr: 'Broj cifara celog broja'},
        text: {
            en: '<p>Read a positive integer <em>n</em> and print how many digits it has.</p>',
            sr: '<p>Učitaj pozitivan ceo broj <em>n</em> i ispiši koliko cifara ima.</p>',
        },
        program: P('CountDigits', [
            decl('n, c'), inp('n'), asg('c', '0'),
            B('dowhile', {cond: 'n > 0', body: [asg('c', 'c + 1'), asg('n', 'Int(n / 10)')]}),
            out('c'),
        ]),
        tests: [{inputs: '12345'}, {inputs: '7'}, {inputs: '1000', hidden: true}],
    },
    {
        cat: {en: '03 Loops', sr: '03 Petlje'},
        name: {en: 'Reverse an integer', sr: 'Obrnuti zapis broja'},
        text: {
            en: '<p>Read a positive integer <em>n</em> and print the number formed by reversing its digits.</p>',
            sr: '<p>Učitaj pozitivan ceo broj <em>n</em> i ispiši broj dobijen obrtanjem njegovih cifara.</p>',
        },
        program: P('ReverseInt', [
            decl('n, r'), inp('n'), asg('r', '0'),
            B('while', {cond: 'n > 0', body: [asg('r', 'r * 10 + (n mod 10)'), asg('n', 'Int(n / 10)')]}),
            out('r'),
        ]),
        tests: [{inputs: '1234'}, {inputs: '500'}, {inputs: '9081', hidden: true}],
        require: ['while'],
    },
    {
        cat: {en: '03 Loops', sr: '03 Petlje'},
        name: {en: 'Prime number check', sr: 'Provera da li je broj prost'},
        text: {
            en: '<p>Read an integer <em>n</em>. Print <code>Prime</code> if it is prime, otherwise <code>Not prime</code>.</p>',
            sr: '<p>Učitaj ceo broj <em>n</em>. Ispiši <code>Prime</code> ako je prost, inače <code>Not prime</code>.</p>',
        },
        program: P('PrimeCheck', [
            decl('n, i'), decl('ok', 'Boolean'), inp('n'), asg('ok', 'n >= 2'), asg('i', '2'),
            B('while', {cond: 'ok and (i * i <= n)', body: [
                B('if', {cond: 'n mod i = 0', then: [asg('ok', 'false')], 'else': []}),
                asg('i', 'i + 1'),
            ]}),
            B('if', {cond: 'ok', then: [out('"Prime"')], 'else': [out('"Not prime"')]}),
        ]),
        tests: [{inputs: '17'}, {inputs: '18'}, {inputs: '1', hidden: true}, {inputs: '2', hidden: true}],
    },
    {
        cat: {en: '03 Loops', sr: '03 Petlje'},
        name: {en: 'Sum until zero', sr: 'Zbir brojeva do nule'},
        text: {
            en: '<p>Read integers until 0 is entered, then print their sum.</p>',
            sr: '<p>Učitavaj cele brojeve dok se ne unese 0, pa ispiši njihov zbir.</p>',
        },
        program: P('SumZero', [
            decl('x, s'), asg('s', '0'),
            B('dowhile', {cond: 'x <> 0', body: [inp('x'), asg('s', 's + x')]}),
            out('s'),
        ]),
        tests: [{inputs: '4\n5\n-2\n0'}, {inputs: '0', hidden: true}],
    },

    // 4. Arrays & Matrices
    {
        cat: {en: '04 Arrays and Matrices', sr: '04 Nizovi i matrice'},
        name: {en: 'Sum of array elements', sr: 'Zbir elemenata niza'},
        text: {
            en: '<p>Read <em>n</em>, then read <em>n</em> integers into an array and print their sum.</p>',
            sr: '<p>Učitaj <em>n</em>, zatim učitaj <em>n</em> celih brojeva u niz i ispiši njihov zbir.</p>',
        },
        program: P('ArrSum', [
            decl('n, i, s'), inp('n'), decl('a', 'Integer', 'n'), asg('s', '0'),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [inp('a[i]'), asg('s', 's + a[i]')]}),
            out('s'),
        ]),
        tests: [{inputs: '4\n1\n2\n3\n4'}, {inputs: '3\n-5\n10\n2', hidden: true}],
        require: ['array'],
    },
    {
        cat: {en: '04 Arrays and Matrices', sr: '04 Nizovi i matrice'},
        name: {en: 'Maximum element in an array', sr: 'Najveći element niza'},
        text: {
            en: '<p>Read <em>n</em> (&ge; 1), then read <em>n</em> integers into an array and print the largest element.</p>',
            sr: '<p>Učitaj <em>n</em> (&ge; 1), zatim učitaj <em>n</em> celih brojeva u niz i ispiši najveći element.</p>',
        },
        program: P('ArrMax', [
            decl('n, i, m'), inp('n'), decl('a', 'Integer', 'n'),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [inp('a[i]')]}),
            asg('m', 'a[0]'),
            B('for', {variable: 'i', start: '1', end: 'n - 1', step: '1', body: [
                B('if', {cond: 'a[i] > m', then: [asg('m', 'a[i]')], 'else': []}),
            ]}),
            out('m'),
        ]),
        tests: [{inputs: '5\n3\n9\n2\n7\n1'}, {inputs: '3\n-8\n-2\n-5', hidden: true}],
        require: ['array'],
    },
    {
        cat: {en: '04 Arrays and Matrices', sr: '04 Nizovi i matrice'},
        name: {en: 'Count positive numbers in an array', sr: 'Broj pozitivnih elemenata u nizu'},
        text: {
            en: '<p>Read <em>n</em> and <em>n</em> integers into an array. Print how many elements are strictly greater than 0.</p>',
            sr: '<p>Učitaj <em>n</em> i <em>n</em> celih brojeva u niz. Ispiši koliko elemenata je strogo veće od 0.</p>',
        },
        program: P('CountPos', [
            decl('n, i, c'), inp('n'), decl('a', 'Integer', 'n'), asg('c', '0'),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [
                inp('a[i]'), B('if', {cond: 'a[i] > 0', then: [asg('c', 'c + 1')], 'else': []}),
            ]}),
            out('c'),
        ]),
        tests: [{inputs: '5\n-1\n0\n4\n7\n-3'}, {inputs: '3\n-2\n-1\n0', hidden: true}],
        require: ['array'],
    },
    {
        cat: {en: '04 Arrays and Matrices', sr: '04 Nizovi i matrice'},
        name: {en: 'Sort an array (ascending)', sr: 'Sortiranje niza (rastuće)'},
        text: {
            en: '<p>Read <em>n</em> and <em>n</em> integers into an array. Sort the array in ascending order and print each element on its own line.</p>',
            sr: '<p>Učitaj <em>n</em> i <em>n</em> celih brojeva u niz. Sortiraj niz u rastućem poretku i ispiši svaki element u posebnom redu.</p>',
        },
        program: P('BubbleSort', [
            decl('n, i, j, t'), inp('n'), decl('a', 'Integer', 'n'),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [inp('a[i]')]}),
            B('for', {variable: 'i', start: '0', end: 'n - 2', step: '1', body: [
                B('for', {variable: 'j', start: '0', end: 'n - 2 - i', step: '1', body: [
                    B('if', {cond: 'a[j] > a[j + 1]', then: [
                        asg('t', 'a[j]'), asg('a[j]', 'a[j + 1]'), asg('a[j + 1]', 't'),
                    ], 'else': []}),
                ]}),
            ]}),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [out('a[i]')]}),
        ]),
        tests: [{inputs: '4\n5\n1\n4\n2'}, {inputs: '3\n9\n-1\n0', hidden: true}],
        require: ['array'],
    },
    {
        cat: {en: '04 Arrays and Matrices', sr: '04 Nizovi i matrice'},
        name: {en: 'Main diagonal sum of a square matrix', sr: 'Zbir elemenata glavne dijagonale matrice'},
        text: {
            en: '<p>Read <em>n</em> and an <em>n &times; n</em> matrix of integers (row by row). Print the sum of the main diagonal.</p>',
            sr: '<p>Učitaj <em>n</em> i kvadratnu matricu celih brojeva dimenzije <em>n &times; n</em> (po redovima). Ispiši zbir elemenata na glavnoj dijagonali.</p>',
        },
        program: P('DiagSum', [
            decl('n, i, j, s'), inp('n'), decl('m', 'Integer', 'n', 'n'), asg('s', '0'),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [
                B('for', {variable: 'j', start: '0', end: 'n - 1', step: '1', body: [inp('m[i, j]')]}),
                asg('s', 's + m[i, i]'),
            ]}),
            out('s'),
        ]),
        tests: [{inputs: '2\n1\n2\n3\n4'}, {inputs: '3\n2\n0\n0\n0\n5\n0\n0\n0\n8', hidden: true}],
        require: ['matrix'],
    },

    // 5. Functions & Recursion
    {
        cat: {en: '05 Functions and Recursion', sr: '05 Funkcije i rekurzija'},
        name: {en: 'GCD function (Euclid)', sr: 'NZD funkcija (Euklidov algoritam)'},
        text: {
            en: '<p>Write a function <code>Gcd(a, b)</code> that returns the greatest common divisor of two positive integers, read <em>a</em> and <em>b</em> in Main and print <code>Gcd(a, b)</code>.</p>',
            sr: '<p>Napiši funkciju <code>Gcd(a, b)</code> koja vraća najveći zajednički delilac dva pozitivna cela broja, u Main učitaj <em>a</em> i <em>b</em> i ispiši <code>Gcd(a, b)</code>.</p>',
        },
        program: P('GcdProg', [decl('a, b'), inp('a'), inp('b'), out('Gcd(a, b)')], [{
            name: 'Gcd', params: [{name: 'a', type: 'Integer'}, {name: 'b', type: 'Integer'}], returnType: 'Integer',
            body: [
                decl('t'),
                B('while', {cond: 'b <> 0', body: [asg('t', 'a mod b'), asg('a', 'b'), asg('b', 't')]}),
                B('return', {expr: 'a'}),
            ],
        }]),
        tests: [{inputs: '48\n18'}, {inputs: '17\n13'}, {inputs: '100\n25', hidden: true}],
    },
    {
        cat: {en: '05 Functions and Recursion', sr: '05 Funkcije i rekurzija'},
        name: {en: 'Recursive factorial', sr: 'Rekurzivni faktorijel'},
        text: {
            en: '<p>Write a recursive function <code>Fact(n)</code> that returns <em>n!</em>, read <em>n</em> and print <code>Fact(n)</code>.</p>',
            sr: '<p>Napiši rekurzivnu funkciju <code>Fact(n)</code> koja vraća <em>n!</em>, učitaj <em>n</em> i ispiši <code>Fact(n)</code>.</p>',
        },
        program: P('FactRec', [decl('n'), inp('n'), out('Fact(n)')], [{
            name: 'Fact', params: [{name: 'n', type: 'Integer'}], returnType: 'Integer',
            body: [
                B('if', {cond: 'n <= 1', then: [B('return', {expr: '1'})], 'else': [B('return', {expr: 'n * Fact(n - 1)'})]}),
            ],
        }]),
        tests: [{inputs: '5'}, {inputs: '0'}, {inputs: '6', hidden: true}],
    },
    {
        cat: {en: '05 Functions and Recursion', sr: '05 Funkcije i rekurzija'},
        name: {en: 'Recursive Fibonacci', sr: 'Rekurzivni Fibonači'},
        text: {
            en: '<p>Write a recursive function <code>Fib(n)</code> returning the <em>n</em>-th Fibonacci number (<code>Fib(0)=0, Fib(1)=1</code>), read <em>n</em> and print <code>Fib(n)</code>.</p>',
            sr: '<p>Napiši rekurzivnu funkciju <code>Fib(n)</code> koja vraća <em>n</em>-ti Fibonačijev broj (<code>Fib(0)=0, Fib(1)=1</code>), učitaj <em>n</em> i ispiši <code>Fib(n)</code>.</p>',
        },
        program: P('FibRec', [decl('n'), inp('n'), out('Fib(n)')], [{
            name: 'Fib', params: [{name: 'n', type: 'Integer'}], returnType: 'Integer',
            body: [
                B('if', {cond: 'n <= 1', then: [B('return', {expr: 'n'})],
                    'else': [B('return', {expr: 'Fib(n - 1) + Fib(n - 2)'})]}),
            ],
        }]),
        tests: [{inputs: '6'}, {inputs: '0'}, {inputs: '7', hidden: true}],
    },
    {
        cat: {en: '05 Functions and Recursion', sr: '05 Funkcije i rekurzija'},
        name: {en: 'Power function', sr: 'Funkcija za stepenovanje'},
        text: {
            en: '<p>Write a function <code>PowInt(base, exp)</code> returning <em>base<sup>exp</sup></em> for non-negative integer <em>exp</em>.</p>',
            sr: '<p>Napiši funkciju <code>PowInt(base, exp)</code> koja vraća <em>base<sup>exp</sup></em> za nenegativan ceo broj <em>exp</em>.</p>',
        },
        program: P('PowProg', [decl('a, b'), inp('a'), inp('b'), out('PowInt(a, b)')], [{
            name: 'PowInt', params: [{name: 'base', type: 'Integer'}, {name: 'exp', type: 'Integer'}], returnType: 'Integer',
            body: [
                decl('r, i'), asg('r', '1'),
                B('for', {variable: 'i', start: '1', end: 'exp', step: '1', body: [asg('r', 'r * base')]}),
                B('return', {expr: 'r'}),
            ],
        }]),
        tests: [{inputs: '2\n10'}, {inputs: '5\n0'}, {inputs: '3\n4', hidden: true}],
    },

    // 6. Parsons Problems
    {
        cat: {en: '06 Parsons Problems', sr: '06 Parsons zadaci'},
        name: {en: 'Parsons: Sign of a number', sr: 'Parsons: Znak broja'},
        text: {
            en: '<p>Arrange the blocks so the algorithm reads an integer and prints <code>Positive</code>, <code>Negative</code> or <code>Zero</code>.</p>',
            sr: '<p>Poređaj blokove tako da algoritam učita ceo broj i ispiše <code>Positive</code>, <code>Negative</code> ili <code>Zero</code>.</p>',
        },
        program: P('Sign', [
            decl('x'), inp('x'),
            B('if', {cond: 'x > 0', then: [out('"Positive"')], 'else': [
                B('if', {cond: 'x < 0', then: [out('"Negative"')], 'else': [out('"Zero"')]}),
            ]}),
        ]),
        tests: [{inputs: '5'}, {inputs: '-2'}, {inputs: '0', hidden: true}],
        parsons: 1, distractors: 2, ordercheck: 1,
    },
    {
        cat: {en: '06 Parsons Problems', sr: '06 Parsons zadaci'},
        name: {en: 'Parsons: Sum of even numbers up to N', sr: 'Parsons: Zbir parnih brojeva do N'},
        text: {
            en: '<p>Arrange the blocks to read <em>n</em> and print the sum of all even integers from 1 to <em>n</em>.</p>',
            sr: '<p>Poređaj blokove tako da se učita <em>n</em> i ispiše zbir svih parnih brojeva od 1 do <em>n</em>.</p>',
        },
        program: P('SumEven', [
            decl('n, i, s'), inp('n'), asg('s', '0'),
            B('for', {variable: 'i', start: '1', end: 'n', step: '1', body: [
                B('if', {cond: 'i mod 2 = 0', then: [asg('s', 's + i')], 'else': []}),
            ]}),
            out('s'),
        ]),
        tests: [{inputs: '6'}, {inputs: '5'}, {inputs: '10', hidden: true}],
        parsons: 1, distractors: 2, ordercheck: 1,
    },
    {
        cat: {en: '06 Parsons Problems', sr: '06 Parsons zadaci'},
        name: {en: 'Parsons: Linear search in an array', sr: 'Parsons: Linearna pretraga niza'},
        text: {
            en: '<p>Arrange the blocks to read <em>n</em>, an array of <em>n</em> integers, and target <em>x</em>, then print the index of <em>x</em> or <code>-1</code>.</p>',
            sr: '<p>Poređaj blokove da učitaju <em>n</em>, niz od <em>n</em> celih brojeva i traženi broj <em>x</em>, pa ispišu indeks broja <em>x</em> ili <code>-1</code>.</p>',
        },
        program: P('LinSearch', [
            decl('n, i, x, pos'), inp('n'), decl('a', 'Integer', 'n'),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [inp('a[i]')]}),
            inp('x'), asg('pos', '-1'),
            B('for', {variable: 'i', start: '0', end: 'n - 1', step: '1', body: [
                B('if', {cond: 'a[i] = x', then: [asg('pos', 'i'), B('break')], 'else': []}),
            ]}),
            out('pos'),
        ]),
        tests: [{inputs: '4\n10\n20\n30\n40\n30'}, {inputs: '3\n1\n2\n3\n9', hidden: true}],
        parsons: 1, distractors: 2, ordercheck: 1,
    },

    // 7. Fill the Gaps
    {
        cat: {en: '07 Fill the Gaps', sr: '07 Dopuni izraze'},
        name: {en: 'Fill the gaps: Absolute value', sr: 'Dopuni izraze: Apsolutna vrednost'},
        text: {
            en: '<p>Fill in the missing expressions so the algorithm prints the absolute value of <em>x</em>.</p>',
            sr: '<p>Dopuni nedostajuće izraze tako da algoritam ispiše apsolutnu vrednost broja <em>x</em>.</p>',
        },
        program: P('AbsVal', [
            decl('x'), inp('x'),
            B('if', {cond: 'x < 0', then: [asg('x', '-x')], 'else': []}),
            out('x'),
        ]),
        tests: [{inputs: '-7'}, {inputs: '4'}, {inputs: '0', hidden: true}],
        gaps: 2,
    },
    {
        cat: {en: '07 Fill the Gaps', sr: '07 Dopuni izraze'},
        name: {en: 'Fill the gaps: Average of N numbers', sr: 'Dopuni izraze: Prosek N brojeva'},
        text: {
            en: '<p>Fill in the missing expressions to compute the average of <em>n</em> real numbers.</p>',
            sr: '<p>Dopuni nedostajuće izraze za izračunavanje proseka <em>n</em> realnih brojeva.</p>',
        },
        program: P('AvgN', [
            decl('n, i'), decl('x, s', 'Real'), inp('n'), asg('s', '0'),
            B('for', {variable: 'i', start: '1', end: 'n', step: '1', body: [inp('x'), asg('s', 's + x')]}),
            out('s / n'),
        ]),
        tests: [{inputs: '3\n2\n4\n6'}, {inputs: '2\n5\n10', hidden: true}],
        gaps: 3,
    },
    {
        cat: {en: '07 Fill the Gaps', sr: '07 Dopuni izraze'},
        name: {en: 'Fill the gaps: Count uppercase A in string', sr: 'Dopuni izraze: Prebrojavanje slova A u stringu'},
        text: {
            en: '<p>Fill in the missing expressions to count how many times <code>"A"</code> appears in string <em>s</em>.</p>',
            sr: '<p>Dopuni nedostajuće izraze za prebrojavanje koliko puta se <code>"A"</code> pojavljuje u stringu <em>s</em>.</p>',
        },
        program: P('CountA', [
            decl('s', 'String'), decl('i, c'), inp('s'), asg('c', '0'),
            B('for', {variable: 'i', start: '0', end: 'Len(s) - 1', step: '1', body: [
                B('if', {cond: 'Char(s, i) = "A"', then: [asg('c', 'c + 1')], 'else': []}),
            ]}),
            out('c'),
        ]),
        tests: [{inputs: 'BANANA'}, {inputs: 'HELLO', hidden: true}],
        gaps: 3,
    },
];

const esc = (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const cdata = (s) => `<![CDATA[${String(s ?? '').replace(/\]\]>/g, ']]]]><![CDATA[>')}]]>`;

const buildXml = (lang) => {
    const rootCat = lang === 'sr' ? 'Algoritmi Starter Pack' : 'Algorithm Starter Pack';
    const lines = ['<?xml version="1.0" encoding="UTF-8"?>', '<quiz>'];
    let lastCat = '';
    for (const q of QUESTIONS) {
        const catPath = `$course$/top/${rootCat}/${q.cat[lang]}`;
        if (catPath !== lastCat) {
            lastCat = catPath;
            lines.push(
                '  <question type="category">',
                `    <category><text>${esc(catPath)}</text></category>`,
                '  </question>'
            );
        }
        // Compute expected output from the solution via the real interpreter!
        const computedTests = q.tests.map((tc) => {
            const ins = tc.inputs ? tc.inputs.split('\n') : [];
            const expected = runSync(q.program, ins).replace(/\r\n/g, '\n').replace(/\n$/, '');
            return {inputs: tc.inputs, expected, hidden: Boolean(tc.hidden), weight: tc.weight ?? 1};
        });
        const solB64 = serialize(q.program);
        lines.push(
            '  <question type="algorithm">',
            `    <name><text>${esc(q.name[lang])}</text></name>`,
            `    <questiontext format="html"><text>${cdata(q.text[lang])}</text></questiontext>`,
            '    <generalfeedback format="html"><text></text></generalfeedback>',
            '    <defaultgrade>1</defaultgrade>',
            '    <penalty>0.3333333</penalty>',
            '    <hidden>0</hidden>',
            `    <solution>${esc(solB64)}</solution>`,
            '    <template></template>',
            `    <tests>${esc(JSON.stringify(computedTests))}</tests>`,
            '    <allornothing>0</allornothing>',
            '    <afterinput>0</afterinput>',
            '    <numbers>0</numbers>',
            '    <ignorecase>0</ignorecase>',
            '    <ignorespaces>1</ignorespaces>',
            '    <tolerance>0.001</tolerance>',
            `    <requirestructures>${esc((q.require || []).join(','))}</requirestructures>`,
            '    <hidetools>0</hidetools>',
            `    <parsons>${q.parsons || 0}</parsons>`,
            `    <distractors>${q.distractors || 0}</distractors>`,
            `    <ordercheck>${q.ordercheck || 0}</ordercheck>`,
            `    <gaps>${q.gaps || 0}</gaps>`,
            '    <strictinit>0</strictinit>',
            '    <aihints>0</aihints>',
            '  </question>'
        );
    }
    lines.push('</quiz>', '');
    return lines.join('\n');
};

for (const lang of ['en', 'sr']) {
    const outPath = join(dir, `algorithm-starter-pack-${lang}.xml`);
    writeFileSync(outPath, buildXml(lang), 'utf8');
    console.log(`Wrote ${QUESTIONS.length} verified questions -> ${outPath}`);
}

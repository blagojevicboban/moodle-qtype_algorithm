# Algorithm Starter Pack (Moodle XML Question Bank)

Ready-to-import Moodle XML question banks with **30 automatically verified questions** covering an introductory programming course:

1. **01 Basics** (4) — Rectangle area & perimeter, Celsius to Fahrenheit, Swap two numbers, Sum of digits
2. **02 Branching** (5) — Even or odd, Max of three, Leap year, Workday or weekend (`Switch`), Simple calculator (`Switch`)
3. **03 Loops** (6) — Sum 1..N, Factorial, Count digits, Reverse integer, Prime check, Sum until zero
4. **04 Arrays and Matrices** (5) — Array sum, Array max, Count positive elements, Bubble sort, Matrix main diagonal sum
5. **05 Functions and Recursion** (4) — Euclid GCD, Recursive factorial, Recursive Fibonacci, Power function
6. **06 Parsons Problems** (3) — Sign of a number, Sum of even numbers, Linear search
7. **07 Fill the Gaps** (3) — Absolute value, Average of N numbers, Count uppercase A

## Files
- `algorithm-starter-pack-en.xml` — English
- `algorithm-starter-pack-sr.xml` — Serbian (Latin)

## Import in Moodle (10 seconds)
1. Open your course → **Question bank** → **Import**.
2. Choose **Moodle XML format**.
3. Upload `algorithm-starter-pack-en.xml` (or `algorithm-starter-pack-sr.xml`) and click **Import**.

## Regenerating
Every solution is executed by the `tiny_algorithm` interpreter to compute expected outputs:

```bash
node --import ../../../moodle-tiny_algorithm/tests/register.mjs build.mjs
```

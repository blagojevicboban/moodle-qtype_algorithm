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
 * Strings for component 'qtype_algorithm', language 'es' (Spanish).
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Solo la salida después de la última entrada';
$string['aihints'] = 'Pistas de la IA';
$string['aihints_desc'] = 'Los estudiantes pueden pedir a la IA del sitio pistas sobre errores y pruebas fallidas';
$string['aihints_help'] = 'Con las pistas de la IA activadas en los ajustes de la extensión Editor de algoritmos y un proveedor de IA en el sitio, los estudiantes tienen en el intento los botones Explicar con IA (después de un error) y Pista de la IA (junto a una prueba fallida). La IA recibe el algoritmo del estudiante como pseudocódigo, el error o la prueba visible y el texto de la pregunta, y tiene la instrucción de no dar nunca la solución. Déjelo desactivado en los exámenes.';
$string['answerlegend'] = 'Su algoritmo';
$string['breakalg'] = 'Romper el algoritmo (contraejemplo)';
$string['breakalg_desc'] = 'Los estudiantes introducen valores de entrada que hacen fallar al algoritmo erróneo o producen una salida incorrecta';
$string['breakalg_help'] = 'Los estudiantes ven la solución con una expresión modificada (elegida abajo) y pueden ejecutarla. En lugar de dibujar o corregir el diagrama, introducen valores de entrada (uno por línea) con los que la solución correcta funciona mientras el algoritmo erróneo falla o da una salida diferente.';
$string['breakalgexample'] = 'Ejemplo de entrada de contraejemplo:';
$string['breakalginputlabel'] = 'Entrada de contraejemplo (un valor por línea):';
$string['breakalgintro'] = 'Ejecute e inspeccione el algoritmo siguiente. Introduzca valores de entrada (uno por línea) que expongan el error: el algoritmo correcto funciona con ellos, mientras que este falla o da una salida incorrecta.';
$string['breakalginvalid'] = 'Su entrada no es válida para el algoritmo correcto: {$a}';
$string['breakalgright'] = '¡Contraejemplo válido! Salida esperada: {$a->expected}; salida del algoritmo erróneo: {$a->actual}.';
$string['breakalgrighterr'] = '¡Contraejemplo válido! El algoritmo erróneo se detuvo con un error: {$a}';
$string['breakalgsame'] = 'No es un contraejemplo: ambos algoritmos produjeron la misma salida ({$a}).';
$string['breakalgtoolong'] = 'La entrada es demasiado larga (como máximo {$a} caracteres).';
$string['bugblock'] = 'Bloque con el error';
$string['bugchoice'] = 'El error';
$string['bugchoice_help'] = 'Cada opción cambia una expresión de la solución: una comparación (< en lugar de <=), un operador (+ en lugar de -, and en lugar de or) o un número entero uno mayor o menor. Solo se listan los cambios que hacen fallar al menos una prueba. Los estudiantes ven la solución con el cambio elegido.';
$string['bugfield_cond'] = 'Condición';
$string['bugfield_end'] = 'Valor final';
$string['bugfield_expr'] = 'Expresión';
$string['bugfield_start'] = 'Valor inicial';
$string['bugfield_step'] = 'Paso';
$string['bugfix'] = 'Corrección';
$string['bugfix_desc'] = 'Los estudiantes también escriben la expresión corregida';
$string['bugfix_help'] = 'La mitad de la nota es por el bloque con el error y la otra mitad por una corrección con la que pasan todas las pruebas (cualquier corrección que pase las pruebas es correcta, no solo el texto original).';
$string['bugnoblock'] = 'Elija un bloque';
$string['cachedef_results'] = 'Resultados de las pruebas de las respuestas Algoritmo';
$string['compare'] = 'Qué se compara';
$string['copyfromsolution'] = 'Copiar de la solución';
$string['correctsolution'] = 'La solución del profesor:';
$string['distractors'] = 'Bloques incorrectos adicionales';
$string['distractors_help'] = 'Bloques hechos a partir de bloques de la solución con un pequeño error (< en lugar de <=, - 1 en lugar de + 1, or en lugar de and, un número mayor en uno). Los estudiantes deben dejarlos fuera.';
$string['efficiency'] = 'Eficiencia';
$string['efficiency_blocks'] = 'El algoritmo tiene {$a->blocks} bloques; se permiten como máximo {$a->max}.';
$string['efficiency_growth'] = 'Los pasos del algoritmo crecen como {$a->growth}; se permite como máximo {$a->max}.';
$string['efficiency_growthunknown'] = 'No se pudo medir el crecimiento del algoritmo: necesita un tamaño n (una asignación como n = 10, o la primera entrada) y debe ejecutarse para n = 10, 20 y 50.';
$string['efficiency_steps'] = 'Prueba {$a->n}: el algoritmo dio {$a->steps} pasos; se permiten como máximo {$a->max}.';
$string['efficiencypenalty'] = 'Penalización para una respuesta no suficientemente eficiente (%)';
$string['efficiencypenalty_help'] = 'Cuando la respuesta pasa las pruebas pero incumple una condición de eficiencia (pasos, crecimiento o bloques), este porcentaje se resta de su calificación. 100 no da puntos a esa respuesta, 0 solo muestra el mensaje.';
$string['efficiencypenaltyapplied'] = 'Por esto se resta un {$a} % de la calificación.';
$string['efficiencypenaltyrange'] = 'La penalización es un porcentaje de 0 a 100.';
$string['emptytemplate'] = 'Vacío';
$string['expected'] = 'Esperado';
$string['exportcodelab'] = 'Exportar a CodeLab (.xml)';
$string['failed'] = 'Fallida';
$string['findbug'] = 'Pregunta "encuentre el error"';
$string['findbug_desc'] = 'Los estudiantes ven la solución con una expresión cambiada y encuentran el bloque con el error';
$string['findbug_help'] = 'Los estudiantes no dibujan: ven la solución con un error (una expresión cambiada), pueden ejecutarla y eligen el bloque con el error. Las pruebas comprueban que el error se detecta y, si se pide una corrección, comprueban la corrección. No se usan Parsons ni completar huecos.';
$string['findbugchoose'] = 'Elija el error.';
$string['findbugcorrect'] = 'El error: {$a->wrong} en lugar de {$a->right}.';
$string['findbugfails'] = 'pruebas que fallan: {$a}';
$string['findbugfixright'] = 'Su corrección pasa todas las pruebas.';
$string['findbugfixwrong'] = 'Su corrección no pasa todas las pruebas.';
$string['findbugintro'] = 'El algoritmo de abajo tiene un error: se cambió una expresión. Ejecútelo, encuentre el bloque con el error y elíjalo.';
$string['findbugintrofix'] = 'El algoritmo de abajo tiene un error: se cambió una expresión. Ejecútelo, encuentre el bloque con el error, elíjalo y corrija la expresión.';
$string['findbugneedtests'] = 'Una pregunta "encuentre el error" necesita al menos una prueba.';
$string['findbugnone'] = 'Ningún cambio de una expresión hace fallar una prueba: añada pruebas o cambie la solución.';
$string['findbugnotdetected'] = 'Con este error no falla ninguna prueba: elija otro o añada pruebas.';
$string['findbugrandom'] = 'Error al azar';
$string['findbugright'] = 'Ha encontrado el bloque con el error.';
$string['findbugsummary'] = 'Bloque: {$a}';
$string['findbugtests'] = 'Lo que debe hacer el algoritmo';
$string['findbugwrong'] = 'Este no es el bloque con el error.';
$string['gaps'] = 'Completar huecos';
$string['gaps_help'] = 'Si es mayor que 0, los estudiantes no dibujan el algoritmo: reciben la solución con este número de expresiones y condiciones vaciadas (elegidas al azar al empezar el intento) y escriben solo las partes que faltan. Los bloques no se pueden añadir, mover ni borrar. La respuesta se califica con las pruebas. No se usa en un problema de Parsons.';
$string['gapsintro'] = 'Complete los huecos: escriba las expresiones que faltan en los bloques marcados con un hueco (___). Los bloques se quedan donde están.';
$string['got'] = 'Su salida';
$string['grademethod'] = 'Calificación';
$string['grademethod_all'] = 'Nota completa solo cuando pasan todas las pruebas';
$string['grademethod_proportional'] = 'Proporción de pruebas superadas, según su peso';
$string['gradingnote'] = 'Con pruebas, la respuesta se califica automáticamente: el algoritmo se ejecuta con las entradas de cada prueba y su salida se compara con la salida de su solución. Sin pruebas, usted califica la respuesta manualmente.';
$string['growth_o1'] = '1 (constante)';
$string['growth_ologn'] = 'log n';
$string['growth_on'] = 'n (lineal)';
$string['growth_on2'] = 'n² (cuadrático)';
$string['growth_on3'] = 'n³ (cúbico)';
$string['growth_onlogn'] = 'n log n';
$string['hiddentest'] = 'Prueba oculta';
$string['hidetools'] = 'Ocultar el código generado y la importación y exportación de archivos';
$string['hidetools_help'] = 'Los estudiantes no ven el panel del código, la importación y exportación .fprg ni los botones de imagen en el editor del intento. Esto desanima a copiar código del diagrama (o un diagrama de un archivo); no bloquea nada. La revisión después del intento muestra el código como siempre.';
$string['ignorecase'] = 'Mayúsculas y minúsculas son iguales';
$string['ignorespaces'] = 'Los espacios de más no cuentan';
$string['inputs'] = 'Entrada';
$string['lockall'] = 'Bloquear todos los bloques';
$string['lockedchanged'] = 'Un bloque bloqueado de la plantilla se cambió, se sacó o se borró. La respuesta no recibe puntos.';
$string['lockedintro'] = 'Los bloques con candado están dados y no se pueden cambiar, mover ni borrar. Añada sus propios bloques a su alrededor.';
$string['lockedtemplatehint'] = 'Los bloques bloqueados (candado) se dan a los estudiantes: no pueden cambiarlos, moverlos ni borrarlos, pero sí añadir bloques a su alrededor. Elija un bloque y pulse Bloquear en su panel.';
$string['maxblocks'] = 'Máximo de bloques';
$string['maxblocks_help'] = 'La respuesta puede tener como máximo este número de bloques en todas sus funciones (0: sin límite). Una solución corta suele ser más clara.';
$string['maxblocksnegative'] = 'El número de bloques no puede ser negativo.';
$string['maxgrowth'] = 'Los pasos pueden crecer como máximo como';
$string['maxgrowth_help'] = 'La respuesta se ejecuta para n = 10, 20, 50, 100, 200 y 500, se cuentan sus pasos, y el crecimiento que mejor se ajusta no debe ser más rápido que el elegido aquí (Complejidad en el editor mide de la misma forma). El tamaño n es una asignación de un número entero como n = 10 en la función principal, o si no el primer valor que lee el algoritmo; los demás valores que lee son números enteros aleatorios.';
$string['maxgrowth_none'] = 'Sin límite';
$string['missingstructures'] = 'El algoritmo debe usar: {$a}. La respuesta no obtiene puntos.';
$string['noalgorithm'] = 'No se envió ningún algoritmo.';
$string['noinput'] = 'El algoritmo pide más entradas de las que da la prueba.';
$string['nosolution'] = 'Dibuje la solución: las salidas esperadas de las pruebas se calculan a partir de ella.';
$string['numbers'] = 'Solo los números (el texto alrededor puede ser cualquiera)';
$string['numbers_help'] = 'Solo se comparan los números de la salida, en orden, así que los estudiantes pueden escribir cualquier texto alrededor. Con "Solo la salida después de la última entrada", los mensajes como "Introduzca un número" tampoco cuentan.';
$string['ordercheck'] = 'Comprobar el orden';
$string['ordercheck_desc'] = 'Los estudiantes pueden comprobar el orden de sus bloques';
$string['ordercheck_help'] = 'Los estudiantes tienen un botón Comprobar el orden: marca los bloques que no están en su lugar (en el bucle o la rama equivocada, en el orden equivocado o bloques incorrectos de más) sin ejecutar el algoritmo. No se muestra la solución. Comprobar no tiene coste, así que úselo para practicar.';
$string['paramsets'] = 'Variantes de parámetros (por estudiante)';
$string['paramsets_help'] = 'Variantes opcionales de la pregunta, una por línea como pares clave=valor separados por ; o , (por ejemplo: k=3; limit=20). Marcadores como {k} y {limit} se reemplazan en el enunciado, la solución, la plantilla y las pruebas, y cada estudiante recibe una variante.';
$string['parsons'] = 'Problema de Parsons';
$string['parsons_desc'] = 'Los estudiantes reciben los bloques de la solución en orden aleatorio y los ordenan';
$string['parsons_help'] = 'Los estudiantes no dibujan el algoritmo: reciben todos los bloques de la solución, en orden aleatorio, con los bucles y las ramas vacíos, y mueven los bloques a su lugar. No pueden añadir bloques ni cambiar su texto. La respuesta se califica con las pruebas, como cualquier otra. No se usa la plantilla inicial.';
$string['parsonsintro'] = 'Ordene los bloques dados: mueva cada bloque a su lugar (también dentro de bucles y ramas) y elimine los bloques que no corresponden.';
$string['passed'] = 'Superada';
$string['pasteexercise'] = 'Pegar ejercicio';
$string['pasteexercisebad'] = 'Esto no es un ejercicio copiado con "Copiar para una pregunta".';
$string['pasteexercisedone'] = 'La solución y las opciones se han rellenado.';
$string['pasteexercisehere'] = 'Pegue aquí lo copiado con "Copiar para una pregunta"';
$string['pleasebreakalg'] = 'Introduzca valores de entrada para el contraejemplo.';
$string['pleasedrawalgorithm'] = 'Dibuje un algoritmo: añada al menos un bloque.';
$string['pleasefindbug'] = 'Elija el bloque con el error.';
$string['pleasepredict'] = 'Escriba el valor.';
$string['pleasetrace'] = 'Rellene al menos una celda de la tabla.';
$string['pluginname'] = 'Algoritmo';
$string['pluginname_help'] = 'El estudiante dibuja un algoritmo como diagrama de flujo en la pregunta y puede ejecutarlo. Con pruebas, la respuesta se califica automáticamente; sin pruebas, la califica el profesor.';
$string['pluginnameadding'] = 'Añadiendo una pregunta Algoritmo';
$string['pluginnameediting'] = 'Editando una pregunta Algoritmo';
$string['pluginnamesummary'] = 'El estudiante dibuja un algoritmo como diagrama de flujo y puede ejecutarlo. Se califica automáticamente con pruebas calculadas a partir de la solución del profesor, o manualmente.';
$string['predict'] = 'Pregunta de predicción';
$string['predict_desc'] = 'Los estudiantes escriben el valor de una variable antes de que se ejecute un bloque de la solución';
$string['predict_help'] = 'Los estudiantes no dibujan: ven la solución con un bloque marcado y escriben el valor que tiene la variable justo antes de que se ejecute ese bloque. El valor se calcula a partir de la solución con las entradas indicadas abajo. Mientras la pregunta está abierta no se puede ejecutar el algoritmo; después del intento sí. Los números se comparan como números (con la tolerancia), el texto sin comillas. No se usan pruebas, Parsons ni completar huecos.';
$string['predictanswer'] = 'Valor calculado a partir de la solución';
$string['predictblock'] = 'Bloque';
$string['predictcorrect'] = 'El valor correcto es: {$a}';
$string['predictinputs'] = 'Valores de entrada';
$string['predictneedvar'] = 'Introduzca el nombre de la variable.';
$string['predictnovalue'] = 'La solución no tiene valor para esa variable antes de ese bloque (compruebe el bloque, la variable, la vez y las entradas).';
$string['predictnth'] = 'Qué vez se ejecuta el bloque';
$string['predictnth_help'] = '1 pregunta por la primera vez que se ejecuta el bloque, 2 por la segunda y así sucesivamente. 0 pregunta por la última vez.';
$string['predictprompt'] = '¿Cuál es el valor de {$a->var} justo antes de ejecutar el bloque marcado, ejecución número {$a->nth}?';
$string['predictpromptlast'] = '¿Cuál es el valor de {$a->var} justo antes de ejecutar el bloque marcado por última vez?';
$string['predictsolutionfails'] = 'La solución se detiene con un error antes de conocer ese valor: {$a}';
$string['predicttoolong'] = 'El valor es demasiado largo (máximo {$a} caracteres).';
$string['predictvar'] = 'Variable';
$string['privacy:metadata'] = 'El tipo de pregunta Algoritmo no guarda datos personales. Las respuestas las guarda el motor de preguntas de Moodle. El navegador guarda algunos ajustes de visualización (código y variables mostrados u ocultos) en su almacenamiento local.';
$string['responsesummary'] = 'Algoritmo con {$a->blocks} bloque(s) en {$a->functions} función(es)';
$string['rule_aihints'] = 'Puede pedir una pista a la IA después de un error o una prueba fallida; no da la solución.';
$string['rule_ignorecase'] = 'Mayúsculas y minúsculas son iguales.';
$string['rule_ignorespaces'] = 'Los espacios de más no cuentan.';
$string['rule_maxblocks'] = 'Como máximo {$a} bloques.';
$string['rule_maxgrowth'] = 'Los pasos deben crecer como máximo como {$a}.';
$string['rule_numbers'] = 'Las pruebas comparan solo los números que escribe su algoritmo, en orden.';
$string['rule_numbersafter'] = 'Las pruebas comparan solo los números que escribe su algoritmo después de la última entrada, en orden; el texto alrededor puede ser cualquiera.';
$string['rule_stepfactor'] = 'En cada prueba, como máximo {$a} veces los pasos de la solución del profesor.';
$string['rule_strictinit'] = 'Cada variable, elemento de vector y campo debe recibir un valor antes de usarse.';
$string['rule_structures'] = 'El algoritmo debe usar: {$a}.';
$string['rule_text'] = 'Las pruebas comparan todo lo que escribe su algoritmo.';
$string['rule_textafter'] = 'Las pruebas comparan lo que escribe su algoritmo después de la última entrada.';
$string['rule_tolerance'] = 'Los números pueden diferir en {$a}.';
$string['showtests'] = 'Pruebas en el intento';
$string['showtests_desc'] = 'Los estudiantes pueden ejecutar las pruebas no ocultas mientras trabajan';
$string['solution'] = 'Solución';
$string['solutionandtests'] = 'Solución y pruebas';
$string['solutionblocks'] = 'La solución tiene {$a} bloques, más que este límite.';
$string['solutionfails'] = 'La solución falla en la prueba {$a->n}: {$a->error}';
$string['solutiongrowth'] = 'Los pasos de la solución crecen como {$a}, más rápido que este límite.';
$string['solutionnogrowth'] = 'No se puede medir el crecimiento de la solución: necesita un tamaño n (una asignación como n = 10, o la primera entrada) y debe ejecutarse para n = 10, 20 y 50.';
$string['stepfactor'] = 'Pasos comparados con la solución';
$string['stepfactor_help'] = 'En cada prueba, la respuesta puede dar como máximo este número de veces los pasos de la solución del profesor (0: sin límite). Con 1.5 una respuesta puede necesitar la mitad de pasos más que la solución. Un paso es un bloque ejecutado, como en el contador de pasos del editor.';
$string['stepfactorrange'] = 'Use 0 para ningún límite, o un número desde 1.';
$string['strictinit'] = 'Inicialización estricta';
$string['strictinit_desc'] = 'Una variable debe recibir un valor antes de usarse';
$string['strictinit_help'] = 'Como en C, C++ y Java: leer una variable, un elemento de un vector o un campo antes de que tenga valor detiene el algoritmo con un error (en las ejecuciones del estudiante y en la calificación), y el código generado en C, C++, Java y C# declara las variables sin valor inicial. Sin esta opción una variable declarada empieza en 0, texto vacío o false.';
$string['structure_array'] = 'vector';
$string['structure_dowhile'] = 'Bucle Hacer';
$string['structure_for'] = 'Bucle Para';
$string['structure_if'] = 'Si';
$string['structure_matrix'] = 'matriz';
$string['structure_record'] = 'registro';
$string['structure_while'] = 'Bucle Mientras';
$string['structures'] = 'Estructuras requeridas';
$string['structures_help'] = 'Si la respuesta no usa todas las estructuras marcadas aquí, no obtiene puntos, aunque pase las pruebas.';
$string['studenteditor'] = 'Editor del estudiante';
$string['template'] = 'Plantilla inicial';
$string['test'] = 'Prueba';
$string['testerror'] = 'Prueba {$a}: se detuvo con un error';
$string['testfailed'] = 'Prueba {$a}: salida distinta';
$string['testpassed'] = 'Prueba {$a}: superada';
$string['tests'] = 'Pruebas';
$string['tests_help'] = 'Añada pruebas y escriba sus entradas, un valor por línea ("" para un valor vacío). Una prueba también puede llamar a una de las funciones del algoritmo: elija la función y escriba sus argumentos, por ejemplo 2, 3; se compara el valor que devuelve. Las salidas esperadas se calculan a partir de su solución al guardar la pregunta. Cada prueba tiene un peso (1 salvo que lo cambie): una prueba con peso 2 cuenta doble. Las pruebas ocultas se califican, pero los estudiantes no ven sus entradas ni salidas.';
$string['testssummary'] = 'Pruebas superadas: {$a->passed} de {$a->total}';
$string['tolerance'] = 'Tolerancia para los números';
$string['tolerance_help'] = 'Los números de la salida pueden diferir de los esperados como máximo en esta cantidad, por ejemplo 0.01. El resto de la línea debe ser igual. 0 compara los números exactamente.';
$string['tolerancenegative'] = 'La tolerancia no puede ser negativa.';
$string['toolarge'] = 'El algoritmo es demasiado grande: puede tener como máximo {$a} bloques.';
$string['tracecell'] = '{$a->var}, pasada {$a->run}';
$string['tracecorrect'] = 'La tabla correcta:';
$string['tracenone'] = 'Sin tabla: un valor';
$string['traceprompt'] = 'Rellene la tabla: el valor de cada variable justo antes de que se ejecute el bloque marcado, en sus primeras {$a} pasadas.';
$string['tracerows'] = 'Filas de la tabla de seguimiento';
$string['tracerows_help'] = '0 pide un valor (los campos de abajo). Un número de 1 a 12 pide una tabla: una fila por cada una de las primeras pasadas del bloque marcado y una columna por cada variable indicada en el campo Variables. Cada celda vale lo mismo; los números se comparan como números (con la tolerancia), el texto sin comillas.';
$string['tracerun'] = 'Pasada {$a}';
$string['tracevars'] = 'Variables (columnas)';
$string['unlockall'] = 'Desbloquear todos los bloques';
$string['usetemplate'] = 'Los estudiantes empiezan desde una plantilla aparte en lugar de un diagrama vacío';
$string['weight'] = 'Peso';

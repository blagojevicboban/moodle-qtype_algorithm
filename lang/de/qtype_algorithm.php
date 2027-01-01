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
 * Strings for component 'qtype_algorithm', language 'de' (German).
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Nur die Ausgabe nach der letzten Eingabe';
$string['aihints'] = 'KI-Hinweise';
$string['aihints_desc'] = 'Lernende dürfen die KI der Website um Hinweise zu Fehlern und fehlgeschlagenen Tests bitten';
$string['aihints_help'] = 'Wenn KI-Hinweise in den Einstellungen des Algorithmus-Editor-Plugins aktiviert sind und die Website einen KI-Anbieter hat, erhalten Lernende im Versuch die Schaltflächen Mit KI erklären (nach einem Fehler) und Hinweis von der KI (neben einem fehlgeschlagenen Test). Die KI erhält den Algorithmus der/des Lernenden als Pseudocode, den Fehler oder den sichtbaren Test und den Fragetext und wird angewiesen, niemals die Lösung zu verraten. In Prüfungen ausgeschaltet lassen.';
$string['answerlegend'] = 'Ihr Algorithmus';
$string['breakalg'] = 'Algorithmus widerlegen (Gegenbeispiel)';
$string['breakalg_desc'] = 'Lernende geben Eingabewerte ein, bei denen der fehlerhafte Algorithmus scheitert oder ein falsches Ergebnis liefert';
$string['breakalg_help'] = 'Lernende sehen die Lösung mit einem geänderten Ausdruck (unten gewählt) und können sie ausführen. Statt das Diagramm zu zeichnen oder zu korrigieren, geben sie Eingabewerte (einen pro Zeile) ein, bei denen die korrekte Lösung funktioniert, der fehlerhafte Algorithmus jedoch scheitert oder eine andere Ausgabe liefert.';
$string['breakalgexample'] = 'Beispiel für ein Gegenbeispiel:';
$string['breakalginputlabel'] = 'Eingabe für das Gegenbeispiel (ein Wert pro Zeile):';
$string['breakalgintro'] = 'Führen Sie den folgenden Algorithmus aus und untersuchen Sie ihn. Geben Sie Eingabewerte (einen pro Zeile) ein, die den Fehler aufdecken: Der korrekte Algorithmus funktioniert damit, während dieser scheitert oder eine falsche Ausgabe liefert.';
$string['breakalginvalid'] = 'Ihre Eingabe ist für den korrekten Algorithmus ungültig: {$a}';
$string['breakalgright'] = 'Gültiges Gegenbeispiel! Erwartete Ausgabe: {$a->expected}; Ausgabe des fehlerhaften Algorithmus: {$a->actual}.';
$string['breakalgrighterr'] = 'Gültiges Gegenbeispiel! Der fehlerhafte Algorithmus brach mit einem Fehler ab: {$a}';
$string['breakalgsame'] = 'Kein Gegenbeispiel: Beide Algorithmen lieferten dieselbe Ausgabe ({$a}).';
$string['breakalgtoolong'] = 'Die Eingabe ist zu lang (höchstens {$a} Zeichen).';
$string['bugblock'] = 'Block mit dem Fehler';
$string['bugchoice'] = 'Der Fehler';
$string['bugchoice_help'] = 'Jede Auswahl ändert einen Ausdruck der Lösung: einen Vergleich (< statt <=), einen Operator (+ statt -, and statt or) oder eine ganze Zahl um eins größer oder kleiner. Aufgeführt sind nur die Änderungen, bei denen mindestens ein Test fehlschlägt. Die Lernenden sehen die Lösung mit der gewählten Änderung.';
$string['bugfield_cond'] = 'Bedingung';
$string['bugfield_end'] = 'Endwert';
$string['bugfield_expr'] = 'Ausdruck';
$string['bugfield_start'] = 'Startwert';
$string['bugfield_step'] = 'Schrittweite';
$string['bugfix'] = 'Korrektur';
$string['bugfix_desc'] = 'Die Lernenden geben auch den korrigierten Ausdruck ein';
$string['bugfix_help'] = 'Die Hälfte der Punkte gibt es für den Block mit dem Fehler, die andere Hälfte für eine Korrektur, mit der alle Tests bestehen (jede Korrektur, die die Tests besteht, ist richtig, nicht nur der ursprüngliche Text).';
$string['bugnoblock'] = 'Block wählen';
$string['cachedef_results'] = 'Testergebnisse von Algorithmus-Antworten';
$string['compare'] = 'Was verglichen wird';
$string['copyfromsolution'] = 'Aus der Lösung kopieren';
$string['correctsolution'] = 'Die Lösung der Lehrkraft:';
$string['distractors'] = 'Zusätzliche falsche Blöcke';
$string['distractors_help'] = 'Blöcke, die aus Blöcken der Lösung mit einem kleinen Fehler entstehen (< statt <=, - 1 statt + 1, or statt and, eine um eins größere Zahl). Lernende müssen sie weglassen.';
$string['efficiency'] = 'Effizienz';
$string['efficiency_blocks'] = 'Der Algorithmus hat {$a->blocks} Blöcke; höchstens {$a->max} sind erlaubt.';
$string['efficiency_growth'] = 'Die Schritte des Algorithmus wachsen wie {$a->growth}; höchstens {$a->max} ist erlaubt.';
$string['efficiency_growthunknown'] = 'Das Wachstum des Algorithmus konnte nicht gemessen werden: Er braucht eine Größe n (eine Zuweisung wie n = 10 oder die erste Eingabe) und muss für n = 10, 20 und 50 laufen.';
$string['efficiency_steps'] = 'Test {$a->n}: Der Algorithmus brauchte {$a->steps} Schritte; höchstens {$a->max} sind erlaubt.';
$string['efficiencypenalty'] = 'Abzug für eine nicht ausreichend effiziente Antwort (%)';
$string['efficiencypenalty_help'] = 'Wenn die Antwort die Tests besteht, aber eine Effizienzbedingung verletzt (Schritte, Wachstum oder Blöcke), wird dieser Prozentsatz von ihrer Bewertung abgezogen. 100 gibt einer solchen Antwort keine Punkte, 0 zeigt nur die Meldung.';
$string['efficiencypenaltyapplied'] = 'Deshalb werden {$a} % von der Bewertung abgezogen.';
$string['efficiencypenaltyrange'] = 'Der Abzug ist ein Prozentsatz von 0 bis 100.';
$string['emptytemplate'] = 'Leer';
$string['expected'] = 'Erwartet';
$string['exportcodelab'] = 'Nach CodeLab exportieren (.xml)';
$string['failed'] = 'Nicht bestanden';
$string['findbug'] = 'Fehlersuche-Frage';
$string['findbug_desc'] = 'Die Lernenden sehen die Lösung mit einem geänderten Ausdruck und finden den Block mit dem Fehler';
$string['findbug_help'] = 'Die Lernenden zeichnen nicht: Sie sehen die Lösung mit einem Fehler (einem geänderten Ausdruck), können sie ausführen und wählen den Block mit dem Fehler. Die Tests prüfen, dass der Fehler bemerkt wird, und, wenn eine Korrektur verlangt wird, die Korrektur. Parsons und Lückentext werden nicht verwendet.';
$string['findbugchoose'] = 'Wählen Sie den Fehler.';
$string['findbugcorrect'] = 'Der Fehler: {$a->wrong} statt {$a->right}.';
$string['findbugfails'] = 'fehlgeschlagene Tests: {$a}';
$string['findbugfixright'] = 'Ihre Korrektur besteht alle Tests.';
$string['findbugfixwrong'] = 'Ihre Korrektur besteht nicht alle Tests.';
$string['findbugintro'] = 'Der Algorithmus unten hat einen Fehler: Ein Ausdruck wurde geändert. Führen Sie ihn aus, finden Sie den Block mit dem Fehler und wählen Sie ihn.';
$string['findbugintrofix'] = 'Der Algorithmus unten hat einen Fehler: Ein Ausdruck wurde geändert. Führen Sie ihn aus, finden Sie den Block mit dem Fehler, wählen Sie ihn und korrigieren Sie den Ausdruck.';
$string['findbugneedtests'] = 'Eine Fehlersuche-Frage braucht mindestens einen Test.';
$string['findbugnone'] = 'Keine Änderung eines Ausdrucks lässt einen Test fehlschlagen: Fügen Sie Tests hinzu oder ändern Sie die Lösung.';
$string['findbugnotdetected'] = 'Mit diesem Fehler schlägt kein Test fehl: Wählen Sie einen anderen oder fügen Sie Tests hinzu.';
$string['findbugrandom'] = 'Zufälliger Fehler';
$string['findbugright'] = 'Sie haben den Block mit dem Fehler gefunden.';
$string['findbugsummary'] = 'Block: {$a}';
$string['findbugtests'] = 'Was der Algorithmus tun soll';
$string['findbugwrong'] = 'Das ist nicht der Block mit dem Fehler.';
$string['gaps'] = 'Lücken füllen';
$string['gaps_help'] = 'Bei mehr als 0 zeichnen die Lernenden den Algorithmus nicht: Sie erhalten die Lösung mit so vielen geleerten Ausdrücken und Bedingungen (zufällig beim Start des Versuchs gewählt) und geben nur die fehlenden Teile ein. Blöcke können nicht hinzugefügt, verschoben oder gelöscht werden. Die Antwort wird mit den Tests bewertet. Nicht bei einer Parsons-Aufgabe.';
$string['gapsintro'] = 'Lücken füllen: Geben Sie die fehlenden Ausdrücke in die mit einer Lücke (___) markierten Blöcke ein. Die Blöcke bleiben an ihrem Platz.';
$string['got'] = 'Ihre Ausgabe';
$string['grademethod'] = 'Bewertung';
$string['grademethod_all'] = 'Volle Punktzahl nur, wenn alle Tests bestehen';
$string['grademethod_proportional'] = 'Anteil der bestandenen Tests, nach ihrem Gewicht';
$string['gradingnote'] = 'Mit Tests wird die Antwort automatisch bewertet: Der Algorithmus läuft mit den Eingaben jedes Tests, und seine Ausgabe wird mit der Ausgabe Ihrer Lösung verglichen. Ohne Tests bewerten Sie die Antwort manuell.';
$string['growth_o1'] = '1 (konstant)';
$string['growth_ologn'] = 'log n';
$string['growth_on'] = 'n (linear)';
$string['growth_on2'] = 'n² (quadratisch)';
$string['growth_on3'] = 'n³ (kubisch)';
$string['growth_onlogn'] = 'n log n';
$string['hiddentest'] = 'Verborgener Test';
$string['hidetools'] = 'Erzeugten Code sowie Dateiimport und -export ausblenden';
$string['hidetools_help'] = 'Lernende sehen im Editor des Versuchs weder den Codebereich noch den .fprg-Import und -Export oder die Bild-Schaltflächen. Das erschwert das Kopieren von Code aus dem Diagramm (oder eines Diagramms aus einer Datei); es sperrt nichts. Die Überprüfung nach dem Versuch zeigt den Code wie gewohnt.';
$string['ignorecase'] = 'Groß- und Kleinbuchstaben sind gleich';
$string['ignorespaces'] = 'Zusätzliche Leerzeichen zählen nicht';
$string['inputs'] = 'Eingabe';
$string['lockall'] = 'Alle Blöcke sperren';
$string['lockedchanged'] = 'Ein gesperrter Block der Vorlage wurde geändert, herausgenommen oder gelöscht. Die Antwort erhält keine Punkte.';
$string['lockedintro'] = 'Blöcke mit einem Schloss sind vorgegeben und können nicht geändert, verschoben oder gelöscht werden. Fügen Sie eigene Blöcke um sie herum hinzu.';
$string['lockedtemplatehint'] = 'Gesperrte Blöcke (Schloss) werden den Studierenden vorgegeben: Sie können sie nicht ändern, verschieben oder löschen, aber Blöcke um sie herum hinzufügen. Wählen Sie einen Block und klicken Sie in seinem Bereich auf Sperren.';
$string['maxblocks'] = 'Höchstens Blöcke';
$string['maxblocks_help'] = 'Die Antwort darf in all ihren Funktionen zusammen höchstens so viele Blöcke haben (0: keine Grenze). Eine kurze Lösung ist oft eine klarere.';
$string['maxblocksnegative'] = 'Die Anzahl der Blöcke kann nicht negativ sein.';
$string['maxgrowth'] = 'Schritte dürfen höchstens wachsen wie';
$string['maxgrowth_help'] = 'Die Antwort läuft für n = 10, 20, 50, 100, 200 und 500, ihre Schritte werden gezählt, und das Wachstum, das am besten passt, darf nicht schneller sein als das hier gewählte (Komplexität im Editor misst genauso). Die Größe n ist eine Zuweisung einer ganzen Zahl wie n = 10 in der Hauptfunktion, sonst der erste Wert, den der Algorithmus liest; die anderen gelesenen Werte sind zufällige ganze Zahlen.';
$string['maxgrowth_none'] = 'Keine Grenze';
$string['missingstructures'] = 'Der Algorithmus muss Folgendes verwenden: {$a}. Die Antwort erhält keine Punkte.';
$string['noalgorithm'] = 'Es wurde kein Algorithmus abgegeben.';
$string['noinput'] = 'Der Algorithmus verlangt mehr Eingaben, als der Test liefert.';
$string['nosolution'] = 'Zeichnen Sie die Lösung: Die erwarteten Ausgaben der Tests werden aus ihr berechnet.';
$string['numbers'] = 'Nur die Zahlen (der Text um sie herum ist beliebig)';
$string['numbers_help'] = 'Nur die Zahlen in der Ausgabe werden der Reihe nach verglichen, Lernende können also beliebigen Text um sie herum schreiben. Mit „Nur die Ausgabe nach der letzten Eingabe“ zählen auch Aufforderungen wie „Gib eine Zahl ein“ nicht.';
$string['ordercheck'] = 'Reihenfolge prüfen';
$string['ordercheck_desc'] = 'Lernende dürfen die Reihenfolge ihrer Blöcke prüfen';
$string['ordercheck_help'] = 'Die Lernenden erhalten eine Schaltfläche Reihenfolge prüfen: Sie markiert die Blöcke, die nicht an ihrem Platz sind (in der falschen Schleife oder Verzweigung, in falscher Reihenfolge oder überzählige falsche Blöcke), ohne den Algorithmus auszuführen. Die Lösung wird nicht gezeigt. Das Prüfen kostet nichts, daher eignet es sich zum Üben.';
$string['paramsets'] = 'Parametervarianten (pro Lernendem)';
$string['paramsets_help'] = 'Optionale Varianten der Frage, eine pro Zeile als Schlüssel=Wert-Paare getrennt durch ; oder , (z. B. k=3; limit=20). Platzhalter wie {k} und {limit} werden in Fragetext, Lösung, Vorlage und Tests ersetzt; jede lernende Person erhält eine Variante.';
$string['parsons'] = 'Parsons-Aufgabe';
$string['parsons_desc'] = 'Lernende erhalten die Blöcke der Lösung in zufälliger Reihenfolge und ordnen sie an';
$string['parsons_help'] = 'Lernende zeichnen den Algorithmus nicht: Sie erhalten jeden Block der Lösung in zufälliger Reihenfolge, mit leeren Schleifen und Verzweigungen, und verschieben die Blöcke an ihre Plätze. Sie können keine Blöcke hinzufügen und ihren Text nicht ändern. Die Antwort wird wie jede andere mit den Tests bewertet. Die Startvorlage wird nicht verwendet.';
$string['parsonsintro'] = 'Ordnen Sie die gegebenen Blöcke an: Verschieben Sie jeden Block an seinen Platz (auch in Schleifen und Verzweigungen) und löschen Sie die Blöcke, die nicht dazugehören.';
$string['passed'] = 'Bestanden';
$string['pasteexercise'] = 'Übung einfügen';
$string['pasteexercisebad'] = 'Das ist keine mit „Für eine Frage kopieren“ kopierte Übung.';
$string['pasteexercisedone'] = 'Lösung und Optionen sind ausgefüllt.';
$string['pasteexercisehere'] = 'Hier einfügen, was mit „Für eine Frage kopieren“ kopiert wurde';
$string['pleasebreakalg'] = 'Bitte geben Sie Eingabewerte für das Gegenbeispiel ein.';
$string['pleasedrawalgorithm'] = 'Bitte zeichnen Sie einen Algorithmus: Fügen Sie mindestens einen Block hinzu.';
$string['pleasefindbug'] = 'Bitte wählen Sie den Block mit dem Fehler.';
$string['pleasepredict'] = 'Bitte geben Sie den Wert ein.';
$string['pleasetrace'] = 'Füllen Sie mindestens ein Feld der Tabelle aus.';
$string['pluginname'] = 'Algorithmus';
$string['pluginname_help'] = 'Die/der Lernende zeichnet in der Frage einen Algorithmus als Flussdiagramm und kann ihn ausführen. Mit Tests wird die Antwort automatisch bewertet, ohne Tests bewertet sie die Lehrkraft.';
$string['pluginnameadding'] = 'Algorithmus-Frage hinzufügen';
$string['pluginnameediting'] = 'Algorithmus-Frage bearbeiten';
$string['pluginnamesummary'] = 'Die/der Lernende zeichnet einen Algorithmus als Flussdiagramm und kann ihn ausführen. Automatisch bewertet mit Tests, die aus der Lösung der Lehrkraft berechnet werden, oder manuell.';
$string['predict'] = 'Vorhersagefrage';
$string['predict_desc'] = 'Die Studierenden geben den Wert einer Variablen ein, bevor ein Block der Lösung ausgeführt wird';
$string['predict_help'] = 'Die Studierenden zeichnen nicht: Sie sehen die Lösung mit einem markierten Block und geben den Wert ein, den die Variable unmittelbar vor der Ausführung dieses Blocks hat. Der Wert wird mit den unten angegebenen Eingaben aus der Lösung berechnet. Solange die Frage offen ist, kann der Algorithmus nicht ausgeführt werden; nach dem Versuch schon. Zahlen werden als Zahlen verglichen (mit der Toleranz), Text ohne Anführungszeichen. Tests, Parsons und Lückentext werden nicht verwendet.';
$string['predictanswer'] = 'Aus der Lösung berechneter Wert';
$string['predictblock'] = 'Block';
$string['predictcorrect'] = 'Der richtige Wert ist: {$a}';
$string['predictinputs'] = 'Eingabewerte';
$string['predictneedvar'] = 'Geben Sie den Namen der Variablen ein.';
$string['predictnovalue'] = 'Die Lösung hat vor diesem Block keinen Wert für diese Variable (prüfen Sie Block, Variable, Durchlauf und Eingaben).';
$string['predictnth'] = 'Wievieltes Mal der Block ausgeführt wird';
$string['predictnth_help'] = '1 fragt nach dem ersten Mal, dass der Block ausgeführt wird, 2 nach dem zweiten Mal und so weiter. 0 fragt nach dem letzten Mal.';
$string['predictprompt'] = 'Welchen Wert hat {$a->var} unmittelbar vor der Ausführung des markierten Blocks, Durchlauf Nummer {$a->nth}?';
$string['predictpromptlast'] = 'Welchen Wert hat {$a->var} unmittelbar vor der letzten Ausführung des markierten Blocks?';
$string['predictsolutionfails'] = 'Die Lösung bricht mit einem Fehler ab, bevor dieser Wert bekannt ist: {$a}';
$string['predicttoolong'] = 'Der Wert ist zu lang (höchstens {$a} Zeichen).';
$string['predictvar'] = 'Variable';
$string['privacy:metadata'] = 'Der Fragetyp Algorithmus speichert keine personenbezogenen Daten. Antworten werden von der Moodle-Frage-Engine gespeichert. Der Browser speichert einige Anzeigeeinstellungen (Code und Variablen ein- oder ausgeblendet) in seinem lokalen Speicher.';
$string['responsesummary'] = 'Algorithmus mit {$a->blocks} Block/Blöcken in {$a->functions} Funktion(en)';
$string['rule_aihints'] = 'Nach einem Fehler oder einem fehlgeschlagenen Test dürfen Sie die KI um einen Hinweis bitten; sie verrät die Lösung nicht.';
$string['rule_ignorecase'] = 'Groß- und Kleinbuchstaben sind gleich.';
$string['rule_ignorespaces'] = 'Zusätzliche Leerzeichen zählen nicht.';
$string['rule_maxblocks'] = 'Höchstens {$a} Blöcke.';
$string['rule_maxgrowth'] = 'Die Schritte dürfen höchstens wachsen wie {$a}.';
$string['rule_numbers'] = 'Die Tests vergleichen nur die Zahlen, die Ihr Algorithmus ausgibt, der Reihe nach.';
$string['rule_numbersafter'] = 'Die Tests vergleichen nur die Zahlen, die Ihr Algorithmus nach der letzten Eingabe ausgibt, der Reihe nach; der Text um sie herum ist beliebig.';
$string['rule_stepfactor'] = 'In jedem Test höchstens {$a}-mal so viele Schritte wie die Lösung der Lehrkraft.';
$string['rule_strictinit'] = 'Jede Variable, jedes Array-Element und jedes Feld muss einen Wert bekommen, bevor es benutzt wird.';
$string['rule_structures'] = 'Der Algorithmus muss Folgendes verwenden: {$a}.';
$string['rule_text'] = 'Die Tests vergleichen alles, was Ihr Algorithmus ausgibt.';
$string['rule_textafter'] = 'Die Tests vergleichen, was Ihr Algorithmus nach der letzten Eingabe ausgibt.';
$string['rule_tolerance'] = 'Zahlen dürfen um {$a} abweichen.';
$string['showtests'] = 'Tests im Versuch';
$string['showtests_desc'] = 'Lernende können während der Arbeit die nicht verborgenen Tests ausführen';
$string['solution'] = 'Lösung';
$string['solutionandtests'] = 'Lösung und Tests';
$string['solutionblocks'] = 'Die Lösung hat {$a} Blöcke, mehr als diese Grenze.';
$string['solutionfails'] = 'Die Lösung scheitert an Test {$a->n}: {$a->error}';
$string['solutiongrowth'] = 'Die Schritte der Lösung wachsen wie {$a}, schneller als diese Grenze.';
$string['solutionnogrowth'] = 'Das Wachstum der Lösung kann nicht gemessen werden: Sie braucht eine Größe n (eine Zuweisung wie n = 10 oder die erste Eingabe) und muss für n = 10, 20 und 50 laufen.';
$string['stepfactor'] = 'Schritte im Vergleich zur Lösung';
$string['stepfactor_help'] = 'Die Antwort darf in jedem Test höchstens so viele Male die Schritte der Lösung der Lehrkraft brauchen (0: keine Grenze). Mit 1.5 darf eine Antwort halb so viele Schritte mehr brauchen als die Lösung. Ein Schritt ist ein ausgeführter Block, wie im Schrittzähler des Editors.';
$string['stepfactorrange'] = 'Verwenden Sie 0 für keine Grenze oder eine Zahl ab 1.';
$string['strictinit'] = 'Strenge Initialisierung';
$string['strictinit_desc'] = 'Eine Variable muss einen Wert bekommen, bevor sie benutzt wird';
$string['strictinit_help'] = 'Wie in C, C++ und Java: Wird eine Variable, ein Array-Element oder ein Feld gelesen, bevor es einen Wert hat, hält der Algorithmus mit einem Fehler an (beim Ausführen und beim Bewerten), und der erzeugte Code in C, C++, Java und C# deklariert Variablen ohne Startwert. Ohne diese Option beginnt eine deklarierte Variable mit 0, leerem Text oder false.';
$string['structure_array'] = 'Array';
$string['structure_dowhile'] = 'Do-Schleife';
$string['structure_for'] = 'For-Schleife';
$string['structure_if'] = 'If';
$string['structure_matrix'] = 'Matrix';
$string['structure_record'] = 'Record';
$string['structure_while'] = 'While-Schleife';
$string['structures'] = 'Erforderliche Strukturen';
$string['structures_help'] = 'Wenn die Antwort nicht jede hier angekreuzte Struktur verwendet, erhält sie keine Punkte, auch wenn die Tests bestehen.';
$string['studenteditor'] = 'Editor für Lernende';
$string['template'] = 'Startvorlage';
$string['test'] = 'Test';
$string['testerror'] = 'Test {$a}: mit einem Fehler beendet';
$string['testfailed'] = 'Test {$a}: andere Ausgabe';
$string['testpassed'] = 'Test {$a}: bestanden';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Fügen Sie Tests hinzu und geben Sie ihre Eingaben ein, ein Wert pro Zeile ("" für einen leeren Wert). Ein Test kann auch eine der Funktionen des Algorithmus aufrufen: Wählen Sie die Funktion und geben Sie ihre Argumente ein, zum Beispiel 2, 3; der zurückgegebene Wert wird verglichen. Die erwarteten Ausgaben werden beim Speichern der Frage aus Ihrer Lösung berechnet. Jeder Test hat ein Gewicht (1, sofern Sie es nicht ändern): Ein Test mit Gewicht 2 zählt doppelt. Verborgene Tests werden bewertet, aber Lernende sehen ihre Ein- und Ausgaben nicht.';
$string['testssummary'] = 'Bestandene Tests: {$a->passed} von {$a->total}';
$string['tolerance'] = 'Toleranz für Zahlen';
$string['tolerance_help'] = 'Zahlen in der Ausgabe dürfen von den erwarteten höchstens um so viel abweichen, zum Beispiel 0.01. Der Rest der Zeile muss gleich sein. 0 vergleicht die Zahlen genau.';
$string['tolerancenegative'] = 'Die Toleranz kann nicht negativ sein.';
$string['toolarge'] = 'Der Algorithmus ist zu groß: Er darf höchstens {$a} Blöcke haben.';
$string['tracecell'] = '{$a->var}, Durchlauf {$a->run}';
$string['tracecorrect'] = 'Die richtige Tabelle:';
$string['tracenone'] = 'Keine Tabelle: ein Wert';
$string['traceprompt'] = 'Füllen Sie die Tabelle aus: den Wert jeder Variablen unmittelbar bevor der markierte Block läuft, in seinen ersten {$a} Durchläufen.';
$string['tracerows'] = 'Zeilen der Ablauftabelle';
$string['tracerows_help'] = '0 fragt nach einem Wert (die Felder unten). Eine Zahl von 1 bis 12 fragt nach einer Tabelle: eine Zeile für jeden der ersten Durchläufe des markierten Blocks und eine Spalte für jede im Feld Variablen genannte Variable. Jedes Feld zählt gleich; Zahlen werden als Zahlen verglichen (mit Toleranz), Text ohne Anführungszeichen.';
$string['tracerun'] = 'Durchlauf {$a}';
$string['tracevars'] = 'Variablen (Spalten)';
$string['unlockall'] = 'Alle Blöcke entsperren';
$string['usetemplate'] = 'Lernende beginnen mit einer eigenen Vorlage statt mit einem leeren Diagramm';
$string['weight'] = 'Gewicht';

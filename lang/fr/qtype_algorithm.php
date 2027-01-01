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
 * Strings for component 'qtype_algorithm', language 'fr' (French).
 *
 * @package    qtype_algorithm
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['afterinput'] = 'Seulement la sortie après la dernière saisie';
$string['aihints'] = 'Indices de l\'IA';
$string['aihints_desc'] = 'Les élèves peuvent demander à l\'IA du site des indices sur les erreurs et les tests échoués';
$string['aihints_help'] = 'Avec les indices de l\'IA activés dans les réglages du plugin Éditeur d\'algorithmes et un fournisseur d\'IA sur le site, les élèves ont dans la tentative les boutons Expliquer avec l\'IA (après une erreur) et Indice de l\'IA (à côté d\'un test échoué). L\'IA reçoit l\'algorithme de l\'élève en pseudo-code, l\'erreur ou le test visible et le texte de la question, et a pour consigne de ne jamais donner la solution. À désactiver pendant les examens.';
$string['answerlegend'] = 'Votre algorithme';
$string['breakalg'] = 'Mettre l\'algorithme en défaut (contre-exemple)';
$string['breakalg_desc'] = 'Les élèves saisissent des valeurs d\'entrée qui font échouer l\'algorithme erroné ou produisent une mauvaise sortie';
$string['breakalg_help'] = 'Les élèves voient la solution avec une expression modifiée (choisie ci-dessous) et peuvent l\'exécuter. Au lieu de dessiner ou corriger le diagramme, ils saisissent des valeurs d\'entrée (une par ligne) pour lesquelles la solution correcte réussit tandis que l\'algorithme erroné échoue ou produit une sortie différente.';
$string['breakalgexample'] = 'Exemple d\'entrée de contre-exemple :';
$string['breakalginputlabel'] = 'Entrée du contre-exemple (une valeur par ligne) :';
$string['breakalgintro'] = 'Exécutez et inspectez l\'algorithme ci-dessous. Saisissez des valeurs d\'entrée (une par ligne) qui révèlent l\'erreur : l\'algorithme correct réussit avec ces valeurs, tandis que celui-ci échoue ou donne une sortie incorrecte.';
$string['breakalginvalid'] = 'Votre entrée n\'est pas valide pour l\'algorithme correct : {$a}';
$string['breakalgright'] = 'Contre-exemple valide ! Sortie attendue : {$a->expected} ; sortie de l\'algorithme erroné : {$a->actual}.';
$string['breakalgrighterr'] = 'Contre-exemple valide ! L\'algorithme erroné s\'est arrêté avec une erreur : {$a}';
$string['breakalgsame'] = 'Ce n\'est pas un contre-exemple : les deux algorithmes ont produit la même sortie ({$a}).';
$string['breakalgtoolong'] = 'L\'entrée est trop longue (au plus {$a} caractères).';
$string['bugblock'] = 'Bloc contenant l\'erreur';
$string['bugchoice'] = 'L\'erreur';
$string['bugchoice_help'] = 'Chaque choix modifie une expression de la solution : une comparaison (< au lieu de <=), un opérateur (+ au lieu de -, and au lieu de or) ou un nombre entier augmenté ou diminué de un. Seules les modifications qui font échouer au moins un test sont proposées. Les étudiants voient la solution avec la modification choisie.';
$string['bugfield_cond'] = 'Condition';
$string['bugfield_end'] = 'Valeur finale';
$string['bugfield_expr'] = 'Expression';
$string['bugfield_start'] = 'Valeur initiale';
$string['bugfield_step'] = 'Pas';
$string['bugfix'] = 'Correction';
$string['bugfix_desc'] = 'Les étudiants saisissent aussi l\'expression corrigée';
$string['bugfix_help'] = 'La moitié de la note porte sur le bloc contenant l\'erreur, l\'autre moitié sur une correction qui fait réussir tous les tests (toute correction qui réussit les tests est juste, pas seulement le texte d\'origine).';
$string['bugnoblock'] = 'Choisissez un bloc';
$string['cachedef_results'] = 'Résultats des tests des réponses Algorithme';
$string['compare'] = 'Ce qui est comparé';
$string['copyfromsolution'] = 'Copier depuis la solution';
$string['correctsolution'] = 'La solution de l\'enseignant :';
$string['distractors'] = 'Blocs faux supplémentaires';
$string['distractors_help'] = 'Des blocs tirés de la solution avec une petite erreur (< au lieu de <=, - 1 au lieu de + 1, or au lieu de and, un nombre plus grand de un). Les élèves doivent les écarter.';
$string['efficiency'] = 'Efficacité';
$string['efficiency_blocks'] = 'L\'algorithme a {$a->blocks} blocs ; au plus {$a->max} sont autorisés.';
$string['efficiency_growth'] = 'Les pas de l\'algorithme croissent comme {$a->growth} ; au plus {$a->max} est autorisé.';
$string['efficiency_growthunknown'] = 'La croissance de l\'algorithme n\'a pas pu être mesurée : il lui faut une taille n (une affectation comme n = 10, ou la première saisie) et il doit s\'exécuter pour n = 10, 20 et 50.';
$string['efficiency_steps'] = 'Test {$a->n} : l\'algorithme a fait {$a->steps} pas ; au plus {$a->max} sont autorisés.';
$string['efficiencypenalty'] = 'Pénalité pour une réponse pas assez efficace (%)';
$string['efficiencypenalty_help'] = 'Quand la réponse réussit les tests mais ne respecte pas une condition d\'efficacité (pas, croissance ou blocs), ce pourcentage est retiré de sa note. 100 ne donne aucun point à une telle réponse, 0 affiche seulement le message.';
$string['efficiencypenaltyapplied'] = 'Pour cette raison, {$a} % sont retirés de la note.';
$string['efficiencypenaltyrange'] = 'La pénalité est un pourcentage de 0 à 100.';
$string['emptytemplate'] = 'Vide';
$string['expected'] = 'Attendu';
$string['exportcodelab'] = 'Exporter vers CodeLab (.xml)';
$string['failed'] = 'Échoué';
$string['findbug'] = 'Question « trouver l\'erreur »';
$string['findbug_desc'] = 'Les étudiants voient la solution avec une expression modifiée et trouvent le bloc contenant l\'erreur';
$string['findbug_help'] = 'Les étudiants ne dessinent pas : ils voient la solution avec une erreur (une expression modifiée), peuvent l\'exécuter et choisissent le bloc contenant l\'erreur. Les tests vérifient que l\'erreur est détectée et, si une correction est demandée, vérifient la correction. Parsons et texte à trous ne sont pas utilisés.';
$string['findbugchoose'] = 'Choisissez l\'erreur.';
$string['findbugcorrect'] = 'L\'erreur : {$a->wrong} au lieu de {$a->right}.';
$string['findbugfails'] = 'tests en échec : {$a}';
$string['findbugfixright'] = 'Votre correction réussit tous les tests.';
$string['findbugfixwrong'] = 'Votre correction ne réussit pas tous les tests.';
$string['findbugintro'] = 'L\'algorithme ci-dessous contient une erreur : une expression a été modifiée. Exécutez-le, trouvez le bloc contenant l\'erreur et choisissez-le.';
$string['findbugintrofix'] = 'L\'algorithme ci-dessous contient une erreur : une expression a été modifiée. Exécutez-le, trouvez le bloc contenant l\'erreur, choisissez-le et corrigez l\'expression.';
$string['findbugneedtests'] = 'Une question « trouver l\'erreur » nécessite au moins un test.';
$string['findbugnone'] = 'Aucune modification d\'une expression ne fait échouer un test : ajoutez des tests ou modifiez la solution.';
$string['findbugnotdetected'] = 'Aucun test n\'échoue avec cette erreur : choisissez-en une autre ou ajoutez des tests.';
$string['findbugrandom'] = 'Erreur au hasard';
$string['findbugright'] = 'Vous avez trouvé le bloc contenant l\'erreur.';
$string['findbugsummary'] = 'Bloc : {$a}';
$string['findbugtests'] = 'Ce que l\'algorithme doit faire';
$string['findbugwrong'] = 'Ce n\'est pas le bloc contenant l\'erreur.';
$string['gaps'] = 'Compléter les trous';
$string['gaps_help'] = 'Au-delà de 0, les élèves ne dessinent pas l’algorithme : ils reçoivent la solution avec autant d’expressions et de conditions vidées (choisies au hasard au début de la tentative) et tapent seulement les parties manquantes. Les blocs ne peuvent être ni ajoutés, ni déplacés, ni supprimés. La réponse est notée avec les tests. Non utilisé dans un problème de Parsons.';
$string['gapsintro'] = 'Compléter les trous : tapez les expressions manquantes dans les blocs marqués d’un trou (___). Les blocs restent à leur place.';
$string['got'] = 'Votre sortie';
$string['grademethod'] = 'Note';
$string['grademethod_all'] = 'Note maximale seulement si tous les tests réussissent';
$string['grademethod_proportional'] = 'Part des tests réussis, selon leur poids';
$string['gradingnote'] = 'Avec des tests, la réponse est notée automatiquement : l\'algorithme s\'exécute sur les entrées de chaque test et sa sortie est comparée à celle de votre solution. Sans tests, vous notez la réponse manuellement.';
$string['growth_o1'] = '1 (constante)';
$string['growth_ologn'] = 'log n';
$string['growth_on'] = 'n (linéaire)';
$string['growth_on2'] = 'n² (quadratique)';
$string['growth_on3'] = 'n³ (cubique)';
$string['growth_onlogn'] = 'n log n';
$string['hiddentest'] = 'Test caché';
$string['hidetools'] = 'Masquer le code généré ainsi que l\'import et l\'export de fichiers';
$string['hidetools_help'] = 'Les élèves ne voient pas le panneau du code, l\'import et l\'export .fprg ni les boutons d\'image dans l\'éditeur de la tentative. Cela décourage la copie de code depuis le diagramme (ou d\'un diagramme depuis un fichier) ; rien n\'est verrouillé. La relecture après la tentative montre le code comme d\'habitude.';
$string['ignorecase'] = 'Majuscules et minuscules sont identiques';
$string['ignorespaces'] = 'Les espaces en trop ne comptent pas';
$string['inputs'] = 'Entrée';
$string['lockall'] = 'Verrouiller tous les blocs';
$string['lockedchanged'] = 'Un bloc verrouillé du modèle a été modifié, sorti ou supprimé. La réponse n’obtient aucun point.';
$string['lockedintro'] = 'Les blocs avec un cadenas sont donnés et ne peuvent pas être modifiés, déplacés ni supprimés. Ajoutez vos propres blocs autour.';
$string['lockedtemplatehint'] = 'Les blocs verrouillés (cadenas) sont donnés aux étudiants : ils ne peuvent pas les modifier, les déplacer ni les supprimer, mais ils peuvent ajouter des blocs autour. Choisissez un bloc et cliquez sur Verrouiller dans son panneau.';
$string['maxblocks'] = 'Nombre maximal de blocs';
$string['maxblocks_help'] = 'La réponse peut avoir au plus ce nombre de blocs dans toutes ses fonctions (0 : pas de limite). Une solution courte est souvent plus claire.';
$string['maxblocksnegative'] = 'Le nombre de blocs ne peut pas être négatif.';
$string['maxgrowth'] = 'Les pas peuvent croître au plus comme';
$string['maxgrowth_help'] = 'La réponse s\'exécute pour n = 10, 20, 50, 100, 200 et 500, ses pas sont comptés, et la croissance qui leur correspond le mieux ne doit pas être plus rapide que celle choisie ici (Complexité dans l\'éditeur mesure de la même façon). La taille n est l\'affectation d\'un nombre entier comme n = 10 dans la fonction principale, sinon la première valeur que l\'algorithme lit ; les autres valeurs lues sont des nombres entiers aléatoires.';
$string['maxgrowth_none'] = 'Pas de limite';
$string['missingstructures'] = 'L\'algorithme doit utiliser : {$a}. La réponse n\'obtient aucun point.';
$string['noalgorithm'] = 'Aucun algorithme n\'a été soumis.';
$string['noinput'] = 'L\'algorithme demande plus d\'entrées que le test n\'en fournit.';
$string['nosolution'] = 'Dessinez la solution : les sorties attendues des tests en sont calculées.';
$string['numbers'] = 'Seulement les nombres (le texte autour peut être quelconque)';
$string['numbers_help'] = 'Seuls les nombres de la sortie sont comparés, dans l\'ordre, les élèves peuvent donc écrire n\'importe quel texte autour. Avec « Seulement la sortie après la dernière saisie », les invites comme « Entrez un nombre » ne comptent pas non plus.';
$string['ordercheck'] = 'Vérifier l’ordre';
$string['ordercheck_desc'] = 'Les élèves peuvent vérifier l’ordre de leurs blocs';
$string['ordercheck_help'] = 'Les élèves reçoivent un bouton Vérifier l’ordre : il marque les blocs qui ne sont pas à leur place (dans la mauvaise boucle ou branche, dans le mauvais ordre, ou blocs faux en trop) sans exécuter l’algorithme. La solution n’est pas montrée. La vérification ne coûte rien ; utilisez-la pour l’entraînement.';
$string['paramsets'] = 'Variantes de paramètres (par élève)';
$string['paramsets_help'] = 'Variantes facultatives de la question, une par ligne sous forme de paires clé=valeur séparées par ; ou , (par exemple : k=3; limit=20). Les balises comme {k} et {limit} sont remplacées dans l\'énoncé, la solution, le modèle et les tests, et chaque élève reçoit une variante.';
$string['parsons'] = 'Problème de Parsons';
$string['parsons_desc'] = 'Les élèves reçoivent les blocs de la solution dans un ordre aléatoire et les remettent en ordre';
$string['parsons_help'] = 'Les élèves ne dessinent pas l\'algorithme : ils reçoivent chaque bloc de la solution, dans un ordre aléatoire, avec les boucles et les branches vides, et déplacent les blocs à leur place. Ils ne peuvent ni ajouter de blocs ni changer leur texte. La réponse est notée avec les tests, comme toute autre. Le modèle de départ n\'est pas utilisé.';
$string['parsonsintro'] = 'Mettez en ordre les blocs donnés : déplacez chaque bloc à sa place (y compris dans les boucles et les branches) et supprimez les blocs qui n\'ont pas leur place.';
$string['passed'] = 'Réussi';
$string['pasteexercise'] = 'Coller l’exercice';
$string['pasteexercisebad'] = 'Ce n’est pas un exercice copié avec « Copier pour une question ».';
$string['pasteexercisedone'] = 'La solution et les options sont remplies.';
$string['pasteexercisehere'] = 'Collez ici ce que « Copier pour une question » a copié';
$string['pleasebreakalg'] = 'Veuillez saisir des valeurs d\'entrée pour le contre-exemple.';
$string['pleasedrawalgorithm'] = 'Veuillez dessiner un algorithme : ajoutez au moins un bloc.';
$string['pleasefindbug'] = 'Veuillez choisir le bloc contenant l\'erreur.';
$string['pleasepredict'] = 'Veuillez saisir la valeur.';
$string['pleasetrace'] = 'Remplis au moins une cellule du tableau.';
$string['pluginname'] = 'Algorithme';
$string['pluginname_help'] = 'L\'élève dessine un algorithme sous forme d\'organigramme dans la question et peut l\'exécuter. Avec des tests, la réponse est notée automatiquement ; sans tests, l\'enseignant la note.';
$string['pluginnameadding'] = 'Ajout d\'une question Algorithme';
$string['pluginnameediting'] = 'Modification d\'une question Algorithme';
$string['pluginnamesummary'] = 'L\'élève dessine un algorithme sous forme d\'organigramme et peut l\'exécuter. Noté automatiquement avec des tests calculés à partir de la solution de l\'enseignant, ou manuellement.';
$string['predict'] = 'Question de prédiction';
$string['predict_desc'] = 'Les étudiants saisissent la valeur d\'une variable avant l\'exécution d\'un bloc de la solution';
$string['predict_help'] = 'Les étudiants ne dessinent pas : ils voient la solution avec un bloc marqué et saisissent la valeur de la variable juste avant l\'exécution de ce bloc. La valeur est calculée à partir de la solution avec les entrées ci-dessous. Tant que la question est ouverte, l\'algorithme ne peut pas être exécuté ; après la tentative, il le peut. Les nombres sont comparés comme des nombres (avec la tolérance), le texte sans guillemets. Les tests, Parsons et textes à trous ne sont pas utilisés.';
$string['predictanswer'] = 'Valeur calculée à partir de la solution';
$string['predictblock'] = 'Bloc';
$string['predictcorrect'] = 'La valeur correcte est : {$a}';
$string['predictinputs'] = 'Valeurs d\'entrée';
$string['predictneedvar'] = 'Saisissez le nom de la variable.';
$string['predictnovalue'] = 'La solution n\'a pas de valeur pour cette variable avant ce bloc (vérifiez le bloc, la variable, l\'exécution et les entrées).';
$string['predictnth'] = 'Quelle exécution du bloc';
$string['predictnth_help'] = '1 demande la première exécution du bloc, 2 la deuxième, etc. 0 demande la dernière exécution.';
$string['predictprompt'] = 'Quelle est la valeur de {$a->var} juste avant l\'exécution du bloc marqué, exécution numéro {$a->nth} ?';
$string['predictpromptlast'] = 'Quelle est la valeur de {$a->var} juste avant la dernière exécution du bloc marqué ?';
$string['predictsolutionfails'] = 'La solution s\'arrête avec une erreur avant que cette valeur soit connue : {$a}';
$string['predicttoolong'] = 'La valeur est trop longue ({$a} caractères au maximum).';
$string['predictvar'] = 'Variable';
$string['privacy:metadata'] = 'Le type de question Algorithme ne stocke aucune donnée personnelle. Les réponses sont stockées par le moteur de questions de Moodle. Le navigateur garde quelques réglages d\'affichage (code et variables affichés ou masqués) dans son stockage local.';
$string['responsesummary'] = 'Algorithme avec {$a->blocks} bloc(s) dans {$a->functions} fonction(s)';
$string['rule_aihints'] = 'Vous pouvez demander un indice à l\'IA après une erreur ou un test échoué ; elle ne donne pas la solution.';
$string['rule_ignorecase'] = 'Majuscules et minuscules sont identiques.';
$string['rule_ignorespaces'] = 'Les espaces en trop ne comptent pas.';
$string['rule_maxblocks'] = 'Au plus {$a} blocs.';
$string['rule_maxgrowth'] = 'Les pas doivent croître au plus comme {$a}.';
$string['rule_numbers'] = 'Les tests comparent seulement les nombres que votre algorithme écrit, dans l\'ordre.';
$string['rule_numbersafter'] = 'Les tests comparent seulement les nombres que votre algorithme écrit après la dernière saisie, dans l\'ordre ; le texte autour peut être quelconque.';
$string['rule_stepfactor'] = 'Dans chaque test, au plus {$a} fois les pas de la solution de l\'enseignant.';
$string['rule_strictinit'] = 'Chaque variable, élément de tableau et champ doit recevoir une valeur avant d’être utilisé.';
$string['rule_structures'] = 'L\'algorithme doit utiliser : {$a}.';
$string['rule_text'] = 'Les tests comparent tout ce que votre algorithme écrit.';
$string['rule_textafter'] = 'Les tests comparent ce que votre algorithme écrit après la dernière saisie.';
$string['rule_tolerance'] = 'Les nombres peuvent différer de {$a}.';
$string['showtests'] = 'Tests dans la tentative';
$string['showtests_desc'] = 'Les élèves peuvent exécuter les tests non cachés pendant qu\'ils travaillent';
$string['solution'] = 'Solution';
$string['solutionandtests'] = 'Solution et tests';
$string['solutionblocks'] = 'La solution a {$a} blocs, plus que cette limite.';
$string['solutionfails'] = 'La solution échoue au test {$a->n} : {$a->error}';
$string['solutiongrowth'] = 'Les pas de la solution croissent comme {$a}, plus vite que cette limite.';
$string['solutionnogrowth'] = 'La croissance de la solution ne peut pas être mesurée : il lui faut une taille n (une affectation comme n = 10, ou la première saisie) et elle doit s\'exécuter pour n = 10, 20 et 50.';
$string['stepfactor'] = 'Pas comparés à la solution';
$string['stepfactor_help'] = 'Dans chaque test, la réponse peut faire au plus ce nombre de fois les pas de la solution de l\'enseignant (0 : pas de limite). Avec 1.5, une réponse peut faire moitié plus de pas que la solution. Un pas est l\'exécution d\'un bloc, comme dans le compteur de pas de l\'éditeur.';
$string['stepfactorrange'] = 'Utilisez 0 pour aucune limite, ou un nombre à partir de 1.';
$string['strictinit'] = 'Initialisation stricte';
$string['strictinit_desc'] = 'Une variable doit recevoir une valeur avant d’être utilisée';
$string['strictinit_help'] = 'Comme en C, C++ et Java : lire une variable, un élément de tableau ou un champ avant qu’il ait une valeur arrête l’algorithme avec une erreur (pendant les exécutions de l’élève et la notation), et le code C, C++, Java et C# généré déclare les variables sans valeur de départ. Sans cette option, une variable déclarée vaut 0, un texte vide ou false au départ.';
$string['structure_array'] = 'tableau';
$string['structure_dowhile'] = 'Boucle Faire';
$string['structure_for'] = 'Boucle Pour';
$string['structure_if'] = 'Si';
$string['structure_matrix'] = 'matrice';
$string['structure_record'] = 'enregistrement';
$string['structure_while'] = 'Boucle Tant que';
$string['structures'] = 'Structures requises';
$string['structures_help'] = 'Si la réponse n\'utilise pas chaque structure cochée ici, elle n\'obtient aucun point, même si les tests réussissent.';
$string['studenteditor'] = 'Éditeur de l\'élève';
$string['template'] = 'Modèle de départ';
$string['test'] = 'Test';
$string['testerror'] = 'Test {$a} : arrêté par une erreur';
$string['testfailed'] = 'Test {$a} : sortie différente';
$string['testpassed'] = 'Test {$a} : réussi';
$string['tests'] = 'Tests';
$string['tests_help'] = 'Ajoutez des tests et saisissez leurs entrées, une valeur par ligne ("" pour une valeur vide). Un test peut aussi appeler une des fonctions de l\'algorithme : choisissez la fonction et saisissez ses arguments, par exemple 2, 3 ; la valeur qu\'elle renvoie est comparée. Les sorties attendues sont calculées à partir de votre solution lors de l\'enregistrement de la question. Chaque test a un poids (1 sauf si vous le changez) : un test de poids 2 compte double. Les tests cachés sont notés, mais les élèves ne voient pas leurs entrées et sorties.';
$string['testssummary'] = 'Tests réussis : {$a->passed} sur {$a->total}';
$string['tolerance'] = 'Tolérance pour les nombres';
$string['tolerance_help'] = 'Les nombres de la sortie peuvent différer des nombres attendus d\'au plus cette valeur, par exemple 0.01. Le reste de la ligne doit être identique. 0 compare les nombres exactement.';
$string['tolerancenegative'] = 'La tolérance ne peut pas être négative.';
$string['toolarge'] = 'L\'algorithme est trop grand : il peut avoir au plus {$a} blocs.';
$string['tracecell'] = '{$a->var}, passage {$a->run}';
$string['tracecorrect'] = 'Le tableau correct :';
$string['tracenone'] = 'Pas de tableau : une valeur';
$string['traceprompt'] = 'Remplis le tableau : la valeur de chaque variable juste avant l’exécution du bloc marqué, dans ses {$a} premiers passages.';
$string['tracerows'] = 'Lignes du tableau de suivi';
$string['tracerows_help'] = '0 demande une valeur (les champs ci-dessous). Un nombre de 1 à 12 demande un tableau : une ligne pour chacun des premiers passages du bloc marqué et une colonne pour chaque variable indiquée dans le champ Variables. Chaque cellule vaut autant ; les nombres sont comparés comme des nombres (avec la tolérance), le texte sans guillemets.';
$string['tracerun'] = 'Passage {$a}';
$string['tracevars'] = 'Variables (colonnes)';
$string['unlockall'] = 'Déverrouiller tous les blocs';
$string['usetemplate'] = 'Les élèves partent d\'un modèle séparé au lieu d\'un diagramme vide';
$string['weight'] = 'Poids';

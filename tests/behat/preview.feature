@qtype @qtype_algorithm
Feature: Preview an Algorithm flowchart question
  As a teacher
  In order to verify my Algorithm questions work for students
  I need to preview them

  Background:
    Given the following "users" exist:
      | username |
      | teacher  |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user    | course | role           |
      | teacher | C1     | editingteacher |
    And the following "question categories" exist:
      | contextlevel | reference | name           |
      | Course       | C1        | Test questions |
    And the following "questions" exist:
      | questioncategory | qtype     | name          | template |
      | Test questions   | algorithm | algorithm-001 | sumtwo   |

  Scenario: Preview an Algorithm question renders its prompt
    When I am on the "algorithm-001" "core_question > preview" page logged in as teacher
    Then I should see "Draw a flowchart that reads two integers and outputs their sum."

  @javascript
  Scenario: Preview an Algorithm question renders the flowchart editor
    When I am on the "algorithm-001" "core_question > preview" page logged in as teacher
    Then I should see "Draw a flowchart that reads two integers and outputs their sum."
    And ".tiny_algorithm-editor" "css_element" should exist
    And ".tiny_algorithm-canvas svg" "css_element" should exist

<?php

/* Example output:
Student: Taylor Nguyen
Your Task Tracker:
- Title: "Build Resume"
- Completed: No
- Notes: “Use Canva for design, and update education section.”

Task Summary: You have 3 tasks pending. Total hours estimated: 10. */

// Sample code

// Classes and objects

class Book {
  public $title;
  public $author;
}

$novel = new Book();
$novel->title = "1984";
$novel->author = "George Orwell";

// Properties and methods

class Dog {
  public $name;
  public $breed;

  public function bark() {
    return "Woof! My name is " . $this->name;
  }
}

// Constructors

class Car {
  public $make;
  public $model;

  public function __construct($make, $model) {
    $this->make = $make;
    $this->model = $model;
  }
}

$myCar = new Car("Toyota", "Corolla");

// Example of using $this

public function getDescription() {
  return "This car is a " . $this->make . " " . $this->model;
}

// Decision logic

public function isElectric() {
  if ($this->make === "Tesla") {
    return true;
  }
  return false;
}

// Encapsulation

private $balance;

public function setBalance($amount) {
  if ($amount >= 0) {
    $this->balance = $amount;
  }
}

public function getBalance() {
  return $this->balance;
}

/* Assignment objective 
1.	Design a class based on your life:
    a.	Pick a personally meaningful topic (e.g., budget tracker, workout log).
    b.	Create a PHP class with at least 5 properties and 4 methods:
        i.	A summary display method
        ii.	A method returning a calculated value
        iii.	A method to change a property value
        iv.	A method with decision logic
    c.	Add a constructor that initializes values using your real data.
2.	Make a prediction:
    a.	Before running your code, comment what each method and the constructor should output.
3.	Create and use objects:
    a.	Instantiate at least 2 objects from your class.
    b.	Call your methods and output their results using realistic data.
4.	Use and critique AI:
    a.	Generate one method using ChatGPT or a similar tool.
    b.	Include in your submission:
        i.	The exact prompt you used
        ii.	The raw AI-generated code
        iii.	A critique discussing security, efficiency, correctness, style, and changes you made

*/

?>
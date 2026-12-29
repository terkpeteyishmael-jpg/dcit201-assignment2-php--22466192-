<?php
declare(strict_types=1);

// Name: YOUR FULL NAME
// Student ID: YOUR STUDENT ID
// Question 1: Encapsulation

require_once "StudentRecord.php";

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("22466192", "John Mensah");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";


echo "===== ADDING SCORES =====\n";

echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85));

echo "DCIT 202: ";
var_dump($student->addScore("DCIT 202", 76));

echo "DCIT 203: ";
var_dump($student->addScore("DCIT 203", 62));

echo "DCIT 204: ";
var_dump($student->addScore("DCIT 204", 48));


echo "\n===== TESTING INVALID SCORES =====\n";

echo "Score above 100: ";
var_dump($student->addScore("DCIT 205", 120));


echo "Duplicate course: ";
var_dump($student->addScore("DCIT 201", 90));


echo "Bad course code: ";
var_dump($student->addScore("dcit201", 80));


echo "\n===== COURSE GRADES =====\n";

$courses = ["DCIT 201", "DCIT 202", "DCIT 203", "DCIT 204"];

foreach ($courses as $course) {
    echo $course . " - Score: " . $student->getScore($course);
    echo " - Grade: " . $student->getGrade($course) . "\n";
}


echo "\n===== ACADEMIC SUMMARY =====\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";


echo "\n===== TESTING EMPTY NAME =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}


echo "\n===== TESTING PRIVATE PROPERTY =====\n";

try {
    var_dump($student->scores);
} catch (Throwable $e) {
    echo "Error: Cannot access private scores property.\n";
}


echo "\n===== TESTING READONLY PROPERTY =====\n";

try {
    $student->studentId = "12345678";
} catch (Throwable $e) {
    echo "Error: Cannot modify readonly student ID.\n";
}

echo "\n===== END OF REPORT =====\n";
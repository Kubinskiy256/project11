<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/function.php';

use  UserP4\Homework10\Group;
use UserP4\Homework10\Student;


$student1 = new Student("Вадим", "Байков");
$student1->addGrade(5);
$student1->addGrade(4);
$student1->addGrade(3);

$student2 = new Student("Дмитрий", "Рябинин");
$student2->addGrade(4);
$student2->addGrade(5);
$student2->addGrade(4);

$student3 = new Student("Матвей", "Черных");
$student3->addGrade(3);
$student3->addGrade(2);
$student3->addGrade(4);

$group = new Group("Группа П-31");
$group->addStudent($student1);
$group->addStudent($student2);
$group->addStudent($student3);

foreach ($group->getStudents() as $student)
     {
    printStudentInfo($student);
}

printGroupInfo($group);

$bestStudent = $group->getBestStudent();
if ($bestStudent !== null) {
    echo "Лучший студент: " . $bestStudent->getFirstName() . " " . $bestStudent->getLastName() . " со средним баллом: " . number_format($bestStudent->getAverage(), 2);
}


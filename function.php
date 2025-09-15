<?php

use UserP4\Homework10\Group;
use UserP4\Homework10\Student;


function printStudentInfo(Student $student): void
 {
    echo "Имя: " . $student->getFirstName() . ", Фамилия: " . $student->getLastName() . ", Средний балл: " . number_format($student->getAverage(), 2) . "<br>";
}

function printGroupInfo(Group $group):void
 {
    echo "Название группы:"  . $group->getGroupName() . "\n";
    echo "Количество студентов: " . count($group->getStudents()) . "\n";
    echo "Общий средний балл группы: " . number_format($group->getGroupAverage()). "\n";
}


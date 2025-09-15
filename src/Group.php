<?php


namespace UserP4\Homework10;



class Group {
    private string$groupName;
    private array $students = [];

    public function __construct(string $groupName) {
        $this->groupName = $groupName;
    }

    public function addStudent(Student $student):void
     {
        $this->students[] = $student;
    }

    public function getGroupAverage():float
     {
        if (count($this->students) === 0) {
            return 0;
        }
        $totalAverage = 0;
        foreach ($this->students as $student) {
            $totalAverage += $student->getAverage();
        }
        return $totalAverage / count($this->students);
    }

    public function getBestStudent() {
        if (count($this->students) === 0) {
            return null;
        }
        
        $bestStudent = null;
        foreach ($this->students as $student) {
            if ($bestStudent === null || $student->getAverage() > $bestStudent->getAverage()) {
                $bestStudent = $student;
            }
        }
        return $bestStudent;
    }

    public function getGroupName():string 
    {
        return $this->groupName;
    }

    public function getStudents():array
     {
        return $this->students;
    }
}


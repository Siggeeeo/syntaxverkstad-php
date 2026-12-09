<?php

abstract class User {
    protected $name;
    protected $address;
    protected $birthDate;

    public function __construct($name, $address, $birthDate) {
        $this->name = $name;
        $this->address = $address;
        $this->birthDate = $birthDate;
    }

    public function getName() {
        return $this->name;
    }

    abstract public function getRole();
}

class Course {
    private $name;
    private $points;

    public function __construct($name, $points) {
        $this->name = $name;
        $this->points = $points;
    }

    public function getName() {
        return $this->name . " (" . $this->points . "p)";
    }
}

class Studyplan {
    private array $plannedCourses = [];

    public function addCourse(Course $course) {
        $this->plannedCourses[] = $course;
    }

    public function getCourses() {
        return $this->plannedCourses;
    }
}

class BookLoan {
    private $title;
    private $date;

    public function __construct($title) {
        $this->title = $title;
        $this->date = date('Y-m-d');
    }

    public function getInfo() {
        return $this->title . " (lånad " . $this->date . ")";
    }
}


class Student extends User {

    private Course $mainCourse;
    private Studyplan $studyplan;
    private array $extraCourses = [];
    private array $loans = [];

    public function __construct($name, $address, $birthDate, Course $course) {
        parent::__construct($name, $address, $birthDate);  
        $this->mainCourse = $course;

        $this->studyplan = new Studyplan();
    }

    public function addCourse(Course $course) {
        $this->extraCourses[] = $course;
    }

    public function borrowBook($title) {
        $this->loans[] = new BookLoan($title);
    }

    public function getStudyplan() {
        return $this->studyplan;
    }

    public function getRole() {
        return "Student";
    }

    public function showInfo() {
        echo "<b>" . $this->name . "</b> (" . $this->getRole() . ")<br>";
        echo "Huvudkurs: " . $this->mainCourse->getName() . "<br>";

        echo "Extrakurser: ";
        foreach ($this->extraCourses as $c) {
            echo $c->getName() . " ";
        }

        echo "<br>Studieplan: ";
        foreach ($this->studyplan->getCourses() as $c) {
            echo $c->getName() . " ";
        }

        echo "<br>Boklån: ";
        foreach ($this->loans as $l) {
            echo $l->getInfo() . " ";
        }
        echo "<br>";
    }
}


class Employee extends User {
    private $company;
    private $salary;

    public function __construct($name, $address, $birthDate, $company, $salary) {
        parent::__construct($name, $address, $birthDate);
        $this->company = $company;
        $this->salary = $salary;
    }

    public function getRole() {
        return "Anställd på " . $this->company;
    }
}

echo "<h2>Skapa objekt</h2>";


$webb  = new Course('Webbserverprogrammering', 100);
$prog  = new Course('Programmering 2', 100);
$matte = new Course('Matematik 3c', 100);

$jane = new Student('Jane Doe', 'Home 12', '2007-05-10', $webb);
$sigge = new Student('Sigge', 'Göteborg', '2008-01-01', $webb); 

$jane->addCourse($prog);

$jane->getStudyplan()->addCourse($matte);

$jane->borrowBook('PHP för nybörjare');

$jane->showInfo();
echo "<br>";
$sigge->showInfo();

echo "<h2>Arv</h2>";
$anstalld = new Employee('Indiana Jones', 'Street 3', '1970-07-01', 'Big Company', 35000);
echo $anstalld->getName() . ": " . $anstalld->getRole() . "<br>";

echo "<h2>Abstract</h2>";

echo "User är abstract och kan inte skapas själv.";
?>
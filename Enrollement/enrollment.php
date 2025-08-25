<?php
class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450;

    public function __construct($name) {
        $this->name = $name;
    }

    // Add course
    public function addCourse($course) {
        $this->courses[] = $course;
    }

    // Remove course
    public function removeCourse($course) {
        $key = array_search($course, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
        }
    }

    // Show courses
    public function showCourses() {
        return $this->courses;
    }

    // Get total fee
    public function getTotalFee() {
        return count($this->courses) * $this->courseFee;
    }
}

// test
$student = new Student("Juan Dela Cruz");
$student->addCourse("Math");
$student->addCourse("Science");
$student->addCourse("English");

echo "Courses enrolled: " . implode(", ", $student->showCourses()) . "<br>";
echo "Total Fee: PHP " . $student->getTotalFee() . "<br>";

$student->removeCourse("Science");
echo "After removing Science: " . implode(", ", $student->showCourses()) . "<br>";
echo "New Total Fee: PHP " . $student->getTotalFee() . "<br>";
?>

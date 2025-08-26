<?php
class Course {
    private $code;
    private $name;
    private $price;
    
    public function __construct($code, $name, $price = 1450) {
        $this->code = $code;
        $this->name = $name;
        $this->price = $price;
    }
    
    public function getCode() {
        return $this->code;
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function getPrice() {
        return $this->price;
    }
    
    public function getInfo() {
        return $this->code . " - " . $this->name . " (₱" . number_format($this->price, 2) . ")";
    }
}

class Student {
    private $id;
    private $name;
    private $courses;
    
    public function __construct($id, $name) {
        $this->id = $id;
        $this->name = $name;
        $this->courses = [];
    }
    
    public function getId() {
        return $this->id;
    }
    
    public function getName() {
        return $this->name;
    }
    
    public function enrollCourse(Course $course) {
        // Check if course already enrolled
        foreach ($this->courses as $enrolledCourse) {
            if ($enrolledCourse->getCode() === $course->getCode()) {
                return false; // Course already enrolled
            }
        }
        
        $this->courses[] = $course;
        return true;
    }
    
    public function dropCourse($courseCode) {
        foreach ($this->courses as $key => $course) {
            if ($course->getCode() === $courseCode) {
                unset($this->courses[$key]);
                // Reindex array after removal
                $this->courses = array_values($this->courses);
                return true;
            }
        }
        return false; // Course not found
    }
    
    public function getCourses() {
        return $this->courses;
    }
    
    public function getTotalFee() {
        $total = 0;
        foreach ($this->courses as $course) {
            $total += $course->getPrice();
        }
        return $total;
    }
    
    public function getEnrollmentSummary() {
        $summary = "Student: " . $this->name . " (ID: " . $this->id . ")\n";
        $summary .= "Enrolled Courses:\n";
        
        if (empty($this->courses)) {
            $summary .= "  No courses enrolled\n";
        } else {
            foreach ($this->courses as $course) {
                $summary .= "  - " . $course->getInfo() . "\n";
            }
        }
        
        $summary .= "Total Enrollment Fee: ₱" . number_format($this->getTotalFee(), 2) . "\n";
        return $summary;
    }
}

// Available courses
$availableCourses = [
    new Course("MATH101", "Calculus I"),
    new Course("CS101", "Introduction to Programming"),
    new Course("ENG201", "Advanced English"),
    new Course("PHYS102", "Physics II"),
    new Course("BIO103", "Biology III"),
    new Course("CHEM201", "Organic Chemistry")
];

// Create a student
$student = new Student("2024-001", "Juan Dela Cruz");

echo "Student Enrollment System\n";
echo "=========================\n\n";

// Display available courses
echo "Available Courses:\n";
foreach ($availableCourses as $course) {
    echo "- " . $course->getInfo() . "\n";
}
echo "\n";

// Enroll some courses
echo "Enrolling courses...\n";
$student->enrollCourse($availableCourses[0]); // MATH101
$student->enrollCourse($availableCourses[1]); // CS101
$student->enrollCourse($availableCourses[3]); // PHYS102
echo "Courses enrolled successfully!\n\n";

// Display enrollment summary
echo $student->getEnrollmentSummary() . "\n";

// Enroll another course
echo "Enrolling additional course: " . $availableCourses[2]->getInfo() . "\n";
$student->enrollCourse($availableCourses[2]); // ENG201
echo "Course enrolled successfully!\n\n";

// Display updated summary
echo $student->getEnrollmentSummary() . "\n";

// Try to enroll duplicate course
echo "Trying to enroll duplicate course: " . $availableCourses[0]->getInfo() . "\n";
$result = $student->enrollCourse($availableCourses[0]);
if (!$result) {
    echo "Failed: Course already enrolled!\n\n";
}

// Drop a course
echo "Dropping course: MATH101\n";
$result = $student->dropCourse("MATH101");
if ($result) {
    echo "Course dropped successfully!\n\n";
} else {
    echo "Failed: Course not found!\n\n";
}

// Display final summary
echo "Final Enrollment Summary:\n";
echo "=========================\n";
echo $student->getEnrollmentSummary() . "\n";

// Try to drop non-existent course
echo "Trying to drop non-existent course: ART101\n";
$result = $student->dropCourse("ART101");
if (!$result) {
    echo "Failed: Course not found in enrollment!\n\n";
}

// Test edge case: Drop all courses
echo "Dropping all remaining courses...\n";
foreach ($student->getCourses() as $course) {
    $student->dropCourse($course->getCode());
}
echo "All courses dropped!\n\n";

// Display empty enrollment
echo $student->getEnrollmentSummary();
?>

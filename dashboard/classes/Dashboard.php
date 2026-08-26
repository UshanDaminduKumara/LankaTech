<?php
class Dashboard {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // KPI: Total Students
    public function totalStudents() {
        return $this->conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
    }

    // KPI: Pending Applications
    public function pendingApplications() {
        return $this->conn->query("SELECT COUNT(*) FROM applications WHERE status='Pending'")->fetchColumn();
    }

    // KPI: Active Courses
    public function activeCourses() {
        return $this->conn->query("SELECT COUNT(*) FROM courses WHERE status='Active'")->fetchColumn();
    }

    // KPI: Active Instructors
    public function activeInstructors() {
        return $this->conn->query("SELECT COUNT(*) FROM instructors WHERE status='Active'")->fetchColumn();
    }

    // Monthly Registrations (Line Chart)
    public function monthlyRegistrations() {
        // Create an array with all 12 months starting at 0
        $months = array_fill(1, 12, 0);

        $stmt = $this->conn->query("
            SELECT MONTH(enrolled_on) AS m, COUNT(*) AS c
            FROM students
            WHERE YEAR(enrolled_on) = YEAR(CURRENT_DATE)
            GROUP BY MONTH(enrolled_on)
        ");

        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $months[(int)$row['m']] = (int)$row['c'];
        }
        
        return $months;
    }

    // Course Distribution (Doughnut Chart)
    public function courseDistribution() {
        $stmt = $this->conn->query("
            SELECT c.title, COUNT(s.student_id) AS count
            FROM courses c
            LEFT JOIN students s ON c.course_id = s.enrolled_course_id
            WHERE c.status='Active'
            GROUP BY c.course_id
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}
?>
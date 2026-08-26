<?php
class Course {
    private $conn;
    private $table_name = "courses";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all active courses
    public function getActiveCourses() {
        $query = "SELECT course_id, title, duration_months, description 
                  FROM " . $this->table_name . " 
                  WHERE status = 'Active'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>
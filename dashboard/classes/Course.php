<?php
class Course {
    private $conn;
    private $table_name = "courses";

    // Constructor requires the database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE: Add a new course
    public function create($title, $category_id, $duration, $description, $status, $thumbnail_path = null) {
        try {
            // Generate a unique course code (e.g., CRS-1025)
            $course_code = "CRS-" . rand(1000, 9999);

            $query = "INSERT INTO " . $this->table_name . " 
                      (course_code, title, category_id, duration_months, description, thumbnail_path, status) 
                      VALUES (:course_code, :title, :category_id, :duration, :description, :thumbnail, :status)";

            $stmt = $this->conn->prepare($query);

            // Bind parameters securely
            $stmt->bindParam(':course_code', $course_code);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':duration', $duration);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':thumbnail', $thumbnail_path);
            $stmt->bindParam(':status', $status);

            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch(PDOException $e) {
            return false;
        }
    }

    // READ: Get all courses with their category names (using JOIN)
    public function readAll() {
        $query = "SELECT c.course_id, c.course_code, c.title, c.duration_months, c.status, cat.category_name 
                  FROM " . $this->table_name . " c
                  LEFT JOIN course_categories cat ON c.category_id = cat.category_id
                  ORDER BY c.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // DELETE: Remove a course
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE course_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // HELPER: Get categories for the dropdown menu
    public function getCategories() {
        $query = "SELECT category_id, category_name FROM course_categories ORDER BY category_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    // READ SINGLE: Get one course by ID (for the Edit Modal)
    public function readSingle($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE course_id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt;
    }

    // UPDATE: Save edited course data
    public function update($id, $title, $category_id, $duration, $status) {
        try {
            $query = "UPDATE " . $this->table_name . " 
                      SET title = :title, category_id = :category_id, duration_months = :duration, status = :status 
                      WHERE course_id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':duration', $duration);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':id', $id);
            
            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>
<?php
class Student {
    private $conn;
    private $table_name = "students";

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ ALL: Fetch all students with their enrolled course name
    public function readAll() {
        $query = "SELECT s.*, c.title as course_name 
                  FROM " . $this->table_name . " s
                  LEFT JOIN courses c ON s.enrolled_course_id = c.course_id
                  ORDER BY s.enrolled_on DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ SINGLE: Fetch one student by ID (for Edit Modal)
    public function readSingle($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE student_id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt;
    }

    // UPDATE: Save edited student data
    public function update($id, $first_name, $last_name, $email, $mobile, $course_id, $status) {
        try {
            $query = "UPDATE " . $this->table_name . " 
                      SET first_name = :first_name, last_name = :last_name, email = :email, 
                          mobile = :mobile, enrolled_course_id = :course_id, status = :status 
                      WHERE student_id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':mobile', $mobile);
            $stmt->bindParam(':course_id', $course_id);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':id', $id);
            
            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch(PDOException $e) {
            return false; // Might fail if changing to an email that already exists
        }
    }

    // DELETE: Remove a student completely
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE student_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) { return true; }
        return false;
    }
}
?>
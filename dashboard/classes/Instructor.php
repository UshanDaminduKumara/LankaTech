<?php
class Instructor {
    private $conn;
    private $table_name = "instructors";

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE: Add a new instructor
    public function create($full_name, $email, $phone, $expertise, $status) {
        try {
            // Generate a unique instructor code (e.g., INS-5021)
            $instructor_code = "INS-" . rand(1000, 9999);

            $query = "INSERT INTO " . $this->table_name . " 
                      (instructor_code, full_name, email, phone, expertise, status) 
                      VALUES (:instructor_code, :full_name, :email, :phone, :expertise, :status)";

            $stmt = $this->conn->prepare($query);

            // Bind parameters to prevent SQL injection
            $stmt->bindParam(':instructor_code', $instructor_code);
            $stmt->bindParam(':full_name', $full_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':expertise', $expertise);
            $stmt->bindParam(':status', $status);

            if($stmt->execute()) {
                return true;
            }
            return false;
        } catch(PDOException $e) {
            // Handle duplicate email errors gracefully
            return false;
        }
    }
    // READ ALL: Fetch all instructors
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ SINGLE: Fetch one instructor by ID (for edit modal)
    public function readSingle($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE instructor_id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt;
    }

    // UPDATE: Save edited instructor data
    public function update($id, $full_name, $email, $phone, $expertise, $status) {
        try {
            $query = "UPDATE " . $this->table_name . " 
                      SET full_name = :full_name, email = :email, phone = :phone, expertise = :expertise, status = :status 
                      WHERE instructor_id = :id";
            
            $stmt = $this->conn->prepare($query);
            
            $stmt->bindParam(':full_name', $full_name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':expertise', $expertise);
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

    // DELETE: Remove an instructor
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE instructor_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
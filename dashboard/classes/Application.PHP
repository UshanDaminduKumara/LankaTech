<?php
class Application {
    private $conn;
    private $table_name = "applications";

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ ALL: Fetch all applications with course names
    public function readAll() {
        $query = "SELECT a.*, c.title as course_name 
                  FROM " . $this->table_name . " a
                  LEFT JOIN courses c ON a.course_id = c.course_id
                  ORDER BY a.applied_on DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ SINGLE: Fetch one application for the View Modal
    public function readSingle($id) {
        $query = "SELECT a.*, c.title as course_name 
                  FROM " . $this->table_name . " a
                  LEFT JOIN courses c ON a.course_id = c.course_id
                  WHERE a.application_id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt;
    }

    // UPDATE STATUS: Approve or Reject (and create student if approved)
    public function updateStatus($id, $status) {
        try {
            // Start a transaction: Ensures both updates happen, or neither happens
            $this->conn->beginTransaction();

            // 1. Update the application status
            $query = "UPDATE " . $this->table_name . " SET status = :status WHERE application_id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // 2. If approved, automatically create a record in the `students` table
            if($status === 'Approved') {
                $app_stmt = $this->readSingle($id);
                $app = $app_stmt->fetch(PDO::FETCH_ASSOC);

                $student_code = "STU-" . rand(1000, 9999);
                
                $insert_stu = "INSERT INTO students 
                              (student_code, application_id, first_name, last_name, email, mobile, enrolled_course_id, status)
                              VALUES (:code, :app_id, :fname, :lname, :email, :mobile, :course_id, 'Active')";
                
                $stu_stmt = $this->conn->prepare($insert_stu);
                $stu_stmt->bindParam(':code', $student_code);
                $stu_stmt->bindParam(':app_id', $id);
                $stu_stmt->bindParam(':fname', $app['first_name']);
                $stu_stmt->bindParam(':lname', $app['last_name']);
                $stu_stmt->bindParam(':email', $app['email']);
                $stu_stmt->bindParam(':mobile', $app['mobile']);
                $stu_stmt->bindParam(':course_id', $app['course_id']);
                $stu_stmt->execute();
            }

            // Commit the transaction
            $this->conn->commit();
            return true;
        } catch(PDOException $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // DELETE: Remove an application entirely
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE application_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) { return true; }
        return false;
    }
}
?>
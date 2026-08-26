<?php
class Application {
    private $conn;
    private $table_name = "applications";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function registerStudent($firstName, $lastName, $email, $mobile, $courseId) {
        // Generate a unique app_code (e.g., APP-1234)
        $appCode = 'APP-' . rand(1000, 9999); 
        
        $query = "INSERT INTO " . $this->table_name . " 
                  (app_code, first_name, last_name, email, mobile, course_id, status) 
                  VALUES (:app_code, :first_name, :last_name, :email, :mobile, :course_id, 'Pending')";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':app_code', $appCode);
        $stmt->bindParam(':first_name', $firstName);
        $stmt->bindParam(':last_name', $lastName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mobile', $mobile);
        $stmt->bindParam(':course_id', $courseId);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
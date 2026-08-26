<?php
class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ ALL: Fetch user details
    public function readAll() {
        $query = "SELECT user_id, username, email, status FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // TOGGLE STATUS: Switch between Active and Inactive
    public function toggleStatus($id, $current_status) {
        try {
            $new_status = ($current_status === 'Active') ? 'Inactive' : 'Active';
            
            $query = "UPDATE " . $this->table_name . " SET status = :status WHERE user_id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $new_status);
            $stmt->bindParam(':id', $id);
            
            if($stmt->execute()) {
                return $new_status; // Return the new status to update the frontend UI
            }
            return false;
        } catch(PDOException $e) {
            return false;
        }
    }

    // DELETE: Remove a user
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) { return true; }
        return false;
    }
}
?>
<?php
require_once '../config/Database.php';
require_once '../classes/User.php';

$database = new Database();
$db = $database->getConnection();
$userObj = new User($db);

// ---------------------------------------------------------
// ACTION: FETCH ALL (GET Request for DataTable)
// ---------------------------------------------------------
if(isset($_GET['action']) && $_GET['action'] == 'fetch_all') {
    $stmt = $userObj->readAll();
    $data = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// ---------------------------------------------------------
// ACTION: POST REQUESTS (Toggle Status & Delete)
// ---------------------------------------------------------
if(isset($_POST['action'])) {
    
    // TOGGLE STATUS
    if($_POST['action'] == 'toggle_status') {
        $id = $_POST['user_id'];
        $current_status = $_POST['current_status'];
        
        $new_status = $userObj->toggleStatus($id, $current_status);
        
        if($new_status) {
            echo json_encode(['status' => 'success', 'new_status' => $new_status]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update status.']);
        }
        exit;
    }

    // DELETE
    if($_POST['action'] == 'delete') {
        $id = $_POST['user_id'];
        
        if($userObj->delete($id)) {
            echo json_encode(['status' => 'success', 'message' => 'User deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete user.']);
        }
        exit;
    }
}
?>
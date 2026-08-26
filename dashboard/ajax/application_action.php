<?php
require_once '../config/Database.php';
require_once '../classes/Application.php';

$database = new Database();
$db = $database->getConnection();
$application = new Application($db);

// FETCH ALL
if(isset($_GET['action']) && $_GET['action'] == 'fetch_all') {
    $stmt = $application->readAll();
    $data = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Format date to display cleanly (YYYY-MM-DD)
        $row['formatted_date'] = date('Y-m-d', strtotime($row['applied_on']));
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// FETCH SINGLE (For the Modal)
if(isset($_GET['action']) && $_GET['action'] == 'fetch_single') {
    $id = $_GET['app_id'];
    $stmt = $application->readSingle($id);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $row['formatted_date'] = date('Y-m-d', strtotime($row['applied_on']));
    echo json_encode($row);
    exit;
}

// ACTION HANDLERS (POST)
if(isset($_POST['action'])) {
    
    // CHANGE STATUS (Approve/Reject)
    if($_POST['action'] == 'update_status') {
        $id = $_POST['app_id'];
        $status = $_POST['status']; // 'Approved' or 'Rejected'

        if($application->updateStatus($id, $status)) {
            echo json_encode(['status' => 'success', 'message' => "Application $status successfully!"]);
        } else {
            echo json_encode(['status' => 'error', 'message' => "Failed to update status."]);
        }
        exit;
    }

    // DELETE
    if($_POST['action'] == 'delete') {
        $id = $_POST['app_id'];
        if($application->delete($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Application deleted.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete application.']);
        }
        exit;
    }
}
?>
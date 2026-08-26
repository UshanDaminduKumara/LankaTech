<?php
require_once '../config/Database.php';
require_once '../classes/Instructor.php';

$database = new Database();
$db = $database->getConnection();
$instructor = new Instructor($db);

// ---------------------------------------------------------
// HANDLE POST ACTIONS (create, update, delete)
// ---------------------------------------------------------
if(isset($_POST['action'])) {

    // CREATE
    if($_POST['action'] == 'create') {
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $expertise = $_POST['expertise'];
        $status = $_POST['status'];

        if($instructor->create($full_name, $email, $phone, $expertise, $status)) {
            echo json_encode(['status' => 'success', 'message' => 'Instructor registered successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to register instructor. Email might already exist.']);
        }
        exit;
    }

    // UPDATE
    if($_POST['action'] == 'update') {
        $id = $_POST['instructor_id'];
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $expertise = $_POST['expertise'];
        $status = $_POST['status'];

        if($instructor->update($id, $full_name, $email, $phone, $expertise, $status)) {
            echo json_encode(['status' => 'success', 'message' => 'Instructor updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update instructor.']);
        }
        exit;
    }

    // DELETE
    if($_POST['action'] == 'delete') {
        $id = $_POST['instructor_id'];

        if($instructor->delete($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Instructor deleted.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete instructor.']);
        }
        exit;
    }
}

// ---------------------------------------------------------
// FETCH ALL INSTRUCTORS (GET)
// ---------------------------------------------------------
if(isset($_GET['action']) && $_GET['action'] == 'fetch_all') {
    $stmt = $instructor->readAll();
    $data = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}

// ---------------------------------------------------------
// FETCH SINGLE INSTRUCTOR (GET)
// ---------------------------------------------------------
if(isset($_GET['action']) && $_GET['action'] == 'fetch_single') {
    $id = $_GET['instructor_id'];
    $stmt = $instructor->readSingle($id);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode($row);
    exit;
}
?>

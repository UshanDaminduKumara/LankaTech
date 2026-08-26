<?php
require_once '../config/Database.php';
require_once '../classes/Student.php';

$database = new Database();
$db = $database->getConnection();
$student = new Student($db);

// ---------------------------------------------------------
// ACTION: FETCH ALL (GET Request for DataTable)
// ---------------------------------------------------------
if(isset($_GET['action']) && $_GET['action'] == 'fetch_all') {
    $stmt = $student->readAll();
    $data = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data[] = $row;
    }
    echo json_encode($data);
    exit;
}

// ---------------------------------------------------------
// ACTION: FETCH SINGLE (GET Request for Edit Modal)
// ---------------------------------------------------------
if(isset($_GET['action']) && $_GET['action'] == 'fetch_single') {
    $id = $_GET['student_id'];
    $stmt = $student->readSingle($id);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($row);
    exit;
}

// ---------------------------------------------------------
// ACTION: UPDATE & DELETE (POST Requests)
// ---------------------------------------------------------
if(isset($_POST['action'])) {
    
    // UPDATE
    if($_POST['action'] == 'update') {
        $id = $_POST['student_id'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $mobile = $_POST['mobile'];
        $course_id = $_POST['enrolled_course_id'];
        $status = $_POST['status'];

        if($student->update($id, $first_name, $last_name, $email, $mobile, $course_id, $status)) {
            echo json_encode(['status' => 'success', 'message' => 'Student details updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update. Email might already be in use.']);
        }
        exit;
    }

    // DELETE
    if($_POST['action'] == 'delete') {
        $id = $_POST['student_id'];
        if($student->delete($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Student record deleted.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete student.']);
        }
        exit;
    }
}
?>
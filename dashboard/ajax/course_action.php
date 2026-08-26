<?php
// Include database and class files
require_once '../config/Database.php';
require_once '../classes/Course.php';

// Initialize Database connection
$database = new Database();
$db = $database->getConnection();

// Initialize Course object
$course = new Course($db);

// Check what action is being requested via POST
if(isset($_POST['action'])) {
    
    // ---------------------------------------------------------
    // ACTION: CREATE COURSE
    // ---------------------------------------------------------
    if($_POST['action'] == 'create') {
        $title = $_POST['title'];
        $category_id = $_POST['category_id'];
        $duration = $_POST['duration'];
        $description = $_POST['description'];
        $status = $_POST['status'];
        
        // Basic File Upload Handling (Thumbnail)
        $thumbnail_path = null;
        if(isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === 0) {
            $upload_dir = '../assets/img/courses/';
            // Ensure directory exists
            if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
            
            $file_name = time() . '_' . $_FILES['thumbnail']['name'];
            $target_file = $upload_dir . basename($file_name);
            
            if(move_uploaded_file($_FILES['thumbnail']['tmp_name'], $target_file)) {
                // Store relative path in DB
                $thumbnail_path = 'assets/img/courses/' . $file_name; 
            }
        }

        // Call the create method
        if($course->create($title, $category_id, $duration, $description, $status, $thumbnail_path)) {
            echo json_encode(['status' => 'success', 'message' => 'Course created successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to create course.']);
        }
    }

    // ---------------------------------------------------------
    // ACTION: DELETE COURSE
    // ---------------------------------------------------------
    if($_POST['action'] == 'delete') {
        $id = $_POST['course_id'];
        if($course->delete($id)) {
            echo json_encode(['status' => 'success', 'message' => 'Course deleted.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete course.']);
        }
    }
}

// ---------------------------------------------------------
// ACTION: FETCH ALL COURSES (GET Request to populate table)
// ---------------------------------------------------------
if(isset($_GET['action']) && $_GET['action'] == 'fetch_all') {
    $stmt = $course->readAll();
    $data = [];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $data[] = $row;
    }
    
    echo json_encode($data);
}
// ---------------------------------------------------------
    // ACTION: FETCH SINGLE COURSE (For Edit Modal)
    // ---------------------------------------------------------
    if(isset($_GET['action']) && $_GET['action'] == 'fetch_single') {
        $id = $_GET['course_id'];
        $stmt = $course->readSingle($id);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($row);
        exit;
    }

    // ---------------------------------------------------------
    // ACTION: UPDATE COURSE
    // ---------------------------------------------------------
    if(isset($_POST['action']) && $_POST['action'] == 'update') {
        $id = $_POST['course_id'];
        $title = $_POST['title'];
        $category_id = $_POST['category_id'];
        $duration = $_POST['duration'];
        $status = $_POST['status'];

        if($course->update($id, $title, $category_id, $duration, $status)) {
            echo json_encode(['status' => 'success', 'message' => 'Course updated successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update course.']);
        }
        exit;
    }
?>
<?php
require_once '../config/Database.php';
require_once '../classes/Dashboard.php';

if(isset($_GET['action']) && $_GET['action'] == 'fetch_dashboard_data') {
    
    $db = (new Database())->getConnection();
    $dash = new Dashboard($db);

    // Structure the JSON perfectly for the frontend
    $response = [
        "kpi" => [
            "students" => $dash->totalStudents(),
            "pending" => $dash->pendingApplications(),
            "courses" => $dash->activeCourses(),
            "instructors" => $dash->activeInstructors()
        ],
        "monthly" => $dash->monthlyRegistrations(),
        "distribution" => $dash->courseDistribution()
    ];

    echo json_encode($response);
    exit;
}
?>
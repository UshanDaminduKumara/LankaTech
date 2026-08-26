<?php
require_once 'classes/Database.php';
require_once 'classes/Application.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    $application = new Application($db);
    
    $firstName = htmlspecialchars(strip_tags($_POST['firstName']));
    $lastName = htmlspecialchars(strip_tags($_POST['lastName']));
    $email = htmlspecialchars(strip_tags($_POST['email']));
    $mobile = htmlspecialchars(strip_tags($_POST['mobile']));
    $courseId = htmlspecialchars(strip_tags($_POST['courseId']));
    
    if($application->registerStudent($firstName, $lastName, $email, $mobile, $courseId)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}
?>
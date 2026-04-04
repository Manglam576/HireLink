<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'header.php';

if(!isset($_SESSION['user'])){
    die("User not logged in");
}

$user_id = $_SESSION['user']['id'];

$job_id = $_POST['job_id'] ?? $_GET['job_id'] ?? null;

if(!$job_id){
    die("Job ID missing");
}

$check = $conn->query("
    SELECT * FROM applications 
    WHERE user_id=$user_id AND job_id=$job_id
");

if($check->num_rows == 0){
    $conn->query("
        INSERT INTO applications (user_id, job_id)
        VALUES ($user_id, $job_id)
    ");
}

header("Location: jobseeker_dashboard.php");
exit();
?>
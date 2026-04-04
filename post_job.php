<?php include 'header.php'; ?>

<?php
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employer'){
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['user']['id'];
?>

<div class="container">

<h2>Post Job</h2>

<form method="POST">

<input type="text" name="title" placeholder="Job Title" required>

<input type="text" name="company" placeholder="Company Name" required>

<input type="text" name="location" placeholder="Location" required>

<input type="text" name="skills" placeholder="Required Skills (comma separated)" required>

<input type="number" name="required_experience" placeholder="Experience Required" required>

<input type="number" name="salary" placeholder="Salary" required>

<button type="submit" name="post">Post Job</button>

</form>

<!-- BACK BUTTON -->
<div style="text-align:center; margin-top:20px;">
    <a href="employer_dashboard.php">
        <button type="button">Back to Dashboard</button>
    </a>
</div>

</div>

<?php
if(isset($_POST['post'])){

$title = $_POST['title'];
$company = $_POST['company'];
$location = $_POST['location'];
$skills = $_POST['skills'];
$exp = $_POST['required_experience'];
$salary = $_POST['salary'];

$stmt = $conn->prepare("
INSERT INTO jobs 
(title, company, location, skills, required_experience, salary, employer_id)
VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssiii",
    $title,
    $company,
    $location,
    $skills,
    $exp,
    $salary,
    $employer_id
);

if($stmt->execute()){
    echo "
    <div class='popup'>
        <p>Job posted successfully</p>
        <p>Redirecting to dashboard...</p>
    </div>

    <script>
        setTimeout(function(){
            window.location.href = 'employer_dashboard.php';
        }, 2000);
    </script>
    ";
}
}
?>

<?php include 'footer.php'; ?>
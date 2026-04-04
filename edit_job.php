<?php include 'header.php'; ?>

<?php
$id = $_GET['id'];

$res = $conn->query("SELECT * FROM jobs WHERE id=$id");
$job = $res->fetch_assoc();
?>

<div class="container">

<h2>Edit Job</h2>

<form method="POST">

<input type="text" name="title" value="<?php echo $job['title']; ?>" required>
<input type="text" name="company" value="<?php echo $job['company']; ?>" required>
<input type="text" name="location" value="<?php echo $job['location']; ?>" required>
<input type="text" name="skills" value="<?php echo $job['skills']; ?>" required>
<input type="number" name="required_experience" value="<?php echo $job['required_experience']; ?>" required>
<input type="number" name="salary" value="<?php echo $job['salary']; ?>" required>

<button name="update">Update Job</button>

</form>

</div>

<?php
if(isset($_POST['update'])){

$title = $_POST['title'];
$company = $_POST['company'];
$location = $_POST['location'];
$skills = $_POST['skills'];
$exp = $_POST['required_experience'];
$salary = $_POST['salary'];

$stmt = $conn->prepare("
UPDATE jobs 
SET title=?, company=?, location=?, skills=?, required_experience=?, salary=?
WHERE id=?
");

$stmt->bind_param("ssssiii", $title, $company, $location, $skills, $exp, $salary, $id);

if($stmt->execute()){
    header("Location: manage_jobs.php");
}
}
?>

<?php include 'footer.php'; ?>
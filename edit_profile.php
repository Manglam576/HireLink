<?php include 'header.php'; ?>

<?php
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// FETCH USER DATA
$res = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $res->fetch_assoc();
?>

<div class="container">

<h2>Edit Profile</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

<input type="text" name="skills" value="<?php echo htmlspecialchars($user['skills']); ?>">

<input type="number" name="experience" value="<?php echo $user['experience']; ?>">

<input type="number" name="expected_salary" value="<?php echo $user['expected_salary']; ?>">

<button type="submit" name="update">Update Profile</button>

</form>

<!-- BACK BUTTON -->
<div style="text-align:center; margin-top:15px;">
    <a href="jobseeker_dashboard.php">
        <button type="button">Back</button>
    </a>
</div>

</div>

<?php
if(isset($_POST['update'])){

$name = $_POST['name'];
$skills = $_POST['skills'];
$experience = $_POST['experience'];
$salary = $_POST['expected_salary'];

$stmt = $conn->prepare("
UPDATE users 
SET name=?, skills=?, experience=?, expected_salary=? 
WHERE id=?
");

$stmt->bind_param("ssiii", $name, $skills, $experience, $salary, $user_id);

if($stmt->execute()){

    // 🔥 UPDATE SESSION (VERY IMPORTANT)
    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['skills'] = $skills;
    $_SESSION['user']['experience'] = $experience;
    $_SESSION['user']['expected_salary'] = $salary;

    echo "
    <div class='popup'>
        <p>Profile Updated</p>
    </div>

    <script>
        setTimeout(function(){
            window.location.href = 'jobseeker_dashboard.php';
        }, 1500);
    </script>
    ";
}
}
?>

<?php include 'footer.php'; ?>
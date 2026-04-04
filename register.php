<?php include 'header.php'; ?>

<div class="container">

<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="text" name="skills" placeholder="Skills (comma separated)">

<input type="number" name="experience" placeholder="Experience (years)">

<input type="number" name="expected_salary" placeholder="Expected Salary">

<input type="hidden" name="role" value="employee">

<button type="submit" name="register">Register</button>

</form>

<!-- 🔥 BACK BUTTON -->
<div style="text-align:center; margin-top:15px;">
    <a href="javascript:history.back()">
        <button type="button">Go Back</button>
    </a>
</div>

</div>

<?php
if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $skills = $_POST['skills'] ?? "";
    $experience = $_POST['experience'] ?? 0;
    $expected_salary = $_POST['expected_salary'] ?? 0;

    $stmt = $conn->prepare("
        INSERT INTO users 
        (name, email, password, role, skills, experience, expected_salary)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssii",
        $name,
        $email,
        $password,
        $role,
        $skills,
        $experience,
        $expected_salary
    );

    if($stmt->execute()){
        echo "
        <div class='popup'>
            <p>Registered Successfully</p>
            <p>Redirecting to login...</p>
        </div>

        <script>
            setTimeout(function(){
                window.location.href = 'login.php';
            }, 2000);
        </script>
        ";
    } else {
        echo "<p style='color:red;'>Error: ".$stmt->error."</p>";
    }
}
?>

<?php include 'footer.php'; ?>
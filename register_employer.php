<?php include 'header.php'; ?>

<div class="container">

<h2 style="text-align:center;">Employer Registration</h2>

<form method="POST">

<input type="text" name="company_name" placeholder="Company Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

</form>

<!-- 🔥 BACK BUTTON -->
<div style="text-align:center; margin-top:15px;">
    <a href="index.php">
        <button type="button">Go Back</button>
    </a>
</div>

</div>

<?php
if(isset($_POST['register'])){

    $company_name = $_POST['company_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $role = "employer";

    $stmt = $conn->prepare("
        INSERT INTO users 
        (name, email, password, role)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssss",
        $company_name,
        $email,
        $password,
        $role
    );

    if($stmt->execute()){
        echo "
        <div class='popup'>
            <p>Employer Registered Successfully</p>
            <p>Redirecting to login...</p>
        </div>

        <script>
            setTimeout(function(){
                window.location.href = 'employer_login.php';
            }, 2000);
        </script>
        ";
    } else {
        echo "<p style='color:red;'>Error: ".$stmt->error."</p>";
    }
}
?>

<?php include 'footer.php'; ?>
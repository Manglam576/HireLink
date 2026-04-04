<?php include 'header.php'; ?>

<div class="container">

<h2 style="text-align:center;">Employer Login</h2>

<form method="POST">

<input name="email" type="email" placeholder="Company Email" required>
<input name="password" type="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<?php
if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$res = $conn->query("SELECT * FROM users WHERE email='$email'");
$user = $res->fetch_assoc();

// ❌ USER NOT FOUND
if(!$user){
    echo "
    <div class='popup'>
        <p>Employer not registered</p>
        <a href='register_employer.php'><button>Register</button></a>
    </div>
    ";
}

// ❌ WRONG PASSWORD
else if(!password_verify($password, $user['password'])){
    echo "
    <div class='popup'>
        <p>Incorrect password</p>
    </div>
    ";
}

// ❌ WRONG ROLE (VERY IMPORTANT)
else if($user['role'] != "employer"){
    echo "
    <div class='popup'>
        <p>This account is not an employer account</p>
    </div>
    ";
}

// ✅ SUCCESS
else{
    $_SESSION['user'] = $user;
    header("Location: employer_dashboard.php");
    exit();
}
}
?>

<p style="text-align:center; margin-top:15px;">
Not registered yet? 
<a href="register_employer.php" style="font-weight:bold;">Register</a>
</p>

</div>

<?php include 'footer.php'; ?>
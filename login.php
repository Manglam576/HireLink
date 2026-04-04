<?php include 'header.php'; ?>

<div class="container">

<h2>Login</h2>

<form method="POST">

<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<!-- 🔥 BACK BUTTON -->
<div style="text-align:center; margin-top:15px;">
    <a href="index.php">
        <button type="button">Go Back</button>
    </a>
</div>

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
        <p>User not registered</p>
        <a href='register.php'><button>Register</button></a>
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

// ✅ SUCCESS
else{
    $_SESSION['user'] = $user;

    if($user['role']=="employee"){
        header("Location: jobseeker_dashboard.php");
    } else {
        header("Location: employer_dashboard.php");
    }
    exit();
}
}
?>

<p style="text-align:center; margin-top:15px;">
Not registered yet? 
<a href="register.php" style="font-weight:bold;">Register</a>
</p>

</div>

<?php include 'footer.php'; ?>
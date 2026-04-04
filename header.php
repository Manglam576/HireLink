<?php
include 'db.php';   // 🔥 THIS IS MISSING
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>HireLink</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="nav">
    <h2>HireLink</h2>

    <div>
    <?php if(isset($_SESSION['user'])){ ?>
        <a href="logout.php"><button>Logout</button></a>
    <?php } else { ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php } ?>
    </div>
</div>
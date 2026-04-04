<?php include 'header.php'; ?>

<?php
$id = $_GET['id'];

$conn->query("DELETE FROM jobs WHERE id=$id");

header("Location: manage_jobs.php");
exit();
?>
<?php include 'header.php'; ?>

<?php
// 🔐 SECURITY CHECK
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employee'){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// 🔥 REMOVE APPLICATION
if(isset($_GET['remove'])){
    $job_id = $_GET['remove'];

    $conn->query("
        DELETE FROM applications 
        WHERE user_id = $user_id AND job_id = $job_id
    ");

    header("Location: my_applications.php");
    exit();
}

$res = $conn->query("
SELECT jobs.* FROM jobs
JOIN applications ON jobs.id = applications.job_id
WHERE applications.user_id = $user_id
");
?>

<div class="container">

<h2 style="text-align:center;">My Applications</h2>

<!-- 🔥 BACK BUTTON -->
<div style="text-align:center; margin-bottom:20px;">
    <a href="jobseeker_dashboard.php">
        <button type="button">Back to Dashboard</button>
    </a>
</div>

</div>

<div class="jobs">

<?php
if($res->num_rows == 0){
    echo "<p style='text-align:center;'>No applications yet</p>";
}

while($job = $res->fetch_assoc()){
?>

<div class="card transparent-card small-card">

<!-- LEFT CONTENT -->
<div>

<h3><?php echo htmlspecialchars($job['title']); ?></h3>

<p><?php echo htmlspecialchars($job['company']); ?> • <?php echo htmlspecialchars($job['location']); ?></p>

<p><b>₹<?php echo $job['salary']; ?></b> • <?php echo $job['required_experience']; ?> yrs</p>

<p><?php echo htmlspecialchars($job['skills']); ?></p>

</div>

<!-- RIGHT ACTION -->
<div>

<a href="my_applications.php?remove=<?php echo $job['id']; ?>" 
   onclick="return confirm('Remove this application?');">
<button>Remove</button>
</a>

</div>

</div>

<?php } ?>

</div>

<?php include 'footer.php'; ?>
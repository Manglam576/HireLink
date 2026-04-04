<?php include 'header.php'; ?>

<?php
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employer'){
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['user']['id'];
?>

<div class="container">

<h2 style="text-align:center;">Your Jobs</h2>

<!-- 🔥 BACK BUTTON -->
<div style="text-align:center; margin-bottom:20px;">
    <a href="employer_dashboard.php">
        <button type="button">Back to Dashboard</button>
    </a>
</div>

<?php
$res = $conn->query("SELECT * FROM jobs WHERE employer_id=$employer_id");

if($res->num_rows == 0){
    echo "<p style='text-align:center;'>No jobs posted yet</p>";
}

while($job = $res->fetch_assoc()){
?>

<div class="card">

<div>
<h3><?php echo htmlspecialchars($job['title']); ?></h3>
<p><b>Company:</b> <?php echo htmlspecialchars($job['company']); ?></p>
<p><b>Location:</b> <?php echo htmlspecialchars($job['location']); ?></p>
<p><b>Skills:</b> <?php echo htmlspecialchars($job['skills']); ?></p>
<p><b>Experience:</b> <?php echo $job['required_experience']; ?> years</p>
<p><b>Salary:</b> <?php echo $job['salary']; ?></p>
</div>

<div style="display:flex; gap:10px;">

<!-- 🔥 EDIT BUTTON -->
<a href="edit_job.php?id=<?php echo $job['id']; ?>">
<button>Edit</button>
</a>

<!-- 🔥 DELETE BUTTON -->
<a href="delete_job.php?id=<?php echo $job['id']; ?>" 
   onclick="return confirm('Are you sure you want to delete this job?');">
<button>Delete</button>
</a>

</div>

</div>

<?php } ?>

</div>

<?php include 'footer.php'; ?>
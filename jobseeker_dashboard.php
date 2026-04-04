<?php include 'header.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employee'){
    header("Location: login.php");
}

$user = $_SESSION['user'];
$userSkills = strtolower($user['skills']);
?>

<div class="container">

<h2>Welcome, <?php echo $user['name']; ?> 👋</h2>

<div class="action-buttons">

<a href="jobs.php"><button>Browse Jobs</button></a>
<a href="upload_resume.php"><button>Upload Resume</button></a>
<a href="my_applications.php"><button>My Applications</button></a>
<a href="edit_profile.php"><button>Edit Profile</button></a>


</div>

</div>


<div class="jobs">

<h2 style="margin-left:20px;">Recommended Jobs</h2>

<?php
$user_id = $_SESSION['user']['id'];

$res = $conn->query("
SELECT * FROM jobs 
WHERE id NOT IN (
    SELECT job_id FROM applications 
    WHERE user_id = $user_id
)
");

while($job = $res->fetch_assoc()){

$jobSkills = strtolower($job['skills']);

if(strpos($jobSkills, $userSkills) !== false){

?>

<div class="card">

<div>
<h3><?php echo $job['title']; ?></h3>

<p><?php echo $job['company']." • ".$job['location']; ?></p>

<p><b>₹<?php echo $job['salary']; ?></b> • <?php echo $job['required_experience']; ?> yrs</p>

<br>

<?php
$skills = explode(",", $job['skills']);
foreach($skills as $s){
echo "<span class='tag'>$s</span>";
}
?>
</div>

<div>
<form method="POST" action="apply.php">
    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
    <button type="submit">Apply</button>
</form>
</div>

</div>

<?php } } ?>

</div>

<?php include 'footer.php'; ?>
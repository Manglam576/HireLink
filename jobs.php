<?php include 'header.php'; ?>

<div class="container">
<h2>Find Jobs</h2>

<form method="GET">

<input name="skill" placeholder="Skill (e.g. Python)">

<input name="salary" type="number" placeholder="Min Salary">

<input name="exp" type="number" placeholder="Min Experience">

<button>Search</button>

</form>
</div>

<div class="jobs">

<?php

$query = "SELECT * FROM jobs WHERE 1=1";

// 🔥 FILTER LOGIC
if(!empty($_GET['skill'])){
    $skill = $_GET['skill'];
    $query .= " AND skills LIKE '%$skill%'";
}

if(!empty($_GET['salary'])){
    $salary = $_GET['salary'];
    $query .= " AND salary >= $salary";
}

if(!empty($_GET['exp'])){
    $exp = $_GET['exp'];
    $query .= " AND required_experience >= $exp";
}

$res = $conn->query($query);

while($job = $res->fetch_assoc()){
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
<a href="apply.php?job=<?php echo $job['id']; ?>">
<button>Apply</button>
</a>
</div>

</div>

<?php } ?>

</div>

<?php include 'footer.php'; ?>
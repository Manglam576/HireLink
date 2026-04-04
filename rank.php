<?php include 'header.php'; ?>

<?php
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employer'){
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['user']['id'];
?>

<div class="container">

<h2 style="text-align:center;">Employee Ranking</h2>


<div style="text-align:center; margin-top:15px;">
    <a href="employer_dashboard.php">
        <button type="button">Back to Dashboard</button>
    </a>
</div>

</div>


<div class="jobs">

<?php
$jobs = $conn->query("SELECT * FROM jobs WHERE employer_id=$employer_id");

if($jobs->num_rows == 0){
    echo "<p style='text-align:center;'>No jobs posted</p>";
}

while($job = $jobs->fetch_assoc()){


echo "
<div class='card transparent-card' style='flex-direction:column; align-items:flex-start;'>

<h2 style='margin-bottom:15px;'>".$job['title']."</h2>
";


$applicants = $conn->query("
SELECT users.* FROM users
JOIN applications ON users.id = applications.user_id
WHERE applications.job_id = ".$job['id']
);

if($applicants->num_rows == 0){
    echo "<p>No applicants yet</p>";
    echo "</div>";
    continue;
}

$rankings = [];


while($u = $applicants->fetch_assoc()){

$jobSkills = array_map('trim', explode(",", strtolower($job['skills'])));
$userSkills = array_map('trim', explode(",", strtolower($u['skills'])));

$match = count(array_intersect($jobSkills, $userSkills));
$skillScore = ($match / max(count($jobSkills),1)) * 100;

$expScore = ($u['experience'] >= $job['required_experience'])
? 100
: ($u['experience'] / max($job['required_experience'],1)) * 100;

$salaryDiff = abs($job['salary'] - $u['expected_salary']);
$salaryScore = max(0, 100 - ($salaryDiff / max($job['salary'],1)) * 100);

$final = ($skillScore * 0.5) + ($expScore * 0.3) + ($salaryScore * 0.2);

$rankings[] = [
    "data"=>$u,
    "score"=>$final
];
}


usort($rankings, function($a,$b){
    return $b['score'] <=> $a['score'];
});

$count = 0;

foreach($rankings as $r){
$count++;

$u = $r['data'];
?>

<div class="card transparent-card small-card <?php echo ($count==1)?'top-card':''; ?>" style="margin-bottom:10px;">

<?php if($count==1){ ?>
<div class="badge">Top Candidate</div>
<?php } ?>

<div>
<h3 style="margin-bottom:5px;"><?php echo htmlspecialchars($u['name']); ?></h3>

<p style="margin:4px 0;"><?php echo htmlspecialchars($u['skills']); ?></p>

<p style="margin:4px 0;"><?php echo $u['experience']; ?> years</p>

<p style="margin-top:6px;"><b>Score:</b> <?php echo round($r['score'],2); ?>%</p>
</div>

<div>
<?php if(!empty($u['resume'])){ ?>
<a href="<?php echo $u['resume']; ?>" target="_blank">
<button>Resume</button>
</a>
<?php } ?>
</div>

</div>

<?php } 

echo "</div>"; 
} ?>

</div>

<?php include 'footer.php'; ?>
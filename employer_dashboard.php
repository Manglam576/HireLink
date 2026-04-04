<?php include 'header.php'; ?>

<?php
// SECURITY CHECK
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'employer'){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<div class="container">

<h2 style="text-align:center;">Welcome, <?php echo htmlspecialchars($user['name']); ?></h2>

<div class="action-buttons">
    <a href="post_job.php"><button>Post Job</button></a>
    <a href="manage_jobs.php"><button>Manage Jobs</button></a>
    <a href="rank.php"><button>View Applicants</button></a>
</div>

</div>

<div class="jobs">

<h2 style="text-align:center;">Top Candidates</h2>

<div class="card-container">

<?php

$res = $conn->query("SELECT * FROM users WHERE role='employee'");

if(!$res){
    die("Query Failed: " . $conn->error);
}

$rankings = [];

// 🔥 RANKING LOGIC
while($u = $res->fetch_assoc()){

    $skills = array_filter(array_map('trim', explode(",", strtolower($u['skills'] ?? ""))));
    $skillScore = count($skills) * 10;

    $exp = $u['experience'] ?? 0;
    $expScore = $exp * 10;

    // FINAL SCORE (you can tweak weights)
    $final = ($skillScore * 0.6) + ($expScore * 0.4);

    $rankings[] = [
        "data" => $u,
        "score" => $final
    ];
}

// 🔥 SORT DESCENDING
usort($rankings, function($a, $b){
    return $b['score'] <=> $a['score'];
});

$count = 0;

// 🔥 DISPLAY CARDS
foreach($rankings as $r){
$count++;

$u = $r['data'];
$score = $r['score'];

$name = $u['name'] ?? 'No Name';
$skills = $u['skills'] ?? 'No skills';
$exp = $u['experience'] ?? 0;
$resume = $u['resume'] ?? '';
?>

<div class="card transparent-card small-card <?php echo ($count == 1) ? 'top-card' : ''; ?>">

<?php if($count == 1){ ?>
<div class="badge">Top Candidate</div>
<?php } ?>

<div>
<h3><?php echo htmlspecialchars($name); ?></h3>
<p><?php echo htmlspecialchars($skills); ?></p>
<p><?php echo (int)$exp; ?> years experience</p>
<p>Score: <?php echo round($score,2); ?></p>
</div>

<div>
<?php if(!empty($resume)){ ?>
<a href="<?php echo htmlspecialchars($resume); ?>" target="_blank">
<button>Resume</button>
</a>
<?php } ?>
</div>

</div>

<?php } ?>

</div>

</div>

<?php include 'footer.php'; ?>
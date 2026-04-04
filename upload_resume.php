<?php include 'header.php'; ?>

<div class="container">
<h2>Upload Resume</h2>

<form method="POST" enctype="multipart/form-data">
<input type="file" name="resume">
<button name="upload">Upload</button>
</form>
</div>

<?php
if(isset($_POST['upload'])){
$name=time().".pdf";
$path="uploads/".$name;

move_uploaded_file($_FILES['resume']['tmp_name'],$path);

$conn->query("UPDATE users SET resume='$path' WHERE id=".$_SESSION['user']['id']);
}
?>

<?php include 'footer.php'; ?>
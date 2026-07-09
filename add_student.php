<?php
include "config/db.php";

if(isset($_POST['save'])){

$name = $_POST['name'];
$reg = $_POST['reg'];

mysqli_query($conn,"INSERT INTO students(name,reg_no)
VALUES('$name','$reg')");

header("Location:lecturer.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Add Student</h2>

<form method="POST">

Name<br>
<input type="text" name="name" required><br><br>

Registration Number<br>
<input type="text" name="reg" required><br><br>

<button name="save">Save</button>

</form>

<br>
<a href="lecturer.php" class="back">Back</a>

</div>

<script src="script.js"></script>

</body>

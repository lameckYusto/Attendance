<?php
include "config/db.php";

$date = date("Y-m-d");

if(isset($_POST['check'])){

$id = $_POST['check'];

$check = mysqli_query($conn,"SELECT id, status FROM attendance
WHERE student_id='$id' AND attendance_date='$date'");

if(mysqli_num_rows($check) > 0){

$row = mysqli_fetch_assoc($check);

if($row['status'] != 'Present'){
mysqli_query($conn,"UPDATE attendance SET status='Present' WHERE id='".$row['id']."'");
}

}else{

mysqli_query($conn,"INSERT INTO attendance(student_id,status,attendance_date)
VALUES('$id','Present','$date')");

}

header("Location:student_mark.php");
exit;

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Mark Attendance</h2>

<table>

<tr>
<th>Name</th>
<th>Present</th>
</tr>

<?php

$result = mysqli_query($conn,"SELECT * FROM students");

while($row=mysqli_fetch_assoc($result))
{

$checked = mysqli_query($conn,"SELECT id FROM attendance
WHERE student_id='".$row['id']."'
AND attendance_date='$date'
AND status='Present'");

$is_checked = mysqli_num_rows($checked) > 0;

?>

<tr>

<td><?php echo $row['name']; ?></td>

<td>

<form method="POST">

<input type="hidden" name="check" value="<?php echo $row['id']; ?>">

<?php if($is_checked){ ?>

<input type="checkbox" checked disabled>

<?php }else{ ?>

<input type="checkbox" onchange="this.form.submit()">

<?php } ?>

</form>

</td>

</tr>

<?php } ?>

</table>

<br>
<a href="student.php" class="back">Back</a>

</div>

<script src="script.js"></script>

</body>

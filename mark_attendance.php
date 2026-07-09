<?php
include "config/db.php";

if(isset($_POST['save'])){

$date = date("Y-m-d");

$students = mysqli_query($conn,"SELECT * FROM students");

while($row=mysqli_fetch_assoc($students)){

$id = $row['id'];

$check = mysqli_query($conn,"SELECT id FROM attendance
WHERE student_id='$id' AND attendance_date='$date'");

if(mysqli_num_rows($check) == 0){

mysqli_query($conn,"INSERT INTO attendance(student_id,status,attendance_date)
VALUES('$id','Absent','$date')");

}

}

header("Location:attendance.php?role=lecturer");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Mark Attendance</h2>

<button type="button" class="refresh" onclick="location.href='mark_attendance.php'">Refresh</button>

<table>

<tr>
<th>Name</th>
<th>Registration</th>
<th>Delete</th>
</tr>

<?php

$date = date("Y-m-d");

$sql="SELECT attendance.id, students.name, students.reg_no
FROM attendance
JOIN students ON attendance.student_id=students.id
WHERE attendance.status='Present'
AND attendance.attendance_date='$date'";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['reg_no']; ?></td>

<td>

<a href="delete.php?id=<?php echo $row['id']; ?>&from=mark" onclick="return confirmDelete();">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<form method="POST">
<button name="save">Save</button>
</form>

<br>
<a href="lecturer.php" class="back">Back</a>

</div>

<script src="script.js"></script>

</body>
</html>

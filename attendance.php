<?php
include "config/db.php";

$role = isset($_GET['role']) ? $_GET['role'] : 'lecturer';
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Records</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h2>Attendance Records</h2>

<table>

<tr>

<th>Name</th>

<th>Registration</th>

<th>Status</th>

<th>Date</th>

<?php if($role == 'lecturer'){ ?>
<th>Delete</th>
<?php } ?>

</tr>

<?php

$sql="SELECT attendance.id,students.name,students.reg_no,
attendance.status,attendance.attendance_date

FROM attendance

JOIN students

ON attendance.student_id=students.id

WHERE attendance.status='Present'";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['reg_no']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['attendance_date']; ?></td>

<?php if($role == 'lecturer'){ ?>
<td>

<a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirmDelete();">
Delete
</a>

</td>
<?php } ?>

</tr>

<?php } ?>

</table>

<br>
<?php if($role == 'student'){ ?>
<a href="student.php" class="back">Back</a>
<?php } else { ?>
<a href="lecturer.php" class="back">Back</a>
<?php } ?>

</div>

<script src="script.js"></script>

</body>
</html>

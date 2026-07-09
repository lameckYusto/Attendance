<?php

include "config/db.php";

$id=$_GET['id'];

$from = isset($_GET['from']) ? $_GET['from'] : '';

mysqli_query($conn,"DELETE FROM attendance WHERE id='$id'");

if($from == 'mark'){
header("Location:mark_attendance.php");
}else{
header("Location:attendance.php?role=lecturer");
}

?>

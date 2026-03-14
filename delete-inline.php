<?php

$stu_id= $_GET["id"];
include 'config.php';

   $sql = "DELETE from student where sid = {$stu_id}";
   $result = mysqli_query($con, $sql) or die("query unsuccessful.");

   header("Location:http://localhost/crud/index.php");
mysqli_close($con);
?>


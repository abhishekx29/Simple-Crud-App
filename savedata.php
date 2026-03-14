<?php
$stu_name= $_POST['sname'];
$stu_addres= $_POST['saddress'];
$stu_class= $_POST['class'];
$stu_phone= $_POST['sphone'];


   $con = mysqli_connect('localhost','root','','crud') or die("Connection failed");
   $sql = "INSERT INTO student(sname, saddress, sclass, sphone)VALUES('{$stu_name}','{$stu_addres}','{$stu_class}','{$stu_phone}')";
   $result = mysqli_query($con, $sql) or die("query unsuccessful");
   
   header("Location: http://localhost/crud/index.php");

   mysqli_close($con);
?>
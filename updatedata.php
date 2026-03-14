<?php
$stu_id= $_POST["sid"];
$stu_name= $_POST['sname'];
$stu_addres= $_POST['saddress'];
$stu_class= $_POST['sclass'];
$stu_phone= $_POST['sphone'];


   $con = mysqli_connect('localhost','root','','crud') or die("Connection failed");
   $sql = "UPDATE student SET sname= '{$stu_name}', saddress= '{$stu_addres}', sclass= '{$stu_class}', sphone= '{$stu_phone}' Where sid= {$stu_id}";
   $result = mysqli_query($con, $sql) or die("query unsuccessful");
   
   header("Location: http://localhost/crud/index.php");

   mysqli_close($con);
?>
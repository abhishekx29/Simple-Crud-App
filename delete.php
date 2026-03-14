<?php include 'header.php'; 
    include'config.php';

    $stu_id = $_POST['sid'] ?? '';

if (isset($_POST['deletebtn'])) {

    $sql = "DELETE from student WHERE sid = {$stu_id}";
    $result = mysqli_query($con, $sql) or die("query unsuccessful.");
 
    header("Location:http://localhost/crud/index.php");
 mysqli_close($con);
}
 ?>
 


<div id="maincontent">
    <div class="img"><img src="image/delete_record.png" alt="" width="300"></div>

</div>
<div class="container">

<div id="main-content">

    <form class="post-form" action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
        <div class="form-group">
            <label>Id</label>
            <input type="text" name="sid" />
        </div>
        <input class="submit" type="submit" name="deletebtn" value="Delete" />
    </form>
</div>
</div>
</body>
</html>

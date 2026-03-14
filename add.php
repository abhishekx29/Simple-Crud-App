<?php include 'header.php'; ?>
<div id="maincontent">
    <div class="img"><img src="image/add_record.png" alt="" width="300"></div>
</div>

<div class="container">

<div id="main-content">

    <form class="post-form" action="savedata.php" method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="sname" />
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="saddress" />
        </div>
        <div class="form-group">
            <label>Class</label>
            <select name="class">
                <option value="" selected disabled>Select Class</option>
                <?php 
   $con = mysqli_connect('localhost','root','','crud') or die("Connection failed");
   $sql = "SELECT * from studentclass";
   $result = mysqli_query($con, $sql) or die("query unsuccessful.");
   while ($row = mysqli_fetch_assoc($result)) {
?>
                <option value="<?php echo $row['cid']; ?>"><?php echo $row['cname']; ?></option>
             
<?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="sphone" />
        </div>
        <input class="submit" type="submit" value="Save"  />
    </form>
    </div>
</div>
</div>
</body>
</html>

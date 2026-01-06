<?php
								$query = mysqli_query($conn,"select * from users where user_id = '$get_id'")or die(mysqli_error());
								$row = mysqli_fetch_array($query);
								?>
              <div class="box" style="margin-top:40%;">
              <a style="color:#6f42c1" href="admin_user.php" ><i class="icon-plus-sign icon-large"></i> Add User</a>
                        <!-- block -->
                        <div class="block" style="background:#dfdffb">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Edit User</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<form method="post">
                                <div class="box">
            <!-- <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix" style="width:15px; background:red"> -->
        <!-- ***** Contact Form Start ***** -->
        <div class="col-lg-8 col-md-6 col-sm-12" style="margin-top:4px">
            <div class="contact-form1" >
                <!-- <h3 style="margin-left: 140px; margin-top: 1px;margin-bottom:20px; font-size: 25px;">Add</h3> -->
                <form  id="contact1" method="post">
                  <!-- <div class="row" style="background-color:red; width:100px;"> -->
                     <div class="mycontainer " style="position:relative; margin-left:10px; width:320px;">
                     <input style="margin-left:7%;width: 90%;" class="input focused" value="<?php echo $row['firstname']; ?>" name="firstname" id="focusedInput" type="text" placeholder = "Firstname" required>
                      <input style="margin-left:7%;width: 90%;" class="input focused" value="<?php echo $row['lastname']; ?>"  name="lastname" id="focusedInput" type="text" placeholder = "Lastname" required>			
                      <input style="margin-left:7%;width: 90%;" class="input focused" value="<?php echo $row['username']; ?>"  name="username" id="focusedInput" type="text" placeholder = "Username" required>
                        <button name="update" style="background:#a45ad3"><i class="icon-plus-sign icon-large"></i></button> 
                    </div>
                  <!-- </div> -->
                </form>
            </div>
        </div>
        <!-- ***** Contact Form End ***** -->
    </div>
								</div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
			<?php		
if (isset($_POST['update'])){

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];


mysqli_query($conn,"update users set username = '$username'  , firstname = '$firstname' , lastname = '$lastname' where user_id = '$get_id' ")or die(mysqli_error());

mysqli_query($conn,"insert into activity_log (date,username,action) values(NOW(),'$user_username','Edit User $username')")or die(mysqli_error());
?>
<script>
  window.location = "admin_user.php"; 
</script>
<?php
}
?>
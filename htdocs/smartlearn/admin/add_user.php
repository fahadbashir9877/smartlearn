   <div class="box" style="margin-top:47%;">
                        <!-- block -->
                        <div class="block" style="background:#dfdffb">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Add User</div>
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
                        <input style="margin-left:7%;width: 90%;" class="input focused" name="firstname" id="focusedInput" type="text" placeholder = "Firstname" required>
                        <input style="margin-left:7%;width: 90%;"class="input focused" name="lastname" id="focusedInput" type="text" placeholder = "Lastname" required>
                        <input style="margin-left:7%;width: 90%;"class="input focused" name="username" id="focusedInput" type="text" placeholder = "Username" required>
                        <input style="margin-left:7%;width: 90%;"class="input focused" name="password" id="focusedInput" type="text" placeholder = "Password" required>
                        <button name="save" style="background:#a45ad3; width:70px"><i class="icon-plus-sign icon-large"></i>Add</button> 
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
if (isset($_POST['save'])){
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];


$query = mysqli_query($conn,"select * from users where username = '$username' and password = '$password'  ")or die(mysqli_error());
$count = mysqli_num_rows($query);
// $row = mysqli_fetch_array($query)

$query2 = mysqli_query($conn,"select * from users where user_id = '$session_id' ")or die(mysqli_error());

$row = mysqli_fetch_array($query2);
$fn2= $row['firstname']; 
$ln2= $row['lastname']; 

if ($count > 0){ ?>
<script>
alert('Data Already Exist');
</script>
<?php
}else{
mysqli_query($conn,"insert into users (username,password,firstname,lastname) values('$username','$password','$firstname','$lastname')")or die(mysqli_error());

mysqli_query($conn,"insert into activity_log (date,username,firstname, lastname,action) values(NOW(),'$user_username','$fn2','$ln2','Added admin $username')")or die(mysqli_error());
?>
<script>
window.location = "admin_user.php";
</script>
<?php
}
}
?>
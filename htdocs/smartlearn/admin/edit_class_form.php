<?php
$query = mysqli_query($conn,"select * from class where class_id = '$get_id'")or die(mysqli_error());
$row = mysqli_fetch_array($query);
?>
    <div class="box" style="margin-top:40%;">
              <a style="color:#6f42c1" href="class.php" ><i class="icon-plus-sign icon-large"></i> Add Class</a>
                        <!-- block -->
                        <div class="block" style="background:#dfdffb">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Edit Class</div>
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
                        <input style="margin-left:7%;width: 90%;" name="class_name" value="<?php echo $row['class_name']; ?>" class="input focused" id="focusedInput" type="text" placeholder = "Class Name" required>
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
$class_name = $_POST['class_name'];

mysqli_query($conn,"update class set class_name = '$class_name' where class_id = '$get_id' ")or die(mysqli_error());
?>

<script>
window.location = "class.php";
</script>
<?php

}
?>
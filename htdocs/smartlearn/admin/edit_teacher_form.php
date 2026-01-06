<?php
$query = mysqli_query($conn,"select * from teacher where teacher_id = '$get_id' ")or die(mysqli_error());
$row = mysqli_fetch_array($query);
?>
<div class="box" style="margin-top:40%;">
              <a style="color:#6f42c1" href="teachers.php" ><i class="icon-plus-sign icon-large"></i> Add Teacher</a>
                        <!-- block -->
                        <div class="block" style="background:#dfdffb">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Edit Teacher</div>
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
					 <input style="margin-left:7%;width: 90%;"class="input focused" value="<?php echo $row['firstname']; ?>" name="firstname" id="focusedInput" type="text" placeholder = "Firstname">
					 <input style="margin-left:7%;width: 90%;"class="input focused" value="<?php echo $row['lastname']; ?>"  name="lastname" id="focusedInput" type="text" placeholder = "Lastname">
					 <input style="margin-left:7%;width: 90%;"class="input focused" value="<?php echo $row['username']; ?>"  name="username" id="focusedInput" type="text" placeholder = "Username">			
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
					 <!--
										<label>Photo:</label>
										<div class="control-group">
                                          <div class="controls">
                                               <input class="input-file uniform_on" id="fileInput" type="file" required>
                                          </div>
                                        </div>
									-->	
									
										
										  <!-- <div class="control-group">
											<label>Department:</label>
                                          <div class="controls">
                                            <select name="department"  class="chzn-select"required>
											<?php
											$query_teacher = mysqli_query($conn,"select * from teacher join  department")or die(mysqli_error());
											$row_teacher = mysqli_fetch_array($query_teacher);
											
											?>
											
                                             	<option value="<?php echo $row_teacher['department_id']; ?>">
												<?php echo $row_teacher['department_name']; ?>
												</option>
											<?php
											$department = mysqli_query($conn,"select * from department order by department_name");
											while($department_row = mysqli_fetch_array($department)){
											
											?>
											<option value="<?php echo $department_row['department_id']; ?>"><?php echo $department_row['department_name']; ?></option>
											<?php } ?>
                                            </select>
                                          </div>
                                        </div>
										 -->

										
					
				   <?php
                            if (isset($_POST['update'])) {
                       
                                $firstname = $_POST['firstname'];
                                $lastname = $_POST['lastname'];
                                $department_id = $_POST['department'];
								$username = $_POST['username'];
								
								
								$query = mysqli_query($conn,"select * from teacher where  firstname = '$firstname' and lastname = '$lastname' ")or die(mysqli_error());
								$count = mysqli_num_rows($query);
								
								if ($count > 1){ ?>
								<script>
								alert('Data Already Exist');
								</script>
								<?php
								}else{
								
								mysqli_query($conn,"update teacher set username = '$username' ,firstname = '$firstname' , lastname = '$lastname' , department_id = '$department_id' where teacher_id = '$get_id' ")or die(mysqli_error());	
								
								?>
								<script>
							 	window.location = "teachers.php"; 
								</script>
								<?php   }} ?>
						 
						 
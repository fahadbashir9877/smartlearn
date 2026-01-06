<?php
							$query = mysqli_query($conn,"select * from student LEFT JOIN class ON class.class_id = student.class_id where student_id = '$get_id'")or die(mysqli_error());
							$row = mysqli_fetch_array($query);
?>
<div class="box" style="margin-top:40%;">
              <a style="color:#6f42c1" href="students.php" ><i class="icon-plus-sign icon-large"></i> Add Student</a>
                        <!-- block -->
                        <div class="block" style="background:#dfdffb">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Edit Student</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<form method="post">
								<div class="box">
                   <div class="col-lg-8 col-md-6 col-sm-12" style="margin-top:4px">
                     <div class="contact-form1" >
                     <form  id="contact1" method="post">
											<div class="mycontainer " style="position:relative; margin-left:10px; width:320px;">
                        
												<div class="controls">
														<select style="margin-left:7%;width: 90%;padding-left: 30px;
																			padding-bottom: 15px;
																			line-height-step: 10px;
																			height: 60px;
																			border-radius: 25px;
																			margin-bottom: 10px;"   name="cys" class="" required>
															<option></option>
														<?php
														$cys_query = mysqli_query($conn,"select * from class order by class_name");
														while($cys_row = mysqli_fetch_array($cys_query)){
														
														?>
														<option value="<?php echo $cys_row['class_id']; ?>"><?php echo $cys_row['class_name']; ?></option>
														<?php } ?>
														</select>
												</div>
                        <input style="margin-left:7%;width: 90%;" name="un" value="<?php echo $row['username']; ?>" class="input focused" id="focusedInput" type="text" placeholder = "Username" required>
												<input style="margin-left:7%;width: 90%;"name="fn" value="<?php echo $row['firstname']; ?>" class="input focused" id="focusedInput" type="text" placeholder = "Firstname" required>
												<input  style="margin-left:7%;width: 90%;"name="ln" value="<?php echo $row['lastname']; ?>" class="input focused" id="focusedInput" type="text" placeholder = "Lastname" required>
												<button name="update" style="background:#a45ad3"><i class="icon-plus-sign icon-large"></i></button> 
											</div>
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
                            if (isset($_POST['update'])) {
                               
                                $un = $_POST['un'];
                                $fn = $_POST['fn'];
                                $ln = $_POST['ln'];
                                $cys = $_POST['cys'];
                      

								mysqli_query($conn,"update student set username = '$un' , firstname ='$fn' , lastname = '$ln' , class_id = '$cys' where student_id = '$get_id' ")or die(mysqli_error());

								?>
 
								<script>
								window.location = "students.php"; 
								</script>

                       <?php     }  ?>
	
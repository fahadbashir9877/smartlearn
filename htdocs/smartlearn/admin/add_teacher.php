<div class="box" style="margin-top:47%; width:110%">
                        <!-- block -->
                        <div class="block" style="background:#dfdffb">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Add Teacher</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<form method="post">
								<!--

											<?php
											$query = mysqli_query($conn,"select * from department order by department_name");
											while($row = mysqli_fetch_array($query)){
											
											?>
											<option value="<?php echo $row['department_id']; ?>"><?php echo $row['department_name']; ?></option>
											<?php } ?>
                                            </select>
                                          </div>
                                        </div> -->

        <div class="box">
            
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
                        
                        <button name="save" style="background:#a45ad3; width:70px"><i class="icon-plus-sign icon-large"></i>Add</button> 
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
                            if (isset($_POST['save'])) {
                           
                                $firstname = $_POST['firstname'];
                                $lastname = $_POST['lastname'];
                                $department_id = $_POST['department'];
                                $username = $_POST['username'];
								
								
								$query = mysqli_query($conn,"select * from teacher where firstname = '$firstname' and lastname = '$lastname' ")or die(mysqli_error());
								$count = mysqli_num_rows($query);
								
								if ($count > 0){ ?>
								<script>
								alert('Data Already Exist');
								</script>
								<?php
								}else{

                                mysqli_query($conn,"insert into teacher (username,firstname,lastname,location,department_id)
								values ('$username','$firstname','$lastname','uploads/NO-IMAGE-AVAILABLE.jpg','$department_id')         
								") or die(mysqli_error()); ?>
								<script>
							 	window.location = "teachers.php"; 
								</script>
								<?php   }} ?>
						 
						 
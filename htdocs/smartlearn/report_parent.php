<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_parent.php'); ?>
<body>
<!-- ***** Header Area End ***** -->

    <section class="mini" id="work-process">
        <div class="mini-content">
            <div class="container">
                <div class="row">
                    <div class="offset-lg-3 col-lg-6">
                        <div class="info">
                            <h1 style="margin-top: 30px;">Subjects</h1>
                            <p>Choose the Subjects to view progress</p>
                        </div>
                    </div>
                </div>




				<div class="container-fluid">
            <div class="row-fluid">
			<div class="span3" id="sidebar">
		<?php include('count.php'); ?>

</div>                <div class="span9" id="content">
                     <div class="row-fluid">
					  
				
					 
                        <!-- block -->
                        <div class="block" style="    margin-left: -85px;
    margin-right: 139px;"  >
                            <div class="navbar navbar-inner block-header" style="margin: -4em -7em  ;     background-blend-mode: overlay ;left: 50%; width:200 ;">
                            
                                <div id="" class="muted pull-right">
                                <?php $query_child = mysqli_query($conn,"select * from teacher_class_student
                                                LEFT JOIN parent ON parent.teacher_class_student_id = teacher_class_student.teacher_class_student_id
                                                LEFT JOIN teacher_class ON teacher_class.teacher_class_id = teacher_class_student.teacher_class_id 
														LEFT JOIN student ON student.class_id = teacher_class.class_id
                                                        LEFT JOIN subject ON subject.subject_id = teacher_class.subject_id
														where parent_id = '$session_id' 
														")or die(mysqli_error($conn));                  
									?>
                                    
												<span class="badge badge-info"><?php echo $count; ?></span>
													</div>

								</div>
                            </div><br><br>
                            <div class="block-content collapse in"  style="margin: -22em 14em; width: 700px; ">
                                <div class="span12">
								
  										<ul	 id="da-thumbs" class="da-thumbs" style="margin: 24em 0em;">
													<?php
														if ($count != '0'){
														while($row = mysqli_fetch_array($query_child)){
														$id = $row['student_id'];	
													?>
                                                    <?php $query_class = mysqli_query($conn,"select * from class LEFT JOIN student 
                                    ON student.class_id= class.class_id WHERE student_id =$id")or die(mysqli_error($conn)); 
                                    $row2 = mysqli_fetch_array($query_class);?>
                                    
											<li>
												<a href="subject_detail_parent.php<?php echo '?id='.$id; ?>">
														<img src ="assets/images/diary.png" width="200" height="250" class="img-polaroid">
													<div>
													<span>
													<p><?php echo $row2['class_name']; ?></p>
													
													</span>
													</div>
												</a>
												<p class="class"><?php echo $row2['class_name']; ?></p>
												<p class="subject"><?php echo $row['subject_code']; ?></p>
												<p class="subject"><?php echo $row['firstname']." ".$row['lastname']?></p>
													
											
											</li>
								
			
									<?php }}else{ ?>
									<div class="alert alert-info" style="background:#e83e8c; border-color:transparent;"><i class="icon-info-sign"></i> You are currently not enroll to your class</div>
									<?php } ?>	
									</ul>
						
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>


                </div>
			
            </div>



             
                </div>
                <!-- ***** Mini Box End ***** -->
            </div>
        </div>
    </section>

    </div>
        <?php include('footer.php'); ?>

		<?php include('script.php'); ?>
    </body>
</html>
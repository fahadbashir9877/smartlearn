<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php $get_id = $_GET['id']; ?>
<body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png);">
		<?php include('navbar_parent.php'); ?>

        <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
            <img src="assets/images/assessment-icon.png" class="rounded img-fluid d-block mx-auto" alt="App">
</div>

        <div class="container-fluid" >
            <!-- <div class="row-fluid" > -->
                <div class="span9" id="content" style="margin: -16em 29em ">
                     <!-- <div class="row-fluid"> -->
					 
					 
                        <!-- block -->
                        <div id="block_bg" class="block" style="margin: -10em 13em ; border-radius:10px;">
                            <div class="navbar navbar-inner block-header" style="background-color: #9d5bd9; border-radius:10px;">
                                <div id="" class="muted pull-left"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								
  											<?php $query = mysqli_query($conn,"select * from teacher_class_student
                                        LEFT JOIN teacher_class ON teacher_class_student.teacher_id = teacher_class.teacher_id
										LEFT JOIN class ON class.class_id = teacher_class.class_id
										LEFT JOIN student ON student.class_id = teacher_class.class_id
										LEFT JOIN teacher ON teacher.teacher_id = teacher_class.teacher_id
										
										where teacher_class_student_id = '$get_id'")or die(mysqli_error($conn));
										$row = mysqli_fetch_array($query);
										$id = $row['teacher_class_id'];
                                        $student = $row['firstname'];
				
										?>
										
										
										<strong>Child Name: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></strong>
															<br>
                                         <strong>Teacher:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php  echo $student ?> <?php echo $row['lastname']; ?> </strong>
															<br>
                                        <strong>Class: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row['class_name']; ?> </strong>
															<br>
                                        <strong>Parent Name: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $_SESSION['firstname']; ?> </strong>
                                        <br><hr>
										<?php $query = mysqli_query($conn,"select * from teacher_class
											LEFT JOIN class_subject_overview ON class_subject_overview.teacher_class_id = teacher_class.teacher_class_id
											where class_subject_overview.teacher_class_id = '$get_id'")or die(mysqli_error());
											$row_subject = mysqli_fetch_array($query); ?>
									<?php //echo $row_subject['content']; ?>
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    <!-- </div>
                </div> -->
            </div>
            <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>
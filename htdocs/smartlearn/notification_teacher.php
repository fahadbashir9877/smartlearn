
<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
    <body  >
		<?php include('navbar_teacher.php'); ?>
        
<div class="box"  >
    <div class="row">
        <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
            <img src="assets/images/assessment-icon.png" class="rounded img-fluid d-block mx-auto" alt="App" style="margin-top: 10%; ">
        </div>
      


                <div class="span9" id="content">
                     <div class="row-fluid">
					   
                        <!-- block -->
                        <div id="block_bg" class="block" style="margin:-27em ; margin-left:49em; width:600px; border-radius:10px;">
                            <div class="navbar navbar-inner block-header"  style=" border-radius:10px; background-color:#8261ee">
							<div id="" class="muted pull-left" style="color:white; "><h4><i class="icon-info-sign"></i> Notification</h4></div>
                                <div id="" class="muted pull-left"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">

							

  					<form id="domainTable" action="read_teacher.php" method="post">
						<?php  if($not_read == '0'){
								}else{  ?>
									<button id="delete"  style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;" name="read"><i class="icon-check"></i> Read</button>
						
								<?php  }  ?>
				
					<?php $query = mysqli_query($conn,"select * from teacher_notification
					LEFT JOIN teacher_class on teacher_class.teacher_class_id = teacher_notification.teacher_class_id
					LEFT JOIN student on student.student_id = teacher_notification.student_id
					LEFT JOIN assignment on assignment.assignment_id = teacher_notification.assignment_id 
					LEFT JOIN class on teacher_class.class_id = class.class_id
					LEFT JOIN subject on teacher_class.subject_id = subject.subject_id
					where teacher_class.teacher_id = '$session_id'  order by  teacher_notification.date_of_notification DESC
					")or die(mysqli_error());
					$count = mysqli_num_rows($query);
					while($row = mysqli_fetch_array($query)){
					$assignment_id = $row['assignment_id'];
					$get_id = $row['teacher_class_id'];
					$id = $row['teacher_notification_id'];
					
					
					
					$query_yes_read = mysqli_query($conn,"select * from notification_read_teacher where notification_id = '$id' and teacher_id = '$session_id'")or die(mysqli_error());
					$read_row = mysqli_fetch_array($query_yes_read);
					
					$yes = $read_row['student_read']; 
					
				
					?>
									<div class="post"  id="del<?php echo $id; ?>">
										<?php  if ($yes == 'yes'){
										}else{ 
										?>
										  

										<input id=""  name="selector[]" type="checkbox" value="<?php echo $id; ?>">	
										<?php  } ?>	
											<strong><?php echo $row['firstname']." ".$row['lastname'];  ?></strong>
											<?php echo $row['notification']; ?> In <b><?php echo $row['fname']; ?></b>
											<a href="<?php echo $row['link']; ?><?php echo '?id='.$get_id; ?>&<?php echo 'post_id='.$assignment_id; ?>">
											<?php echo $row['class_name']; ?> 
											<?php echo $row['subject_code']; ?> 
									 
											</a>
										<hr>
										<div class="pull-right">
										<i class="icon-calendar"></i>&nbsp;<?php echo $row['date_of_notification']; ?> 
										</div>
											
									
											
											</div>
					<?php
					}
					?>

					
					</form>
						
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>


                </div>
			
            </div>
			</div>
				</div>
				<?php include('footer_dash_teacher.php'); ?>
		<?php include('script.php'); ?>
	
    </body>
	
</html>

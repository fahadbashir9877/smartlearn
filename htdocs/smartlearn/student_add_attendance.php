<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png);">
		<?php include('navbar_student_subject_detail.php'); ?>
		


        <div class="container-fluid">
            <div class="row-fluid">
				<?php // include('student_notification_sidebar.php'); ?>
				<br><br><br> <br> 
               <div class="span6" id="content" style="margin: 0em 10em">
                     <div class="row-fluid">
					
					 
                        <!-- block -->
                        <div id="block_bg" class="block"  style="border-radius:10px;">
                            <div class="navbar navbar-inner block-header" style="background-color: #9d5bd9; border-radius:10px;">
                                <div id="" class="muted pull-left"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<form action="read_message.php" method="post">
									
										
										<ul class="nav nav-pills" >
										<li class=""><a style="background-color: #80329d ; color: #fffefe"  href="add_attendance.php"><i class="icon-envelope-alt"></i>Attendance Record</a></li>
										</ul>
									
									<?php
								 $query_announcement = mysqli_query($conn,"select * from message
																	LEFT JOIN student ON student.student_id = message.sender_id
																	where  message.reciever_id = '$session_id' order by date_sended DESC
																	")or die(mysqli_error());
								$count_my_message = mysqli_num_rows($query_announcement);	
								if ($count_my_message != '0'){
								 while($row = mysqli_fetch_array($query_announcement)){	
								 $id = $row['message_id'];
								 								 $id_2 = $row['message_id'];
								 $status = $row['message_status'];
								 $sender_id = $row['sender_id'];
								 $sender_name = $row['sender_name'];
								 $reciever_name = $row['reciever_name'];
								 ?>
											<div class="post"  id="del<?php echo $id; ?>">
											<div class="message_content">
											<?php echo $row['content']; ?>
											</div>
											<div class="pull-right" >
														<?php if ($status == 'read'){
														}else{ ?>
														<?php } ?>
														</div>
																<hr>
														Status: <strong><?php echo $row['sender_name']; ?></strong>
														<i class="icon-calendar"></i> <?php echo $row['date_sended']; ?>
														
												
											</div>
											
								<?php }}else{ ?>
								<div class="alert alert-info" style="background-color: #9d5bd9; border-color:#9d5bd9; border-radius:10px;"><i class="icon-info-sign" > </i> No Message Inbox</div>
								<?php } ?>		
								</form>		
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
					

	

                </div>
				<?php include('add_attendance.php') ?>
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>
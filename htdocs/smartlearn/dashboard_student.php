<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
    <body>		
    <!-- ***** Welcome Area Start ***** -->
    <diV style = " margin: -1em 0em">
    <div class="welcome-area" id="welcome" >
        
        <!-- ***** Header Text Start ***** -->
        <div class="header-text" >
            <div class="container" >
                <div class="row" >
                    <br>
                    <div class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-sm-12">
                        <h1>We provide the best <strong><br>e-learning</strong> opportunity to<strong> Students</strong></h1>
                        <p>Sizin Learning is a complete E-learning platform for children that will focus on ample nurture of children</p>
                        <a href="#work-process" style="background:rgb(228 216 236); color: rgb(113 25 172); scroll-behaviour:smooth" class="main-button-slider">Subjects</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- ***** Header Text End ***** -->
    </div>
    <!-- ***** Welcome Area End ***** -->
</div>

<div class="navbar navbar-fixed-top navbar-inverse">
        <div class="navbar-inner" style="color:black;border-color: #dfdffb">
            <div class="container-fluid" style="background:#dfdffb; font-family:'Raleway',sans-serif !important; color:black">
                <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
					<span class="icon-bar"></span><span class="icon-bar"></span>
                </a>
                <a class="brand" href="#"></a>
					<div class="nav-collapse collapse">
                        
						<ul class="nav pull-right">
							<?php $query= mysqli_query($conn,"select * from student where student_id = '$session_id'")or die(mysqli_error());
									$row = mysqli_fetch_array($query);
							?>
							<li class="dropdown">
                                
								<a href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"> <i class="icon-user icon-large"></i><?php echo $row['firstname']." ".$row['lastname'];  ?> <i class="caret"></i></a>
                                
                                <a href="student_notification.php" role="button" style="margin-left:-65px; margin-top:-38.5px;"> <i class="icon-bell icon-large"></i>
								<a href="student_message.php" role="button" style="margin-left:-30px; margin-top:-40px;"> <i class="icon-comment icon-large"></i> </a>
									<ul class="dropdown-menu">
										<li><a tabindex="-1" href="change_password_student.php"><i class="icon-circle"></i> Change Password</a></li>
										<li>
											<a tabindex="-1" href="logout.php"><i class="icon-signout"></i>&nbsp;Logout</a>
										</li>
									</ul>
							</li>
						</ul>
					</div>
            </div>
			
        </div>
		
            </div>

            <div  >
            <?php include('navbar_student.php'); ?>
            </div>


<section class="section home-feature" >
        <div class="container" id="meeting" style="    margin-top: -49px;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                       
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12" 
                        style="margin-left:18% ; margin-top:20px" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.4s">
                            <div class="features-small-item" style="        width: 360px;
    margin-top: 76px;
    height: 250px;">
                                <div class="icon">
                                <i><img src="assets/images/featured-item-01.png"  alt=""></i>
                                </div>
                               <h5 class="features-title">Peer to Peer Interaction</h5>
                                                                
                              <a  href="live_student.php">Start Peer to Peer Interaction through this link </a> 
                            </div>
                        </div>
                        <!-- ***** Features Small Item End ***** -->

                        <!-- ***** Features Small Item Start ***** -->
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12" style="margin-top:20px" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.6s">
                            <div class="features-small-item" style="    width: 360px;
       margin-top:  -280px;
    margin-left: 700px;     height: 250px;">
                                <div class="icon">
                                <i><img src="assets/images/scheduleicon.png" style="width: 70%;" alt=""></i>
                                </div>
                                <h5  STYLE="margin-top: 3px;"class="features-title">e-diary</h5>
                                <a style="    margin-top: -21px;
    margin-right: 44px;" href="diary.php">Advanced, secure and easy to use </a> 

                             
                               
                            </div>
                        </div>
                        <!-- ***** Features Small Item End ***** -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ***** Header Area End ***** -->

    <section class="mini" id="work-process">
        <div class="mini-content">
            <div class="container">
                <div class="row">
                    <div class="offset-lg-3 col-lg-6">
                        <div class="info">
                            <h1 style="margin-top: 30px;">Subjects</h1>
                            <p>Choose the Subjects to proceed</p>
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
                        <div class="block"  >
                            <div class="navbar navbar-inner block-header" style="margin: -4em -7em  ;     background-blend-mode: overlay ;left: 50%; width:200 ;">
                            
                                <div id="" class="muted pull-right">
									<?php $query = mysqli_query($conn,"select * from teacher_class_student
														LEFT JOIN teacher_class ON teacher_class.teacher_class_id = teacher_class_student.teacher_class_id 
														LEFT JOIN class ON class.class_id = teacher_class.class_id 
														LEFT JOIN subject ON subject.subject_id = teacher_class.subject_id
														LEFT JOIN teacher ON teacher.teacher_id = teacher_class.teacher_id
														where student_id = '$session_id' 
														")or die(mysqli_error());
														$count = mysqli_num_rows($query);
									?>
												<span class="badge badge-info"><?php echo $count; ?></span>
													</div>

								</div>
                            </div><br><br>
                            <div class="block-content collapse in" style="margin: -22em -7em; width: 700px; ">
                                <div class="span12">
								
  										<ul	 id="da-thumbs" class="da-thumbs" style="margin: 24em 0em;">
													<?php
														if ($count != '0'){
														while($row = mysqli_fetch_array($query)){
														$id = $row['teacher_class_id'];	
													?>
											<li>
												<a href="subject_detail.php<?php echo '?id='.$id; ?>">
														<img src ="assets/images/diary.png" width="200" height="250" class="img-polaroid">
													<div>
													<span>
													<p><?php echo $row['class_name']; ?></p>
													
													</span>
													</div>
												</a>
												<p class="class"><?php echo $row['class_name']; ?></p>
												<p class="subject"><?php echo $row['subject_code']; ?></p>
												<p class="subject"><?php echo $row['firstname']." ".$row['lastname']?></p>
													
											
											</li>
								
			
									<?php }}else{ ?>
									<div class="alert alert-info"><i class="icon-info-sign"></i> You are currently not enroll to your class</div>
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
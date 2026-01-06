	<div class="navbar navbar-fixed-top navbar-inverse">
	<?php include('teacher_count.php'); ?>
	
           <div class="navbar-inner" style="background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%) !important ;border: white;">
		
               <div class="container-fluid" style="background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%) !important ;font-family:'Raleway',sans-serif !important; color:black">
					<a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</a>
                 
							<div class="nav-collapse collapse">
								<ul class="nav pull-right">
								<?php if($not_read == '0'){
				}else{ ?>
					<span style="margin-left:-189px; margin:top:-40px;" class="badge badge-important"><?php echo $not_read; ?></span>
				<?php } ?></a>
												<?php $query= mysqli_query($conn,"select * from teacher where teacher_id = '$session_id'")or die(mysqli_error());
														$row = mysqli_fetch_array($query);
												?>
												
												<li class="dropdown" style="background:none;">
													<a style="color: white !important; background:none;" href="#" role="button" class="dropdown-toggle" style="background:none;" data-toggle="dropdown"> <i class="icon-user icon-large"></i><?php echo $row['firstname']." ".$row['lastname'];  ?> <i class="caret"></i></a>
													
													<a href="notification_teacher.php" role="button" style="margin-left:-65px; margin-top:-38.5px;"> <i class="icon-bell icon-large" style="color:white !important"></i>
								
													
													<a href="teacher_message.php" role="button" style="margin-left:-30px; margin-top:-40px;"> <i class="icon-comment icon-large" style="color:white !important "></i> </a>
															<ul class="dropdown-menu" styel="background : white !important;">
																<li>
																	<a href="change_password_teacher.php"><i class="icon-circle"></i> Change Password</a>
																	<!-- <a tabindex="-1" href="#myModal" data-toggle="modal"><i class="icon-picture"></i> Change Avatar</a> -->
																	<!-- <a tabindex="-1" href="profile_teacher.php"><i class="icon-user"></i> Profile</a> -->
																</li>
																<li class="divider"></li>
																<li><a tabindex="-1" href="logout.php"><i class="icon-signout"></i>&nbsp;Logout</a></li>
															</ul>
												</li>
								</ul>
							</div>
                   <!--/.nav-collapse -->
               </div>
           </div>
</div>
<header class="header-area header-sticky" >
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav" style="margin-top: 10px">
                        <!-- ***** Logo Start ***** -->
                        <a href="#" class="logo">
                            <img src="assets/images/logo.jpg" alt="Sizin Learning" style="    width: 14%;
    margin-left: 11%;
    margin-bottom: 6%;
    margin-top: -4%;"  />
                       />
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
						<li><a href="dasboard_teacher.php" ><i class="fa fa-dashboard"></i>Dashboard</a></li>
						<li class="active" style="padding-left: 16px; " ><a href="addclass.php"><i class="fa fa-group"></i>Classes</a></li>
						<li><a href="dasboard_teacher.php"><i class="fa fa-star"></i>Reviews</a></li>
						
			
		
		<li><a href="diary_teacher.php"> <i class="fa fa-book"></i>E-diary</a></li>
		<li><a href="teacher_quiz.php"> <i class="fa fa-paperclip"></i>Quiz</a></li>
		
		
		
		
		
		
		
		

	
	</ul>
                        
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
		
<div class="navbar navbar-fixed-top navbar-inverse">
	<?php include('teacher_count.php'); ?>
           <div class="navbar-inner" style="color:black; border-color: #dfdffb">
		
               <div class="container-fluid" style="background:#dfdffb; font-family:'Raleway',sans-serif !important; color:black">
					<a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</a>
                 
							<div class="nav-collapse collapse">
								<ul class="nav pull-right">
												<?php $query= mysqli_query($conn,"select * from parent where parent_id = '$session_id'")or die(mysqli_error());
														$row = mysqli_fetch_array($query);
												?>
												
												<li class="dropdown">
													<a href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"> <i class="icon-user icon-large"></i><?php echo $row['firstname']." ".$row['lastname'];  ?> <i class="caret"></i></a>
													<a href="notification_teacher.php" role="button" style="margin-left:-60px; margin-top:-38.5px;"> <i class="icon-bell icon-large"></i></a>
													<a href="teacher_message.php" role="button" style="margin-left:-30px; margin-top:-40px;"> <i class="icon-comment icon-large"></i> </a>
															<ul class="dropdown-menu">
																<li>
																	<a href="change_password_teacher.php"><i class="icon-circle"></i> Change Password</a>
																	<!-- <a tabindex="-1" href="#myModal" data-toggle="modal"><i class="icon-picture"></i> Change Avatar</a> -->
																	<a tabindex="-1" href="profile_teacher.php"><i class="icon-user"></i> Profile</a>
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
<header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="#" class="logo">
                            <img src="assets/images/logo.png" alt="Sizin Learning"/>
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li><a href="dashboard_parent.php" class="active">Dashboard</a></li>
                            <li><a href="attendance_view_parent.php<?php echo '?id='.$get_id; ?>"><i class="fa fa-user"></i>&nbsp;Attendence</a></li>
                            <li><a href="progress_parent.php<?php echo '?id='.$get_id; ?>"><i class="fa fa-address-card-o"></i>&nbsp;Report</a>
                                                 
                            
                            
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
<div class="navbar navbar-fixed-top navbar-inverse">
        <div class="navbar-inner" style="color:black;border-color: #dfdffb">
            <div class="container-fluid" style="background:#dfdffb; font-family:'Raleway',sans-serif !important; color:black">
                <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
					<span class="icon-bar"></span><span class="icon-bar"></span>
                    <?php include('count.php'); ?>

                </a>
                <a class="brand" href="#"></a>
					<div class="nav-collapse collapse">
                                        <ul class="nav pull-right">
                                        <?php if($not_read == '0'){
                                }else{ ?>
                                    <span style="margin-left:-208px; margin:top:-40px;"  class="badge badge-important"><?php echo $not_read; ?></span>
                                <?php } ?>
                                            <?php $query= mysqli_query($conn,"select * from student where student_id = '$session_id'")or die(mysqli_error());
                                                    $row = mysqli_fetch_array($query);
                                            ?>
                                            <li class="dropdown">
                                                <a style = " background-color:#dfdffb" href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"> <i class="icon-user icon-large"></i><?php echo $row['firstname']." ".$row['lastname'];  ?> <i class="caret"></i></a>
                                <a href="student_notification.php" role="button" style="margin-left: -61px;
                    margin-top: -35.5px;" ></i><i class="icon-bell icon-large"></i>
			
                            </a>

                    

                            <a href="student_message.php" role="button" style="margin-left:-30px; margin-top:-40px;"> <i class="icon-comment icon-large" style="margin-left:5px;"></i>
                                
                        </a>    
				

									<ul class="dropdown-menu" >
										<li><a tabindex="-1" href="change_password_student.php"><i style = " color:purple" class="icon-circle"></i> Change Password</a></li>
										<li>
											<a tabindex="-1" href="logout.php"><i style = " color:purple" class="icon-signout"></i>&nbsp;Logout</a>
										</li>

									</ul>
							</li>
						</ul>
					</div>
            </div>
			
        </div>
		
</div>
<br><br><br>

<br><br>
<!-- ***** Header Area Start ***** -->
<header class="header-area header-sticky" >
        <div class="container">
            <div class="row">
                <div class="col-12">
				<nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="#" class="logo" style= " width: 70px ; height: 70px">
                        <img src="assets/images/logo.jpg" alt="Sizin Learning" />
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">   
                    <li>    <a href="dashboard_student.php<?php echo '?id='.$get_id; ?>"><i class="fa fa-dashboard"></i>&nbsp;Dashboard</a><li>
                    <li>    <a href="attendance_view.php<?php echo '?id='.$get_id; ?>"><i class="fa fa-user"></i>&nbsp;Attendence</a><li>
                    <li>    <a href="progress.php<?php echo '?id='.$get_id; ?>"><i class="fa fa-address-card-o"></i>&nbsp;Report</a><li>
                    <li>    <a href="downloadable_student.php<?php echo '?id='.$get_id; ?>"><i class="	fa fa-edit"></i>&nbsp;Lectures</a></li>
                    <li>    <a href="assignment_student.php<?php echo '?id='.$get_id; ?>"><i class="fa fa-file-word-o"></i>&nbsp;Assignment</a></li>
                    <li>    <a href="student_quiz_list.php<?php echo '?id='.$get_id; ?>"><i class="fa fa-folder-open"></i>&nbsp;Quiz</a></li>  
                <!--    <l1 style="margin-top:8px;">  <a href="mainIndex.php" class="main-button-slider" >Log Out</a></l1>    -->

                        </ul>
                   
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->
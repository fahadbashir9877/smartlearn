<?php  include('header_admin.php'); ?>
<?php  include('session.php'); ?>
<html>
    <body >

    <!-- ===============================CUSTOMIZED NAVBAR FILE=================================================================== -->
    <div class="navbar navbar-fixed-top navbar-inverse" style="background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%); ">
            <div class="navbar-inner" style="background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%) !important ;border: white;">
                <div class="container-fluid" style="background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%); !important font-family:'Raleway',sans-serif !important; color:black">
                    <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
                     <span class="icon-bar"></span>
                     <span class="icon-bar"></span>
                    </a>
                    <!-- <span class="brand" href="#">Sizin Learning ADMIN Panel</span> -->
                    <div class="nav-collapse collapse">
                        <ul class="nav pull-right">
						<?php $query= mysqli_query($conn,"select * from users where user_id = '$session_id'")or die(mysqli_error());
								$row = mysqli_fetch_array($query);
						?>
                            <li  class="dropdown" >
                                <a style="color: white !important; background:none;" href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"> <i class="icon-user icon-large"></i><?php echo $row['firstname']." ".$row['lastname'];  ?> <i class="caret" style="border-top-color: white !important"></i>

                                </a>
                                <ul class="dropdown-menu" styel="background : white !important;">
                                    <li>
                                        <a tabindex="-1" href="change_password_admin.php">Change password</a>
                                    </li>
                                    <li class="divider"></li>
                                    <li>
                                        <a tabindex="-1" href="../index.php"><i class="icon-signout"></i>&nbsp;Logout</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <!--/.nav-collapse -->
                </div>
            </div>
        </div>
    <!-- ===================================================================================================================== -->
		
        <div class="container-fluid" style="padding:0px">
            <div class="row-fluid">
					<!--side bar was included here-->
                <!--/span-->
                <!-- ***** Welcome Area Start ***** -->
                <div class="welcome-area" id="welcome">

                    <!-- ***** Header Text Start ***** -->
                    <div class="header-text">
                        <div class="container">
                            <div class="row">
                                <div class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-sm-12">
                                    <h1>Welcome  <strong><br>to</strong> Admin<strong> Panel</strong></h1>
                                    <p>Sizin Learning is a complete E-learning platform for children that will focus on ample nurture of children</p>
                                    <a href="#block_bg" style="background:rgb(228 216 236); color: rgb(113 25 172); scroll-behaviour:smooth" class="main-button-slider">Statistics</a>
                                </div>
                            </div>
                        </div> 
                    </div> 
                    <!-- ***** Header Text End ***** -->
                    </div>
                    <!-- ***** Welcome Area End ***** -->
                <div class="span9" id="content">
						<!-- <div class="row-fluid"></div> -->
						
                    <!-- <div class="row-fluid"> -->

                        

            <div class="myDiv">
                        <!-- block -->
                        <div id="block_bg" class="block"  style="margin-top: 130px;
    margin-left: 88px;margin-bottom: 35px; width:120%; background: #c5b9e6">
                            <div class="navbar navbar-inner block-header" style="background:#9d5dd9">
                                <div style="color:white" class="muted pull-left">Data Numbers</div>
                            </div>
                            <div class="block-content collapse in" style=" margin-left:200px">
							        <div class="span12">
						
									<?php 
								$query_reg_teacher = mysqli_query($conn,"select * from teacher where teacher_status = 'Registered' ")or die(mysqli_error());
								$count_reg_teacher = mysqli_num_rows($query_reg_teacher);
								?>
								
                                <!-- <div class="span3">
                                    <div class="chart" data-percent="<?php echo $count_reg_teacher; ?>"><?php echo $count_reg_teacher; ?></div>
                                    <div class="chart-bottom-heading"><strong>Registered Teacher</strong>

                                    </div>
                                </div> -->
								
								<?php 
								$query_teacher = mysqli_query($conn,"select * from teacher")or die(mysqli_error());
								$count_teacher = mysqli_num_rows($query_teacher);
								?>
								
								
                                <div class="span3">
                                    <div class="chart" data-percent="<?php echo $count_teacher; ?>"><?php echo $count_teacher ?></div>
                                    <div class="chart-bottom-heading"><strong>Teachers</strong>

                                    </div>
                                </div>
								
								<?php 
								$query_student = mysqli_query($conn,"select * from student where status='Registered'")or die(mysqli_error());
								$count_student = mysqli_num_rows($query_student);
								?>
								
                                <!-- <div class="span3">
                                    <div class="chart" data-percent="<?php echo $count_student ?>"><?php echo $count_student ?></div>
                                    <div class="chart-bottom-heading"><strong>Registered Students</strong>

                                    </div>
                                </div> -->
								
								
										<?php 
								$query_student = mysqli_query($conn,"select * from student")or die(mysqli_error());
								$count_student = mysqli_num_rows($query_student);
								?>
								
                                <div class="span3">
                                    <div class="chart" data-percent="<?php echo $count_student ?>"><?php echo $count_student ?></div>
                                    <div class="chart-bottom-heading"><strong>Students</strong>

                                    </div>
                                </div>
								
								
								
								
							
								
									<?php 
								$query_class = mysqli_query($conn,"select * from class")or die(mysqli_error());
								$count_class = mysqli_num_rows($query_class);
								?>
								
                                <div class="span3">
                                    <div class="chart" data-percent="<?php echo $count_class; ?>"><?php echo $count_class; ?></div>
                                    <div class="chart-bottom-heading"><strong>Class</strong>

                                    </div>
                                </div>
								
								
										<?php 
								$query_file = mysqli_query($conn,"select * from files")or die(mysqli_error());
								$count_file = mysqli_num_rows($query_file);
								?>
								
                                <!-- <div class="span3">
                                    <div class="chart" data-percent="<?php echo $count_file; ?>"><?php echo $count_file; ?></div>
                                    <div class="chart-bottom-heading"><strong>Downloadable File</strong>

                                    </div>
                                </div> -->
								
								
										<?php 
								$query_subject = mysqli_query($conn,"select * from subject")or die(mysqli_error());
								$count_subject = mysqli_num_rows($query_subject);
								?>
								
                                <!-- <div class="span3">
                                    <div class="chart" data-percent="<?php echo $count_subject; ?>"><?php echo $count_subject; ?></div>
                                    <div class="chart-bottom-heading"><strong>Subjects</strong>

                                    </div>
                                </div> -->
						
						
                            </div>
                        </div>
                        <!-- /block -->
						
                    </div>
                    </div>
                
                
                 
                 
                </div>
            </div>
    
         <?php include('footer.php'); ?>
        </div>
	<?php include('script.php'); ?>
    </body>

</html>
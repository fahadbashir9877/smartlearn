<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_parent.php'); ?>
    <body>		
        <!-- ***** Header Area Start ***** -->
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
                            <li><a href="#welcome" class="active">Dashboard</a></li>
                            <li><a href="#work-process">My Children</a></li>
                            <li><a href="#tutorialGuide">Guide</a></li>
                            <div class="dropdown">
                                    <button class="dropbtn"> <li><a href="#grooming">Grooming</a></li></button>
                                    <div class="dropdown-content">
                                        <a href="etiquettes.php">Etiquettes Video</a>
                                    </div>
                            </div>
                            <li><a href="#queryForum">Query Forum</a></li>  
                            <li><a href="complaint_sender.php">Complaint</a></li>                             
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
    <!-- ***** Header Area End ***** -->

        <!-- ***** Welcome Area Start ***** -->
        <div class="welcome-area" id="welcome">

<!-- ***** Header Text Start ***** -->
<div class="header-text">
    <div class="container">
        <div class="row">
        <div class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-sm-12">
                <h1>We provide the best <strong><br>e-learning</strong> opportunity to<strong> Students</strong></h1>
                <p>Sizin Learning is a complete E-learning platform for children that will focus on ample nurture of children</p>
             
            </div>
        </div>
    </div>
</div>
<!-- ***** Header Text End ***** -->
</div>
<!-- ***** Welcome Area End ***** -->

       <!-- ***** Features Big Item Start ***** -->
       <section class="section padding-top-70 padding-bottom-0" id="aboutUs">
        <div class="container" style=" margin:80px">
            <div class="row">
                <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                    <img style="float:left" src="assets/images/left-image.png" class="rounded img-fluid d-block mx-auto" alt="App">
                
                </div>
                <div style="float:left"  class="left-heading">
                     <h2 class="section-title">About Sizin Learning </h2>
                </div> 
                
                <div class="col-lg-1"></div>
                <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
                    
                    <div class="left-text">
                        <p>Sizin Learning is an E-learning website.Now just use one platform that can provide multiple online teaching and learning services.
                            All notes, recordings, assignments, diaries, lectures, reports are always there, so it’s easier to access.
                            Say goodbye to all other websites stop jumping around. </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="hr"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Features Big Item End ***** -->

 <!-- ***** Children display area Starts ***** -->

 <section class="mini" id="work-process" >
        <div class="mini-content">
            <div class="container">
                <div class="row">
                    <div class="offset-lg-3 col-lg-6">
                        <div class="info">
                            <h1 style="margin-top: 30px;">Children</h1>
                            <p>Select your child to proceed</p>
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
                                                LEFT JOIN parent ON parent.teacher_class_student_id = teacher_class_student.teacher_class_student_id
														LEFT JOIN teacher_class ON teacher_class.teacher_class_id = teacher_class_student.teacher_class_id 
														LEFT JOIN class ON class.class_id = teacher_class.class_id 
														LEFT JOIN student ON student.class_id = teacher_class.class_id
														LEFT JOIN teacher ON teacher.teacher_id = teacher_class.teacher_id
														where parent_id = '$session_id' 
														")or die(mysqli_error());
														$count = mysqli_num_rows($query);
									?>
                                    <?php $query2 = mysqli_query($conn,"select * from teacher_class_student
                                                LEFT JOIN parent ON parent.teacher_class_student_id = teacher_class_student.teacher_class_student_id
                                                LEFT JOIN teacher_class ON teacher_class.teacher_class_id = teacher_class_student.teacher_class_id 
														LEFT JOIN student ON student.class_id = teacher_class.class_id
														where parent_id = '$session_id' 
														")or die(mysqli_error($conn));
														$count2 = mysqli_num_rows($query2);
                                                        $row2= mysqli_fetch_array($query2);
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
														$id = $row['teacher_class_student_id'];	
													?>
											<li>
												<a href="children_detail.php<?php echo '?id='.$id; ?>">
														<img src ="assets/images/diary.png" width="200" height="250" class="img-polaroid">
													<div>
													<span>
													<p><?php echo $row2['firstname']." ".$row2['lastname'] ?></p>
													
													</span>
													</div>
												</a>
												<p class="class"><?php echo $row['class_name']; ?></p>
												<p class="subject"> <?php echo $row2['firstname']." ".$row2['lastname']?></p>
												<p class="subject"> <?php echo $row['firstname']." ".$row['lastname']?></p>
													
											
											</li>
								
			
									<?php }}else{ ?>
									<div class="alert alert-info"><i class="icon-info-sign"></i> No child enrolled</div>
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
<!-- ***** Children display area End ***** -->
<!--tutorial guide-->
     <!-- ***** Features Big Item Start ***** -->
     <section class="section padding-top-70 padding-bottom-0" id="tutorialGuide">
    <br>
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s" >
                <video width="450" height="400" autoplay loop >
                    <source src="assets/video/Measure.mp4" type="video/mp4">
                  </video>
            </div>
            <div class="col-lg-1"></div>
            <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
                <div class="left-heading">
                    <h2 class="section-title">Tutorial Video</h2>
                </div>
                <div class="left-text">
                    <p>This tutorial video help you alot, incase you have still any query you can use query forum.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="hr"></div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Features Big Item End ***** -->

        <!-- ***** Features Big Item Start ***** -->
        <section class="section padding-bottom-100" style= "margin-left:60px" id="grooming">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-bottom-fix">
                        <div class="left-heading">
                            <h2 class="section-title">We can help you to groom your child</h2>
                        </div>
                        <div class="left-text">
                            <p>Our focus is not only to provide the E-learning platform to students but also to groom the students' personalities. 
                                By providing them etiquettes-related videos. Because education's main purpose is to groom the student.</p>
                                <a href="gromming.php" class="main-button-slider">Uplaod Vedio</a> 
                        </div>
                    </div>
                    <div class="col-lg-1"></div>
                    <div class="col-lg-5 col-md-12 col-sm-12 align-self-center mobile-bottom-fix-big" data-scroll-reveal="enter right move 30px over 0.6s after 0.4s">
                        <img src="assets/images/right-image.png" class="rounded img-fluid d-block mx-auto" alt="App">
                    </div>
                </div>
            </div>
        </section>
        <!-- ***** Features Big Item End ***** -->
        <!--tutorial guide-->
	
<section class="section" id="queryForum" >
        <div class="container">
            <!-- ***** Section Title Start ***** -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="center-heading">
                        <h2 class="section-title">Query Forum</h2>
                    </div>
                </div>
                <div class="offset-lg-3 col-lg-6">
                    <div class="center-text">
                        <p>What do they response about frequently ask questions.</p>
                    </div>
                </div>
            </div>
            <!-- ***** Section Title End ***** -->

            <div class="row">
                <!-- ***** Testimonials Item Start ***** -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="team-item">
                        <div class="team-content">
                            <i><img href="#query" src="assets/images/chat_icon_01.png" alt=""></i>
                             <!--<p>Proin a neque nisi. Nam ipsum nisi, venenatis ut nulla quis, egestas scelerisque orci. Maecenas a finibus odio.</p>-->
                             <span><a href="frequentlyAskQ_AboutCourses.php">About Courses</a></span>
                            <div class="user-image">
                                <img href="#query" src="http://placehold.it/60x60" alt="">
                            </div>
                            <!-- <div class="team-info">
                                <h3 class="user-name">Catherine Soft</h3>
                                <span>Managing Director</span>
                            </div> -->
                        </div>
                    </div>
                </div>
                <!-- ***** Testimonials Item End ***** -->
                
                <!-- ***** Testimonials Item Start ***** -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="team-item">
                        <div class="team-content">
                            <i><img src="assets/images/about-icon-02.jpg" alt=""></i>
                            <!-- <p>Integer molestie aliquam gravida. Nullam nec arcu finibus, imperdiet nulla vitae, placerat nibh. Cras maximus venenatis molestie.</p> -->
                            <span><a href="frequentlyAskQ_AboutWebsite.php">About Website</a></span>

                            <div class="user-image">
                                <img src="http://placehold.it/60x60" alt="">
                            </div>
                            <!-- <div class="team-info">
                                <h3 class="user-name">Kelvin Wood</h3>
                                <span>Digital Marketer</span>
                            </div> -->
                        </div>
                    </div>
                </div>
                <!-- ***** Testimonials Item End ***** -->
                
                <!-- ***** Testimonials Item Start ***** -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="team-item">
                        <div class="team-content">
                            <i><img src="assets/images/testimonial-icon.png" alt=""></i>
                            <!-- <p>Quisque diam odio, maximus ac consectetur eu, auctor non lorem. Cras quis est non ante ultrices molestie. Ut vehicula et diam at aliquam.</p> -->
                            <span><a href="frequentlyAskQ_AboutLectures.php">About Lectures</a></span>
                            <div class="user-image">
                                <img src="http://placehold.it/60x60" alt="">
                            </div>
                            <!-- <div class="team-info">
                                <h3 class="user-name">David Martin</h3>
                                <span>Website Manager</span>
                            </div> -->
                        </div>
                    </div>
                </div>
                <!-- ***** Testimonials Item End ***** -->
            </div>
        </div>
    </section>
    <!-- ***** Testimonials End ***** -->




    </div>
        <?php include('footer.php'); ?>

		<?php include('script.php'); ?>
    </body>
</html>
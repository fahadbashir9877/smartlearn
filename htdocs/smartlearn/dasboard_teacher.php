<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_teacher_main.php'); ?>


    <body >		
    <!-- ***** Welcome Area Start ***** -->
    <div class="welcome-area" id="welcome" style=" margin-top: -20px;background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%); ">
        
        <!-- ***** Header Text Start ***** -->
        <div class="header-text">
            <div class="container">
                <div class="row">
                    <div class="offset-xl-3 col-xl-6 offset-lg-2 col-lg-8 col-md-12 col-sm-12">
                        <h1>We provide the best <strong><br>E-learning</strong> opportunity to<strong> Students</strong></h1>
                        <p>Sizin Learning is a complete E-learning platform for children that will focus on ample nurture of children</p>
                     
                    </div>
                </div>
            </div>
        </div>
        <!-- ***** Header Text End ***** -->
    </div>
	<section class="section home-feature">
        <div class="container" id="meeting" style="    margin-top: -49px;">
            <div class="row">
                <div class="col-lg-12">
                    <div class="row">
                       
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12" style="margin-left:18% ; margin-top:20px" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.4s">
                            <div class="features-small-item" style="        width: 360px;
    margin-top: 76px;
    height: 251px;">
                                <div class="icon">
                                    <i><img src="assets/images/scheduleicon.png" style="width: 70%;" alt=""></i>
                                </div>
                                <h5 class="features-title">Attendance</h5>
                                <a  style="float:none;"href="attendance_mark1.php" >Mark Attendance</a>
                            </div>
                        </div>
                        <!-- ***** Features Small Item End ***** -->

                        <!-- ***** Features Small Item Start ***** -->
                        <div class="col-lg-4 col-md-6 col-sm-6 col-12" style="margin-top:20px" data-scroll-reveal="enter bottom move 50px over 0.6s after 0.6s">
                            <div class="features-small-item" style="    width: 360px;
       margin-top:  -280px;
    margin-left: 700px;     height: 251px;">
                                <div class="icon">
                                    <i><img src="assets/images/hosticon.png" style="width: 70%" alt=""></i>
                                </div>
                                <h5 class="features-title">Host a Meeting</h5>
                               <a href="live_Teacher.php" >Host a meeting with students all over the world</a>
                             
                               
                            </div>
                        </div>
                        <!-- ***** Features Small Item End ***** -->
                    </div>
                </div>
            </div>
        </div>
    </section>

	 <!-- ***** Testimonials Start ***** -->
	 <section class="section" id="testimonials">
        <div class="container">
            <!-- ***** Section Title Start ***** -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="center-heading">
                        <h2 class="section-title">What do they say?</h2>
                    </div>
                </div>
                <div class="offset-lg-3 col-lg-6">
                    <div class="center-text">
                        <p>Participate in the query forums, respond to complaints and suggestions </p>
                    </div>
                </div>
            </div>
            <!-- ***** Section Title End ***** -->

            <div class="row">
              
                
                <!-- ***** Testimonials Item Start ***** -->
                <div class="col-lg-4 col-md-6 col-sm-12" style="width:300px; margin-top: 50px;
    margin-left: 445px;">
                    <div class="team-item">
                        <div class="team-content">
                            <i><img src="assets/images/about-icon-02.jpg" alt=""></i>
                            <!-- <p>Integer molestie aliquam gravida. Nullam nec arcu finibus, imperdiet nulla vitae, placerat nibh. Cras maximus venenatis molestie.</p> -->
                            <span><a href="complaint_receiver.php">Complaints</a></span>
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
               
            </div>
        </div>
    </section>
       
		<?php include('footer_dash_teacher.php'); ?>
      
		<?php include('script.php'); ?>
    </body>
</html>
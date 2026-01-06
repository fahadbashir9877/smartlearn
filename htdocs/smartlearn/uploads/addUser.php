<!------------------------- SIZINDB CONNECTION STARTS ------------------------->
<?php
 include ('includes/config.php');          //including config file - to include all DB info
?>
<?php
            $conn = new mysqli($DBserver, $DBuser, $DBpassword, $DBname);       //connecting to DB
            if ($conn->connect_error)
            {
                    trigger_error ('Database connection failed :'.$conn->connect_error);  //if not connected give an error
            } 
   ?> 
   <!------------------------- SIZINDB CONNECTION ENDS ------------------------->
   
   
   <!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,300,400,500,700,900" rel="stylesheet">

    <title>Add User</title>

    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/templatemo-softy-pinko.css">

    </head>
    
    <body>
    
    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <!-- ***** Preloader End ***** -->
    
    
   

    <!-- ***** Contact Us Start ***** -->
    <section class="section colored" id="contact-us">
        <div class="container">
            <!-- ***** Section Title Start ***** -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="center-heading">
                        <h2 class="section-title">Add User</h2>
                    </div>
                </div>
            </div>
            <!-- ***** Section Title End ***** -->

            <div class="row">
                <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                    <img src="assets/images/assessment-icon.png" class="rounded img-fluid d-block mx-auto" alt="App">
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
                <!-- ***** Contact Form Start ***** -->
                <div class="col-lg-8 col-md-6 col-sm-12" >
                    <div class="contact-form">
                        
                    <form action="addUserAction.php" method="POST">
                          <div class="right" class="row">

                            <div class="col-md-12" >
                             
                                <input name="name" type="text" class="form-control" id="name" placeholder="Name" required="">
                           
                                <!-- <label for="type"></label> -->
                                    <select class="form-control" id="usertype" name="usertype" placeholder="UserType">
                                    <option value="Teacher">Teacher</option>
                                    <option value="Student">Student</option>
                                    <option value="Parent">Parent</option>
                                    </select>
                                    <input name="username" type="text" class="form-control" id="username" placeholder="Username" required="" > 
                                  <input name="email" type="email"  id="email" placeholder="E-Mail Address" required="" >
                                  <input name="number" type="text" class="form-control" id="number" placeholder="Phone Number" required="" >
                                  <input name="password" type="password"  id="password" placeholder="Password" required="" >
                            
                               
                                <input type="submit" id="form-submit" style="background-color:#AA14F0; color:white;"class="main-button" name="add" value="ADD"   />
                               <!-- <a href ='login.php' button  type="submit" id="form-submit" class="main-button" >Register</button></a> -->
                                 
                            </div>
                          </div>
                        </form>
                    </div>
                </div>
                <!-- ***** Contact Form End ***** -->
            </div>
        
        </div>
    </section>
    <!-- ***** Contact Us End ***** -->

    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <ul class="social">
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        <li><a href="#"><i class="fa fa-rss"></i></a></li>
                        <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <p class="copyright">Copyright &copy; 2020 SIZIN LEARNING SYSTEM - KEEP YOUR FUTURE BRIGHT</p>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script> 
    
    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>

  </body>
</html>
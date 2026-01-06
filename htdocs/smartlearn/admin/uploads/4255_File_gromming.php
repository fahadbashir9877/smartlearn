<!DOCTYPE html>
<html lang="en">

  <head>
  
<!------------------------- SIZINDB CONNECTION STARTS ------------------------->


<?php
 include ('includes/config.php');   
       //including config file - to include all DB info
?>
<?php
            $conn = new mysqli($DBserver, $DBuser, $DBpassword, $DBname);       //connecting to DB
            if ($conn->connect_error)
            {
                    trigger_error ('Database connection failed :'.$conn->connect_error);  //if not connected give an error
            } 
   ?> 
   <!-------------------------- SIZINDB CONNECTION ENDS-------------------- -->


   <?php
   function getDatetimeNow() {
    $tz_object = new DateTimeZone('Pakistan/East');
    //date_default_timezone_set('Brazil/East');

    $datetime = new DateTime();
    $datetime->setTimezone($tz_object);
    return $datetime->format('Y\-m\-d\ h:i:s');
}
   if(isset($_POST["upload"]))
   { 
       global  $extension;
            $topic=$_POST['topic']; //taking 'name' from the form and insert in the variables

                    
            $input_name = basename($_FILES['file']['name']); //insert uploaded file to variable
            // the physical file on a temporary uploads directory on the server
            $file = $_FILES['file']['tmp_name']; //set temp name for file to save it on upload folder
            $destination = 'uploads/' . $input_name; // destination of the file on the server
            $extension = pathinfo($input_name, PATHINFO_EXTENSION); // get the file extension
            move_uploaded_file($file, $destination); //move file to uploads folder
            $now = date_create('now')->format('Y-m-d H:i:s');
            
        

                
                if($extension == "mp4" || $extension == "avi" || $extension =="mov" || $extension == "3gp" || $extension == "mpeg" && mysqli_query($conn,$sql)){
                
                
                        

                        $sql = "INSERT into grooming (description,vedio , time) VALUES ('$topic','$input_name' ,'$now')";
                        
                      
                        $success="Upload Video Successfully";
                      

                        $stmt=$conn->prepare($sql);            //sql statement prepared, $stmt instance used for further use
                     
                       
                
                            $stmt->execute();                           //execute statmeent;
                            $stmt->close();                               //close stmt
                            $conn->close();                                //close connection;
                        
                }
                else{
                    $faield="Choose Right File 'mp4,avi,3gp,mov,mpeg'";
                }

                    
                    
                }

            
          
    
?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Raleway:100,300,400,500,700,900" rel="stylesheet">

    <title>Sizin Learning System </title>
<!--
SOFTY PINKO
https://templatemo.com/tm-535-softy-pinko
-->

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
                            <li><a href="Parent_index.php" class="active">Home</a></li>
                           
                            <li><a href="Parent_index.php">Tutorial Guide</a></li>
                            
                            <li><a href="Parent_index.php">Grooming</a></li>

                            <li><a href="Parent_index.php">Complain</a></li>                           
                            <li><a href="Parent_index.php"> Feedback </a></li>         
                            <a href="login.php" class="main-button-slider">Logout </a> &#160; <!--Space tag-->
                          
                            <!-- bell icon starts -->
                            <!-- <l1>  <div class="notification-box">
                                <span class="notification-count">6</span>
                                <div class="notification-bell">
                                    
                               <span class="bell-top"></span> 
                                  <span class="bell-middle"></span>
                                  <span class="bell-bottom"></span>
                                  <span class="bell-rad"></span>
                                </div>
                              </div></l1> -->
                              <!-- bell icon ends -->
                            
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
    
        <!-- ***** Contact Us Start ***** -->
        <section class="section colored" id="contact-us">
            <div class="container">
                <!-- ***** Section Title Start ***** -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="center-heading">
                            <h2 class="section-title">Upload Your's Child Video</h2>
                        </div>
                    </div>
                </div>
                <!-- ***** Section Title End ***** -->
    
                <div class="row">
                    <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                        <img src="assets/images/upload_icon8.png" class="rounded img-fluid d-block mx-auto" alt="App">
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
                    <!-- ***** Contact Form Start ***** -->
                    <div class="col-lg-8 col-md-6 col-sm-12" >
                        <div class="contact-form">
                            
                            <form  action="gromming.php" method="POST" id="contact" enctype="multipart/form-data" >
                              <div class="right" class="row">
    
                                <div class="col-md-12">
                                 
                                    <input type="text" class="form-control"  name="topic" placeholder="Enter description related Vedio" required > 
                                    <input type="file" id="assignment" name="file" >
                                    <?php  if(isset($success)){ ?>
                                        <div class= "alert alert-success">
                                            <?php  echo $success; ?>

                                        </div>
                                        <?php  } ?>
                                        <?php  if(isset($faield)){ ?>
                                        <div class= "alert alert-danger">

                                        <?php  echo $faield; ?>
                                        <?php  } ?>
                                        </div>
                                    <input style="background-color:#8261ee; color:white; font-size: 18px; font-weight:700; "type="submit" name="upload" value="Upload" id="form-submit" class="main-button" >
                                    
                                  

                                   
                                    
                                    
                              
                                        

                               
                                 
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
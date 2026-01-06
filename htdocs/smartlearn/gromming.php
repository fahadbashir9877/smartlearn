<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_parent.php'); ?>
<html >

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
            // destination of the file on the server
            $extension = pathinfo($input_name, PATHINFO_EXTENSION); // get the file extension
            //move file to uploads folder
          
            $vedio_ex_lc= strtolower($extension);
            $allow_ext=array("mp4" ,"mov","avi","mpeg",);
            $now = date_create('now')->format('Y-m-d H:i:s');
           
            
        

                
                if(in_array($vedio_ex_lc,$allow_ext  ) ){
                
                
                        $new_vedio_name= uniqid("video-",true). '.' .$vedio_ex_lc;
                        $destination = 'uploads/' .  $new_vedio_name;
                        move_uploaded_file($file, $destination);

                        $sql = "INSERT into grooming (description,vedio , time) VALUES ('$topic','$new_vedio_name' ,'$now')";
                        
                      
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
                                 
                                    <input style="    margin-left: 659px;
    margin-top: -900px;" type="text" class="form-control"  name="topic" placeholder="Enter description related Vedio" required > 
                                    <input style="    margin-left: 659px;
    margin-top: -800px;" type="file" id="assignment" name="file" >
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
                                    <input style=" color: white; width:100px; background-color: rgb(155, 122, 161); font-size: 18px; font-weight:700;     margin-left: 659px;
    margin-top: -750px;"type="submit" name="upload" value="Upload" id="form-submit" class="main-button" >
                                    
                                  

                                   
                                    
                                    
                              
                                        

                               
                                 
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
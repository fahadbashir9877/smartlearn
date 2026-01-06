<!DOCTYPE html>
<html lang="en">

  <head>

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
    <section class="section padding-top-70 padding-bottom-0" id="features">
        <div class="container">
            <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
                    <div class="center-heading">
                        <br><br><br>
                        <h2 class="section-title" > Etiquettes Related Videos</h2>
                    </div>
                        <form name="input" action="" method="get"  enctype="multipart/form-data" max_execution_time = "1800">
                       
                            <section id = "sec2">
                           <!--Table Start-->
                           <div class = "scrollWrapper">
    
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
            $quer="SELECT * from grooming";
            $query= mysqli_query($conn,$quer);
          
            while($row=mysqli_fetch_assoc( $query)){
                $name= $row['description'];
                
              
                
       
            ?>

            
   
<!-- ***** Header Area End ***** -->
    
    <!-- ***** Features Big Item Start ***** -->
   
                            <table class="table">
                               
                               
                                <tr>
                                    <td> <video width="340" height="320" controls> <source src="uploads/<?=$row['vedio']?>"></video></td>
                                
                                </tr>
                                <tr>
                                    <td><?php echo $name;?> </td>
                                   
                                </tr>
                               
                            </table>
                            <?php } ?>
                            </div>
                        <!--Table End-->
                            </section>
                        </form>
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
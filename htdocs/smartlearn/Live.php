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
    <!-- <link rel="stylesheet" href="assets/css/style.css"> -->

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
    <header class="header-area header-sticky" >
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
                          <div class="dropdown">
                            <button class="dropbtn" class="active"> <li><a href="studentIndex.php" class="active">Home</a></li></button>
                           
                              </div>
                              <li><a href="#work-process"> Subjects</a></li>
                            <div class="dropdown">
                                <button class="dropbtn"> <li><a href="dairy-d.php">Look Over</a></li></button>
                                <div class="dropdown-content">
                                    <a href="dairy-d.php">Dairy</a>
                                    <a href="dairy-d.php">Assessment</a>
                                    <a href="dairy-d.php">Attendance</a>
                                   
                                    </div>
                                  </div>
                                  <div class="dropdown">
                                    <button class="dropbtn"> <li><a href="proofreading.html">Peer-Peer Interaction</a></li></button>
                                    <div class="dropdown-content">
                                        <a href="proofreading.php">Shuffling</a>
                                        <a href="proofreading.php">Proof Reading</a>
                                        <a href="proofreading.php">Chatting</a>
                                        <a href="proofreading.php">Cross Checking</a>
                                       
                                        </div>
                                      </div>
                        
                            <l1 style="margin-top:8px;">  <a href="mainIndex.php" class="main-button-slider" >Log Out</a></l1>
                            <!-- bell icon starts -->
                            <l1>  <div class="notification-box">
                                <span class="notification-count">6</span>
                                <div class="notification-bell">
                                    
                               <span class="bell-top"></span> 
                                  <span class="bell-middle"></span>
                                  <span class="bell-bottom"></span>
                                  <span class="bell-rad"></span>
                                </div>
                              </div></l1>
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

<!-- ---------------------Dashboard section starts-------------------------- -->
    <!-- ***** Home Parallax Start ***** -->
    <section class="dashboard">
        <div class="dashboard-content">
            <div class="container">
                <div class="row" >
                    <div class="offset-lg-3 col-lg-6">
                        <div class="info">
                            <h1 style="margin-top: 30px;">join Meeting</h1>
                            <p>Click to join a meeting and invite others.</p>
                        </div>
                    </div>
                </div>

                <!-- ***** dashboard Box Start ***** -->
                <div class="row_dash" >
                 
<head>
  <script src='https://meet.jit.si/external_api.js'></script>
  
</head>

 <div class="container">

 <form action="goLive.js" method="POST">
<button id="start" type="button" style="background-color:#5d166e; color: #fff; padding: 8px; width: 100%">Click to join a meeting and invite others</button>
</form>
<div id="jitsi-container">
</div>


<script>
var button = document.querySelector('#start');
var container = document.querySelector('#jitsi-container');
var api = null;
 
button.addEventListener('click', () => {
    var possible = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    var stringLength = 30;
 
    function pickRandom() {
    return possible[Math.floor(Math.random() * possible.length)];
    }
 
var randomString = Array.apply(null, Array(stringLength)).map(pickRandom).join('');
 
    var domain = "meet.jit.si";
    var options = {
        "roomName": randomString,
        "parentNode": container,
        "width": 1084,
        "height": 600,
    };
    api = new JitsiMeetExternalAPI(domain, options);
});
</script>
<body style="background-color: #a931ce">
</body>

                    <br><br>
                </div>
                <!-- ***** dashboard Box End ***** -->
            </div>
        </div>
    </section>
    <!-- ***** Home Parallax End ***** -->
    <!-- ---------------------Dashboard section Ends-------------------------- -->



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
                    <p class="copyright">Copyright &copy; 2020 Sizin Learning System- Keep your Future Bright</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- ---footer end--- -->
    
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
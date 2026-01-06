<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_teacher.php'); ?>
    <!-- ***** Header Area End ***** -->

<!-- ---------------------Dashboard section starts-------------------------- -->
    <!-- ***** Home Parallax Start ***** -->
    <section class="dashboard">
        <div class="dashboard-content">
            <div class="container">
                <div class="row" >
                    <div class="offset-lg-3 col-lg-6">
                        <div class="info">
                            <h1 style="margin-top: 30px;">Create Meeting</h1>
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
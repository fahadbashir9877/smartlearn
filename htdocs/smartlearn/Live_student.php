<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>

    <body>		
    <div class="navbar navbar-fixed-top navbar-inverse">
        <div class="navbar-inner" style="color:black;border-color: #dfdffb">
            <div class="container-fluid" style="background:#dfdffb; font-family:'Raleway',sans-serif !important; color:black">
                <a class="btn btn-navbar" data-toggle="collapse" data-target=".nav-collapse"> <span class="icon-bar"></span>
					<span class="icon-bar"></span><span class="icon-bar"></span>
                </a>
                <a class="brand" href="#"></a>
					<div class="nav-collapse collapse">
						<ul class="nav pull-right">
							<?php $query= mysqli_query($conn,"select * from student where student_id = '$session_id'")or die(mysqli_error());
									$row = mysqli_fetch_array($query);
							?>
							<li class="dropdown">
								<a href="#" role="button" class="dropdown-toggle" data-toggle="dropdown"> <i class="icon-user icon-large"></i><?php echo $row['firstname']." ".$row['lastname'];  ?> <i class="caret"></i></a>
									<ul class="dropdown-menu">
										<li><a tabindex="-1" href="change_password_student.php"><i class="icon-circle"></i> Change Password</a></li>
										<li>
											<a tabindex="-1" href="logout.php"><i class="icon-signout"></i>&nbsp;Logout</a>
										</li>
									</ul>
							</li>
						</ul>
					</div>
            </div>
			
        </div>
		
</div>
<div style = " margin: -6em 3em" >
<?php include('navbar_student.php'); ?>
</div>
<!-- ---------------------Dashboard section starts-------------------------- -->
    <!-- ***** Home Parallax Start ***** -->
    <section class="dashboard" >
        <div class="dashboard-content">
            <div class="container">
                <div class="row" >
                    <div class="offset-lg-3 col-lg-6">
                        <div class="info">
                            <br><br>
                            <h1 style="margin-top: 30px;">Peer-to-Peer Interaction</h1>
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
<button id="start" type="button" style="background-color: #e83e8c ; color: #fff;  
background-clip: content-box ;
 padding: 8px; width: 100%"><h4>Click to join a meeting and invite others</h4></button>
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
<!-- <body style="background-color: #a931ce ; margin-top: 0px">
</body> -->

                   
                </div>
                <!-- ***** dashboard Box End ***** -->
            </div>
        </div>
    </section>
    <!-- ***** Home Parallax End ***** -->
    <!-- ---------------------Dashboard section Ends-------------------------- -->


    </div>
        <?php include('footer.php'); ?>

		<?php include('script.php'); ?>
    </body>
</html>
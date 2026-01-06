<!-- <div style="height:70px"></div> -->
<div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
            <img src="assets/images/assessment-icon.png" class="rounded img-fluid d-block mx-auto" alt="App">
</div>
<!-- <div class="box" style="margin-top: 10%; width:200px"> -->
    <div class="row" style="width: 50%">
        
        <div class="col-lg-6 col-md-12 col-sm-12 align-self-center mobile-top-fix">
        <!-- ***** Contact Form Start ***** -->
        <div class="col-lg-8 col-md-6 col-sm-12" >
            <div class="contact-form1"><?php include('header.php'); ?>
        
                <form id="login_form1" method="post">
                <div class="right" class="row" style="padding:8px" >

    <div class="mycontainer" style="margin: -27em 40em; height:45% ; width: 90%;" >
    
                <div class ="logodiv" >  <!--logodiv-->
                <img src="assets/images/logo.png" style="width: 45%; margin-left: 27%; margin-bottom: 6%;margin-top: 2%;" >
                </div> <!--logodiv closed-->

				<!-- 		<h1 style="margin-top:1px" class="form-signin-heading"><i class="icon-lock"></i> Sign in</h3>  -->
                <center><input type="text" class="input-block-level" id="username" name="username" placeholder="Username" style="margin-left: 6px;width:250px" required></center>
                <center><input type="password" class="input-block-level" id="password" name="password" placeholder="Password" style="margin-left: 6px;width:250px" required></center>
                	<button data-placement="right" title="Click Here to Sign In" id="signin" name="login" class="main-button-slider" style="width:115px; margin-top:14px; margin-left:150px; height:42px; border-radius:20px" type="submit"><i class="icon-signin icon-large"></i> Sign in</button>
														<!-- <script type="text/javascript">
														$(document).ready(function(){
															$('#signin').tooltip('show');  //to show title when signin button is hovered
															$('#signin').tooltip('hide');
														});
														</script>	 -->
                                                            </div>
                  </div>	
			</form>
            
        </div>
        </div>
        <!-- ***** Contact Form End ***** -->
        </div>

    <!-- </div> -->
    </section>
    <!-- ***** Contact Us End ***** -->
    </div>

<style>
	body#login::before {
    content: "";
    background: #00000036;
    position: absolute;
    top: 0;
    /* z-index: 1; */
    left: 0;
    width: 100%;
    height: 100%;
}
	
</style>
<body id="login" style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png) ; padding-top: 90px; padding-bottom: 0px;">
    <div class="container" style="position: relative">
		<div class="row-fluid">
			<div class="span6"><div class="pull-right"><?php include('login_form.php'); ?></div></div>
		</div>
		
    </div>
<?php include('script.php'); ?>


      <!-- ***** Footer Start ***** -->
            <!-- ***** Footer Start ***** -->
            <footer style="margin-right: 0px !important">
        <div class="container" style="margin-right: 0px">
            <div class="row" >
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <!-- <ul class="social" >
                        <li style="padding: top 10px"><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        <li><a href="#"><i class="fa fa-rss"></i></a></li>
                        <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
                    </ul> -->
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
      
</body>
</html>
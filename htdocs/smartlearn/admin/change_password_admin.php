<?php include('header_admin.php'); ?>
<?php include('session.php'); ?>
    <body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(../assets/images/work-process-bg.png);">
		<?php include('navbar.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
				
                <div class="span9" id="content">
                     <div class="row-fluid">
					   
                        <div id="block_bg" class="block"  style="margin: 10em 18em;  height:450px; width:800px ; border-radius:10px;">
                            <div class="navbar navbar-inner block-header" style=" border-radius:10px; ">
                                <div id="" class="muted pull-left"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
  								<div class="alert alert-info" style="background:#e83e8c; border-color:white;"><i class="icon-info-sign"></i> Please Fill in required details</div>
								<?php
								$query = mysqli_query($conn,"select * from users where user_id = '$session_id'")or die(mysqli_error());
								$row = mysqli_fetch_array($query);
								?>								
										
								    <form  method="post" id="change_password" class="form-horizontal">
										<div class="control-group">
											<!-- <label class="control-label" for="inputEmail">Current Password</label> -->
											<div class="controls">
											<input  required type="hidden" id="password" name="password" value="<?php echo $row['password']; ?>"  placeholder="Current Password">
											<input required  style="    width: 60%; border-radius:40px;
   
 
   display: inline-block;
   border: 2px solid #ccc;
   margin-left:20px;
   margin-bottom:3px;
   min-height: 45px;
   background: #fff;"type="password" id="current_password" name="current_password"  placeholder="Current Password">
											</div>
										</div>
										<div class="control-group">
											<!-- <label class="control-label" for="inputPassword">New Password</label> -->
											<div class="controls">
											<input required style="    width: 60%; border-radius:40px;
   
 
   display: inline-block;
   border: 2px solid #ccc;
   margin-left:20px; 
   margin-bottom:3px;
   min-height: 45px;
   background: #fff;"type="password" id="new_password" name="new_password" placeholder="New Password">
											</div>
										</div>
										<div class="control-group">
											<!-- <label class="control-label" for="inputPassword">Re-type Password</label> -->
											<div class="controls">
											<input required style="    width: 60%; border-radius:40px;
   
 
   display: inline-block;
   border: 2px solid #ccc;
   margin-left:20px;
   min-height: 45px;
   background: #fff;" type="password" id="retype_password" name="retype_password" placeholder="Re-type Password">
											</div>
										</div>
										<div class="control-group">
											<div class="controls">
											<button type="submit" style="    font-size: 13px;
    margin-top: 35px;
    margin-left: 127px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;"><i class="icon-save"></i> Save</button>
											</div>
										</div>
									</form>
									
												<script>
			jQuery(document).ready(function(){
			jQuery("#change_password").submit(function(e){
					e.preventDefault();
						
						var password = jQuery('#password').val();
						var current_password = jQuery('#current_password').val();
						var new_password = jQuery('#new_password').val();
						var retype_password = jQuery('#retype_password').val();
						if (password != current_password)
						{
						$.jGrowl("Password does not match with your current password  ", { header: 'Change Password Failed' });
						}else if  (new_password != retype_password){
						$.jGrowl("Password does not match with your new password  ", { header: 'Change Password Failed' });
						}else if ((password == current_password) && (new_password == retype_password)){
					var formData = jQuery(this).serialize();
					$.ajax({
						type: "POST",
						url: "update_password_admin.php",
						data: formData,
						success: function(html){
					
						$.jGrowl("Your password is successfully change", { header: 'Change Password Success' });
						var delay = 2000;
							setTimeout(function(){ window.location = 'dashboard.php'  }, delay);  
						
						}
						
						
					});
			
					}
				});
			});
			</script>
										
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
					

	

                </div>
	
            </div>
		
        </div>
		<?php include('footer.php'); ?>
		<?php include('script.php'); ?>
    </body>
</html>
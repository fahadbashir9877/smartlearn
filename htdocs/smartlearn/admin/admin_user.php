<?php include('header_admin.php'); ?>
<?php include('session.php'); ?>
<!-- add online icons -->
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <body >
		<!-- <div style="background-image: url(../assets/images/banner-bg.png)"> -->
		<?php include('navbar.php'); ?>
        <div class="container-fluid" >
            <div class="row-fluid" style="width:100%;">
				<!-- <?php include('admin_sidebar.php'); ?> -->
				<div style="width:32%; margin: top 0;" class="span3" id="adduser">
				<?php include('add_user.php'); ?>		   			
				</div>
                <div class="span6" id="">
                     <div  class="row-fluid" style="width:100%">
                        <!-- block -->
                        <div id="attendanceTable" class="block" style="margin-top:30%; margin-left:10%; width:120%">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Admin Users List</div>
                            </div>
                            <div class="block-content collapse in" >
                                <div class="span12" style="width:90%">
								<form action="delete_users.php" method="post">
  									<table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
									<a data-toggle="modal" href="#user_delete" id="delete"  class="btn btn-danger" name=""><i class="icon-trash icon-large"></i></a>
									<?php include('modal_delete.php'); ?>
										<thead>
										  <tr>
												<th></th>
												<th>Name</th>
												<th>Username</th>
											
												<th></th>
										   </tr>
										</thead>
										<tbody>
													<?php
													$user_query = mysqli_query($conn,"select * from users")or die(mysqli_error());
													while($row = mysqli_fetch_array($user_query)){
													$id = $row['user_id'];
													?>
									
												<tr>
												<td width="70">
												<input id="optionsCheckbox"  name="selector[]" type="checkbox" value="<?php echo $id; ?>">
												</td>
												<td width="140"><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></td>
	
												<td><?php echo $row['username']; ?></td>
											
												<td width="40">
												<a href="edit_user.php<?php echo '?id='.$id; ?>"  data-toggle="modal"><i class='fas fa-edit' style='font-size:20px;color:#6f42c1'></i></a>
												</td>
		
									
												</tr>
												<?php } ?>
										</tbody>
									</table>
									</form>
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
<!-- </div> -->

</html>
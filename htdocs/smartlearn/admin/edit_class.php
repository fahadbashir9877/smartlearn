<?php include('header_admin.php'); ?>
<?php include('session.php'); ?>
<?php $get_id = $_GET['id']; ?>
<!-- add online icons -->
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <body>

		<?php include('navbar.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
				<!-- <?php include('admin_sidebar.php'); ?> -->
				<div class="span3" style="width:32%" id="adduser">
				<?php include('edit_class_form.php'); ?>		   			
				</div>
                <div class="span6" id="">
                     <div class="row-fluid">
                        <!-- block -->
                        <div id="attendanceTable" class="block" style="margin-top:32%; margin-left:10%; width:120%">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Class List</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12" style="width:90%">
									<form action="delete_class.php" method="post">
  									<table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
										<a data-toggle="modal" href="#class_delete" id="delete"  class="btn btn-danger" name=""><i class="icon-trash icon-large"></i></a>
													<?php include('modal_delete.php'); ?>
									<thead>
										  <tr>
													<th></th>
													<th>Classes</th>
													<th></th>
										   </tr>
										</thead>
										<tbody>
										<?php
										$class_query = mysqli_query($conn,"select * from class")or die(mysqli_error());
										while($class_row = mysqli_fetch_array($class_query)){
										$id = $class_row['class_id'];
										?>
												
										<tr>
											<td width="30">
											<input id="optionsCheckbox" name="selector[]" type="checkbox" value="<?php echo $id; ?>">
											</td>
											<td><?php echo $class_row['class_name']; ?></td>
											<td width="40"><a href="edit_class.php<?php echo '?id='.$id; ?>"><i class='fas fa-edit' style='font-size:20px;color:#6f42c1'></i></a></td>
                                     
                               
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
		
		<?php include('../footer.php'); ?>
		<?php include('script.php'); ?>
		
    </body>

</html>
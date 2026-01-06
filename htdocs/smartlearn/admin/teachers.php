<?php include('header_admin.php'); ?>
<?php include('session.php'); ?>
<!-- add online icons -->
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <body>
		<?php include('navbar.php'); ?>
        <div class="container-fluid">
        <div class="row-fluid" style="width:100%;">
				<!-- <?php include('teacher_sidebar.php'); ?> -->
				<div style="width:30%; margin: top 0;" class="span3" id="adduser">
				<?php include('add_teacher.php'); ?>		   			
				</div>
                <div class="span6" id="">
                <div  class="row-fluid" style="width:100%">
                        <!-- block -->
                        <div id="attendanceTable" class="block" style="margin-top:30%; margin-left:10%; width:120%">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Teachers List</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12"  style="width:90%">
  									<form action="delete_teacher.php" method="post">
  									<table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
									<a data-toggle="modal" href="#teacher_delete" id="delete"  class="btn btn-danger" name=""><i class="icon-trash icon-large"></i></a>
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
                                    $teacher_query = mysqli_query($conn,"select * from teacher") or die(mysqli_error());
                                    while ($row = mysqli_fetch_array($teacher_query)) {
                                    $id = $row['teacher_id'];
                                    $teacher_stat = $row['teacher_stat'];
                                        ?>
									<tr>
										<td width="30">
										<input id="optionsCheckbox"  name="selector[]" type="checkbox" value="<?php echo $id; ?>">
										</td>
                                    <!-- <td width="40"><img class="img-circle" src="<?php echo $row['location']; ?>" height="50" width="50"></td>  -->
                                    <td><?php echo $row['firstname'] . " " . $row['lastname']; ?></td> 
                                    <td><?php echo $row['username']; ?></td> 
                               
									<td width="50"><a href="edit_teacher.php<?php echo '?id='.$id; ?>"><i class='fas fa-edit' style='font-size:20px;color:#6f42c1'></i></i></a></td>
									<?php if ($teacher_stat == 'Activated' ){ ?>
									<!-- <td width="120"><a href="de_activate.php<?php echo '?id='.$id; ?>" class="btn btn-danger"><i class="icon-remove"></i> Deactivate</a></td> -->
									<?php }else{ ?>
									<!-- <td width="120"><a href="edit_teacher.php<?php echo '?id='.$id; ?>" class="btn btn-success"><i class="icon-check"></i> Activated</a></td>				 -->
									<?php } ?>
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

</html>
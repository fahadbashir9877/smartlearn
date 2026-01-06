<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php $get_id = $_GET['id']; ?>
<body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png);">
		<?php include('navbar_student_subject_detail.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
                <div class="span9" id="content">
                     <div class="row-fluid">
			
						
						
                        <!-- block -->
                        <div id="block_bg" class="block" style="margin: 1em 9em ; border-radius:10px ; width:1000px">
                            <div class="navbar navbar-inner block-header" style=" border-radius:10px ">
								<?php $query = mysqli_query($conn,"select * FROM assignment where class_id = '$get_id'  order by fdatein DESC")or die(mysqli_error()); 
									  $count  = mysqli_num_rows($query);
								?>
                                <div id="" class="muted pull-right"><span class="badge badge-info"><?php echo $count; ?></span></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<?php
									$query = mysqli_query($conn,"select * FROM assignment where class_id = '$get_id'  order by fdatein DESC")or die(mysqli_error());
									$count = mysqli_num_rows($query);
									if ($count == '0'){?>
									<div class="alert alert-info"  style="color:#f5f5f5 ; background-color: #9d5bd9 ; border-radius:10px;" >No Assignment Currently Uploaded</div>
									<?php
									}else{
								?>
  											<table cellpadding="0" cellspacing="0" border="0" class="table" id="">
						
										<thead>
										        <tr>
												<th>Date Upload</th>
												<th>File Name</th>
												<th>Description</th>
												<th></th>
												</tr>
												
										</thead>
										<tbody>
											
                              		<?php
										$query = mysqli_query($conn,"select * FROM assignment where class_id = '$get_id'  order by fdatein DESC")or die(mysqli_error());
										while($row = mysqli_fetch_array($query)){
										$id  = $row['assignment_id'];
										$floc = $row['floc'];
									?>                              
										<tr>
										 <td><?php echo $row['fdatein']; ?></td>
                                         <td><?php  echo $row['fname']; ?></td>
                                         <td><?php echo $row['fdesc']; ?></td>                                      
                                         <td width="220">
										 <form id="assign" method="post" action="submit_assignment.php<?php echo '?id='.$get_id ?>&<?php echo 'post_id='.$id ?>">
										 <input type="hidden" name="id" value="<?php echo $id; ?>">
										 <?php
											if ($floc == ""){
											}else{
										 ?>
									  <a data-placement="bottom" title="Download" id="<?php echo $id; ?>download"  style="font-size: 13px;
											border-radius: 20px;
											padding: 12px 20px;
											background-color: #e83e8c;
											text-transform: uppercase;
											color: rgb(100, 9, 93);
											letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    										outline: 0; color:white;"
	 href="<?php echo $row['floc']; ?>"><i class="icon-download icon-large"></i> Download </a> 
										<?php } ?> 
										<br><br>
										 <button   data-placement="bottom" title="Submit Assignment" id="<?php echo $id; ?>submit" style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;  " name="btn_assign"><i class="icon-upload icon-large"></i> Submit Here   </button>
										 </form>
										 </td>                                      
														<script type="text/javascript">
														$(document).ready(function(){
															$('#<?php echo $id; ?>submit').tooltip('show');
															$('#<?php echo $id; ?>submit').tooltip('hide');
														});
														</script>
                             							<script type="text/javascript">
														$(document).ready(function(){
															$('#<?php echo $id; ?>download').tooltip('show');
															$('#<?php echo $id; ?>download').tooltip('hide');
														});
														</script>

                               
                                </tr>
                         
						 <?php } ?>
						   
                              
										</tbody>
									</table>
						 <?php } ?>
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
                </div>
            </div>

			<br><br><br>	<br><br><br> 	<br><br><br>
        </div>
		<?php include('footer.php'); ?>

		<?php include('script.php'); ?>
    </body>
</html>
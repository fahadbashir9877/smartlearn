<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_student.php'); ?>

<?php
$class_query = mysqli_query($conn,"select * from class LEFT JOIN student ON class.class_id = student.class_id where student_id ='$session_id'")or die(mysqli_error($conn));
$row = mysqli_fetch_array($class_query);
$class_id = $row['class_id'];
$class_name =$row['class_name'];
?>


<!-- add online icons -->
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
<body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png);">
		
        <div class="container-fluid">
        <div class="row-fluid" style="width:100%;">			
				
                <div class="span6" id="">
                <div  class="row-fluid" style="width:100%">
                        <!-- block -->
                        <div id="attendanceTable" class="block" style="margin-top:20%;margin-bottom:10%; margin-left:10%; width:190%">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Diary for Class. <?php echo "$class_name"?></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12"  style="width:100%">
  									<form action="deleteDiary.php" method="post">
  									<table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
									
									
										<thead>
										    <tr>
                                    
                                    
                                    <th>Subject</th>
                                    <th>Topic </th>
                                    <th>Description </th>
                                    <th>Type </th>
                                    <th>Page No </th>
                                    <th>Task </th>
                                    <th>Content </th>
                                    <th>Deadline </th>
                                    
                                    
                                </tr>
										</thead>
										<tbody>
												 <?php
$diary_query = mysqli_query($conn,"select * from e_diary where  teacher_class_id = '$class_id'")or die(mysqli_error());
                                    $count = mysqli_num_rows($diary_query);
                                    if ($count > 0){
                                    while ($row = mysqli_fetch_array($diary_query)) {
                                    $id = $row['diary_id'];
                                    // $teacher_stat = $row['teacher_stat'];
                                        ?>
									<tr>
										<!-- <td width="30">
										<input id="optionsCheckbox"  name="selector[]" type="checkbox" value="<?php echo $id; ?>">
										</td> -->
                                    <!-- <td width="40"><img class="img-circle" src="<?php echo $row['location']; ?>" height="50" width="50"></td>  -->
                                    <td><?php echo $row['subjectName']; ?></td> 
                                    <td><?php echo $row['topic']; ?></td> 
                                    <td><?php echo $row['description']; ?></td> 
                                    <td><?php echo $row['taskType']; ?></td> 
                                    
                                    <td><?php echo $row['startPage'] . " to " . $row['endPage']; ?></td> 
                                    <td><?php echo $row['uploaded_file']; ?></td> 
                                    <td><?php echo $row['content']; ?></td> 
                                    <td><?php echo $row['deadline']; ?></td> 
                               
									<!-- <td width="50"><a href="editDiary.php<?php echo '?id='.$id; ?>"><i class='fas fa-edit' style='font-size:20px;color:#6f42c1'></i></i></a></td> -->
									
                                </tr>
                            <?php }} else{ ?>
                             
								<div class="alert alert-info" style =" background-color: #e83e8c " ><i class="icon-info-sign"></i> No Diary Found.</div>
								<?php } ?>
                                </div>
                               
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
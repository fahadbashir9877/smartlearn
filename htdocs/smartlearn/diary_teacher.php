<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_teacher.php'); ?>



<!-- add online icons -->
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <body>
		
        <div class="container-fluid">
        <div class="row-fluid" style="width:100%;">
				
				
                <div class="span6" id="">
                <div  class="row-fluid" style="width:100%">
                
                        <!-- block -->
                        <div id="attendanceTable" class="block" style="margin-top:20%;margin-bottom:10%; margin-left:10%; width:190%;padding-top: 20px">
                        <a style="color:#6f42c1; padding-left=20px"  href="addDiary.php" ><i class="icon-plus-sign icon-large"></i> Add Diary</a>    
                        <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Diary </div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12"  style="width:100%">
                                <form action="deleteDiary.php" method="post">
  									<table cellpadding="0" cellspacing="0" border="0" class="table" id="example">
									<a data-toggle="modal" href="#diary_delete" id="delete"  class="btn btn-danger" name=""><i class="icon-trash icon-large"></i></a>
									<?php include('modal_delete.php'); ?>
									
									
										<thead>
										    <tr>
                                    <th></th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Topic </th>
                                    <th>Description </th>
                                    <th>Type </th>
                                    <th>Page No </th>
                                    <th>Task </th>
                                    <th>Content </th>
                                    <th>Deadline </th>
                                    <th></th>
                                    
                                </tr>
										</thead>
										<tbody>
												 <?php
 //getting all data from e-diary and class name from class table
$diary_query = mysqli_query($conn,"select e_diary.*, c.class_name from e_diary LEFT JOIN teacher_class ON e_diary.teacher_class_id=teacher_class.class_id
LEFT JOIN class c ON c.class_id = teacher_class.teacher_class_id where c.class_id= e_diary.teacher_class_id ")or die(mysqli_error($conn));
                           
                                    $count = mysqli_num_rows($diary_query);
                                    if ($count > 0){
                                    while ($row = mysqli_fetch_array($diary_query)) {
                                    $id = $row['diary_id'];
                                    // $teacher_stat = $row['teacher_stat'];
                                        ?>
									<tr>
										<td width="30">
										<input id="optionsCheckbox"  name="selector[]" type="checkbox" value="<?php echo $id; ?>">
										</td>
                                    <td><?php echo $row['class_name'] ?></td>
                                    <td><?php echo $row['subjectName']; ?></td> 
                                    <td><?php echo $row['topic']; ?></td> 
                                    <td><?php echo $row['description']; ?></td> 
                                    <td><?php echo $row['taskType']; ?></td> 
                                    
                                    <td><?php echo $row['startPage'] . " to " . $row['endPage']; ?></td> 
                                    <td><?php echo $row['uploaded_file']; ?></td> 
                                    <td><?php echo $row['content']; ?></td> 
                                    <td><?php echo $row['deadline']; ?></td> 
                               
									<td width="50"><a href="edit_diary.php<?php echo '?id='.$id; ?>"><i class='fas fa-edit' style='font-size:20px;color:#6f42c1'></i></i></a></td>
									
                                </tr>
                            <?php }} else{ ?>
                             
								<div class="alert alert-info"><i class="icon-info-sign"></i> No Diary Found.</div>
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
        <?php include('footer_dash_teacher.php'); ?>
		<?php include('script.php'); ?>
    </body>

</html>
<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_parent.php'); ?>
<?php $get_id = $_GET['id']; ?>
<body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png);">
<?php $query= mysqli_query($conn,"select * from student where student_id = '$session_id'")or die(mysqli_error());
									$row = mysqli_fetch_array($query);
							?>
        <div class="container-fluid">
            <div class="row-fluid">
				<?php //include('progress_link_student.php'); ?>
                <div class="span4" id="content" style=" margin: 4em 22em; width:800px">
                     <div class="row-fluid">
					 
					 
                        <!-- block -->
                        <div id="block_bg" class="block" style= >
                            <div class="navbar navbar-inner block-header">
							    <div style= " color : white" id="" class="muted pull-left"><h4> Attendance</h4></div>
							</div>
                            <div class="block-content collapse in">
                                <div class="span12">
										<table cellpadding="0" cellspacing="0" border="0" class="table" id="">
						
										<thead>
										        <tr>
                                                <th>Roll Number</th>

												<th>Student Name</th>
                                                <tr>   <td><?php echo $row['student_id']; ?></td>
                                         <td><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></td>
                                        </tr>  
												<th>Date</th>
											
												<th>Attendance Status</th>
												</tr>
												
										</thead>
										<tbody>
                                        	
                              		<?php
                                      
										// $query = mysqli_query($conn,"select * FROM student_assignment 
										// LEFT JOIN student on student.student_id  = student_assignment.student_id
										// RIGHT JOIN assignment on student_assignment.assignment_id  = assignment.assignment_id
										// WHERE student_assignment.student_id = '$session_id'
										// order by fdatein DESC")or die(mysqli_error());

                                        $query = mysqli_query($conn,"select * FROM tbl_attendance 
										LEFT JOIN student on student.student_id  = tbl_attendance.student_id
										WHERE tbl_attendance.student_id = '$session_id'
										order by attendance_date DESC")or die(mysqli_error());

										while($row = mysqli_fetch_array($query)){
										$id  = $row['attendance_id'];
										$student_id = $row['student_id'];
									?>   
                                                         
										<tr>
									

                                         <td><?php  echo $row['attendance_date']; ?></td>
                                      
										 <?php if ($session_id == $student_id ){ ?>
                                       
                                             
										 <?php
			if($row["attendance_status"] == "Present")
			{
                         ?>                <td  ><span class="badge badge-success"  ><?php echo $row['attendance_status']; ?></span> 
						 </td>
									<?php	}    ?>

									<?php
			if($row["attendance_status"] == "Absent")
			{
                         ?>                <td  ><span class="badge badge-fail"  ><?php echo $row['attendance_status']; ?></span> 
						 </td>
									<?php	}    ?>										
										 <?php }else{ ?>
										 <td></td>
										 <?php } ?>										 
                                </tr>
                         
						 <?php } ?>
						   
                              
										</tbody>
									</table>
						
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>


                </div>
				
				
				
				                <div class="span5" id="content" style=" margin: 4em 22em; width:800px"">
                     <div class="row-fluid">
					    <!-- breadcrumb -->
				
							
				
					     <ul class="breadcrumb">
		
							<li><a href="#"><b>..</b></a></li>
						</ul>
						 <!-- end breadcrumb -->
					 
                       
                    </div>


                </div>
				
				<?php /* include('downloadable_sidebar.php') */ ?>
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>
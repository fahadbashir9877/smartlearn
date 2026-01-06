<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php $get_id = $_GET['id']; ?>
    <body>
		<?php include('navbar_teacher.php'); ?>
		
		<div class="box"  >
    <div class="row">
        <div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
            <img src="assets/images/assessmentd-icon.png" class="rounded img-fluid d-block mx-auto" alt="App" style="margin-top: 10%; ">
        </div>
</div>


<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>


        <div class="container-fluid" style="margin-top:-300px;">
            <div class="row-fluid">
			
                       
						     <!-- block -->
							 <div id="block_bg" class="block" style=" margin: 0em 10em" >
                            <div class="navbar navbar-inner block-header">
							    <div id="" style= " color : white" class="muted pull-left"><h1> Attendance Report</h1></div>
							</div>
                            <div class="block-content collapse in">
								
                                <div class="span12">
										<table cellpadding="0" cellspacing="0" border="0" class="table" id="">
											<br>
										<a  style="font-size: 13px;
    border-radius: 20px; padding: 12px 20px;  background-color: #e83e8c;
    text-transform: uppercase;   color: rgb(100, 9, 93);  letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white"href="mark_attendance.php<?php echo '?id='.$get_id; ?>" ><i class="icon-plus-sign"></i> Mark Attendance</a> <br><br>
						
										<thead>
										        <tr>
                                                <th>Roll Number</th>

												<th>Student Name</th>
                                                
                                        
												<th>Date</th>
											
												<th>Attendance Status</th>
												</tr>
												
										</thead>
										<tbody>
                                        	
                              		<?php
                                      
                                        $query = mysqli_query($conn,"select * FROM tbl_attendance 
										LEFT JOIN student on student.student_id  = tbl_attendance.student_id
										WHERE tbl_attendance.teacher_id = '$session_id'
										order by attendance_date DESC")or die(mysqli_error());

										while($row = mysqli_fetch_array($query)){
										$id  = $row['attendance_id'];
										$student_id = $row['student_id'];
									?>   
                                                         
										<tr>
									
										<td width="180"><?php echo $row['student_id']; ?></td>
                                         <td width="180"><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?></td>
                                         <td width="180"><?php  echo $row['attendance_date']; ?></td>
										 <?php
			if($row["attendance_status"] == "Present")
			{
                         ?>                <td width="180" ><span class="badge badge-success"  ><?php echo $row['attendance_status']; ?></span> 
						 </td>
									<?php	}    ?>

									<?php
			if($row["attendance_status"] == "Absent")
			{
                         ?>                <td  width="180"><span class="badge badge-fail"  ><?php echo $row['attendance_status']; ?></span> 
						 </td>
									<?php	}    ?>

						
																			 
                                </tr>
                         
						 <?php } ?>
						   
                              
										</tbody>
									</table>
						
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
     <br> <br> <br>
                    </div>
                </div>
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>


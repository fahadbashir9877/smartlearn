<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php $get_id = $_GET['id']; ?>
    <body>
		<?php include('navbar_teacher.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
				
                <div class="span9" id="content" style="margin: 11em 0em; width:100%;  border-radius:10px; ">
                     <div class="row-fluid">
			
					 
                        <!-- block -->
                        <div id="block_bg" class="block"  style=" margin: 0em 10em">
                            <div class="navbar navbar-inner block-header">
                                <div id="" style= " color : white"  class="muted pull-left"> <h1> Mark Attendance</h1></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
									<form method="post" action="">

							
										<button name="submit" type="submit" style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;" ><i class="icon-save"></i>&nbsp; Save Attendance</button>

<a  style="font-size: 13px;
    border-radius: 20px; padding: 12px 20px;
    background-color: #e83e8c;
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white" href="attendance_view_teacher.php<?php echo '?id='.$get_id; ?>" ><i class="icon-plus-sign"></i> Attendance Report</a>
												<br>
												<br>
                           
							 <table cellpadding="0" cellspacing="0" border="0" class="table" id="example"  >
							<tr><td><input type="date" name="date" id="date" max="date.now()" value="<?php echo $a; ?>" required></td> <tr>
	

<script>
var today = new Date();
var dd = today.getDate();
var mm = today.getMonth()+1; //January is 0!
var yyyy = today.getFullYear();
 if(dd<10){
        dd='0'+dd
    } 
    if(mm<10){
        mm='0'+mm
    } 

today = yyyy+'-'+mm+'-'+dd;
document.getElementById("date").setAttribute("max", today);

</script>





						 <thead>
		
                                <tr>
                               
                                    <th>Name</th>
                                    <th>Classes</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
						

                          
					
                                         <?php
							
							
										$a = 0 ;
										// $query = mysqli_query($conn,"select * from student LEFT JOIN 
										// class on class.class_id = student.class_id") or die(mysqli_error());

                                        $query = mysqli_query($conn,"SELECT * FROM teacher_class_student
                                        LEFT JOIN student ON student.student_id = teacher_class_student.student_id 
                                        INNER JOIN class ON class.class_id = student.class_id where teacher_class_id = 
                                        '$get_id' order by lastname ")or die(mysqli_error());

										while ($row = mysqli_fetch_array($query)) {
                                        $id = $row['student_id'];
										$a++;

                                        
									
                                        ?>

										<tr>
										<input type="hidden" name="test" value="<?php echo $a; ?>">
                                        <td width="200"><?php echo $row['firstname'] . " " . $row['lastname']; ?></td> 
										<td width="200" ><?php echo $row['class_name']; ?></td> 

								
										<td width="200" >
										<select name="add_student<?php echo $a; ?>" class="span12">
										<option>Present </option>
										<option>Absent</option>
										
										</select>
										
										<input type="hidden" name="student_id<?php echo $a; ?>" value="<?php echo $id; ?>">
										<input type="hidden" name="class_id<?php echo $a; ?>" value="<?php echo $get_id; ?>">
										<input type="hidden" name="teacher_id<?php echo $a; ?>" value="<?php echo $session_id; ?>">
										
										</td>
									
                                   <?php } ?>    
										
                                </tr>
                         
                            </tbody>
                        </table>
					
						</form>
						
  										
	<?php

if (isset($_POST['submit'])){

	$test = $_POST['test'];
	for($b = 1; $b <=  $test; $b++)
	{
	

		
		$test0 = "date";	
	$test1 = "student_id".$b;
	$test2 = "class_id".$b;
	$test3 = "teacher_id".$b;
	$test4 = "add_student".$b;
	
	$date=$_POST[$test0];
	$id = $_POST[$test1];
	$class_id = $_POST[$test2];
	$teacher_id = $_POST[$test3];
	$Add = $_POST[$test4];
	
 	$query = mysqli_query($conn,"select * from tbl_attendance where student_id = '$id' and teacher_id = '$teacher_id' ")or die(mysqli_error());
	$count = mysqli_num_rows($query); 
	
 	if ($count < 0){ ?>
	<script>
	 alert('Student Already in the class'); 
	</script>
	<script>
	//window.location = "add_student.php<?php //echo '?id='.$get_id; ?>"; 
	</script>
	
	<?php
	}

	//  $query3 = mysqli_query($conn,"select attendance_date  from tbl_attendance where  teacher_id = '$teacher_id'
	// AND attendance_date = '$date' ")or die(mysqli_error());
	// $row=mysqli_fetch_array($query3);
	// if($date == $row['attendance_date']   ){
	

	// 				echo 'Attendance Data Already Exists on this date';
				
	// 	}
		
	//  $query3 = mysqli_query($conn,"select *  from tbl_attendance where  teacher_id = '$teacher_id'
	// AND attendance_date = '$date' ")or die(mysqli_error());
	// while($row = mysqli_fetch_array($query3)){
	// if($date == $row['attendance_date'] && $teacher_id==$row['teacher_id']  ){
	

	// 				echo 'Attendance Data Already Exists on this date';
				
	// 	}
	
	

	// $query3 = '
	// 		SELECT attendance_date FROM tbl_attendance 
	// 		WHERE teacher_id = "'.$_SESSION["teacher_id"].'" 
	// 		AND attendance_date = "'.$attendance_date.'"
	// 		';
			// $statement = $conn->prepare( $query3);
			// $statement->execute();
			// if($statement->rowCount() > 0)
			// {
			// 	$output = array(
			// 		'error'					=>	true,
			// 		'error_attendance_date'	=>	'Attendance Data Already Exists on this date'
			// 	);
			// }
	
	
	
	else if ($Add == 'Present' || $Add == 'Absent'    ){
	
	
	mysqli_query($conn,"insert into tbl_attendance (student_id,attendance_status, attendance_date, teacher_id) values('$id','$Add','$date','$teacher_id') ")or die(mysqli_error());
	
	
	}

	
			
			

	else{
	
		mysqli_query($conn,"insert into tbl_attendance (student_id,attendance_status, attendance_date, teacher_id) values('$id','$Add','$date','$teacher_id') ")or die(mysqli_error());

	
	}
	
	

	
?>
<script>
 window.location = "attendance_view_teacher.php<?php echo '?id='.$get_id; ?>"; 
</script>
	
	<?php
	}
	
	
}
	
	 
	
	?>
           </tbody>
                        </table>
						
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>


                </div>
			
            </div>
		
        </div>
		<?php include('script.php'); ?>
		<?php include('footer.php'); ?>
    </body>
</html>
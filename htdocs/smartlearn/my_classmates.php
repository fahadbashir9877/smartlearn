<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php $get_id = $_GET['id']; ?>
    <body>
		<?php include('navbar_student.php'); ?>
		<div class="col-lg-5 col-md-12 col-sm-12 align-self-center" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
            <img src="assets/images/assessment-icon.png" class="rounded img-fluid d-block mx-auto" alt="App">
        </div>
        <div class="container-fluid">
            <div class="row-fluid">
				<?php //include('my_classmates_link.php'); ?>
                <div class="span9" id="content">
                     <div class="row-fluid">
			
					 <br><br><br><br><br>
                        <!-- block -->
                        <div id="block_bg" class="block" style=" margin: -40em 66em;width: 700px">
						
                            <div class="navbar navbar-inner block-header" >
                                <div id="" class="muted pull-left"></div>
                               </div>
                              <div class="block-content collapse in">									

                                <div class="span12">
<table id="attendanceTable" style="text-align:center" >
	<tbody><tr><th>Class Fellows</th></tr>
	<tr> <td>Students Name</td></tr>
</tbody></table>
<!------------------- DISPLAY DATA ON TABLE AFTER FETCHING FROM DB-ends ----------------->
<?php
										 
										 
										 $my_student = mysqli_query($conn,"SELECT *
										 FROM teacher_class_student
										 LEFT JOIN student ON student.student_id = teacher_class_student.student_id
										 INNER JOIN class ON class.class_id = student.class_id where teacher_class_id = '$get_id' order by lastname ")or die(mysqli_error());
										 
										 while($row = mysqli_fetch_array($my_student)){
										 $id = $row['teacher_class_student_id'];
										 ?>
									<ul	 id="da-thumbs" class="da-thumbs" st>
									<center><p class="class"><?php echo $row['lastname'];?></p>
											<p class="class"><?php echo $row['firstname']; ?></p><center>
								<?php } ?>
								
									</ul>
                         
                  
						
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>


                </div>
			
            </div>
			<br><br><br><br><br><br><br><br><br><br><br>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>
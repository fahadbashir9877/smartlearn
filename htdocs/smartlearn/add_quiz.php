<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<body>
		<?php include('navbar_teacher.php'); ?>
        <div class="container-fluid">
            <div class="row-fluid">
				
                <div class="span9" id="content">
                     <div class="row-fluid" style="background: #f1e1e136;">
					    <!-- breadcrumb -->	
									
						 <!-- end breadcrumb -->
                        <!-- block -->
                        <div id="block_bg" class="block" style="margin: 11em 0em; width:100%; margin-left:180px; border-radius:10px; height:32pc;">
                            <div class="navbar navbar-inner block-header" style="border-radius:10px;">
                                <div id="" class="muted pull-right"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
									<div class="pull-right"style="float: right;
    margin-top: 10px;
    margin-bottom: 22px;">
									<a href="teacher_quiz.php"  style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
	background-color: #e83e8c;
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;"><i class="icon-arrow-left"></i> Back</a>
									</div>
								
									    <form class="form-horizontal" method="post">
										<div class="control-group">
											<label class="control-label" for="inputEmail">Quiz Title</label>
											<div class="controls">
											<input style="    width: 70%; border-radius:40px;
   
 
   display: inline-block;
   border: 2px solid #ccc;
   
   min-height: 40px;
   background: #fff;" type="text" name="quiz_title" id="inputEmail" placeholder="Quiz Title">
											</div>
										</div>
										<div class="control-group">
											<label class="control-label" for="inputPassword">Quiz Description</label>
											<div class="controls">
											<input style="    width: 70%; border-radius:20px;
   
 
   display: inline-block;
   border: 2px solid #ccc;
   
   min-height: 80px;
   background: #fff;"type="text" class="span8" name="description" id="inputPassword" placeholder="Quiz Description" required>
											</div>
										</div>										
										<div class="control-group">
										<div class="controls">										
										<button name="save" type="submit" style="    font-size: 13px;
    margin-top: 47px;
    margin-left: 227px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white"><i class="icon-save"></i> Save</button>
										</div>
										</div>
										</form>									
										<?php
										if (isset($_POST['save'])){
										$quiz_title = $_POST['quiz_title'];
										$description = $_POST['description'];
										mysqli_query($conn,"insert into quiz (quiz_title,quiz_description,date_added,teacher_id) values('$quiz_title','$description',NOW(),'$session_id')")or die(mysqli_error());
										?>
										<script>
										window.location = 'teacher_quiz.php';
										</script>
										<?php
										}
										?>							
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
                </div>
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>
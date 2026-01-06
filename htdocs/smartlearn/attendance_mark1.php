<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_teacher.php'); ?>
        <div class="container-fluid" style="background: #f1e1e136;">
            <div class="row-fluid">
                <div class="span6" id="content">
                     <div class="row-fluid">
					    
                        <!-- block -->
                        <div class="block" style="margin: 9em 20em; width:100%; border-radius:10px; " >
								<div class="navbar navbar-inner block-header" style="background:#9d5dd9;">
                                <div id=""  style= " color : white" class="muted pull-left"> <h1> Mark Attendance</h1></div>
								</div>
                            <div class="block-content collapse in">
                                <div class="span12">
										<?php include('attendance_mark2.php'); ?>
                                </div>
                            </div>
                        </div>
                      
								
                    </div>
				<?php //include('teacher_right_sidebar.php') ?>
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>
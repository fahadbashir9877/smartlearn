<?php include('header_admin.php'); ?>
<?php include('session.php'); ?>
<!-- add online icons -->
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>
    <body>
		<?php include('navbar.php'); ?>
        <div class="container-fluid">
        <div class="row-fluid" style="width:100%;">
				<!-- <?php include('admin_sidebar.php'); ?> -->
				<div style="width:30%; margin: top 0;" class="span3" id="adduser">
				<?php include('add_students.php'); ?>		   			
				</div>
                <div class="span6" id="">
                <div  class="row-fluid" style="width:100%">
                        <!-- block -->
                        <div id="attendanceTable" class="block" style="margin-top:30%; margin-left:10%; width:120%">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Student List</div>
                            </div>
                            <div class="block-content collapse in">
								<div class="span12" style="width:90%" id="studentTableDiv">
									<?php include('student_table.php'); ?>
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
<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<?php include('navbar_teacher.php'); ?>
<body>		
<div class="container-fluid">
            <div class="row-fluid">
                <div class="span6" id="content">
                     <div class="row-fluid">
					    
                        <!-- block -->
                        <div class="block" style="margin: 11em 0em; width:100%; margin-left:600px; border-radius:10px; " >
								<div class="navbar navbar-inner block-header" style="background:#9d5dd9;">
									<div id="count_class" class="muted pull-right"></div>
								</div>
                            <div class="block-content collapse in">
                                <div class="span12">
										<?php include('teacher_class.php'); ?>
                                </div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
									<script type="text/javascript">
									$(document).ready( function() {
										$('.remove').click( function() {
										var id = $(this).attr("id");
											$.ajax({
											type: "POST",
											url: "delete_class.php",
											data: ({id: id}),
											cache: false,
											success: function(html){
											$("#del"+id).fadeOut('slow', function(){ $(this).remove();}); 
											$('#'+id).modal('hide');
											$.jGrowl("Your Class is Successfully Deleted", { header: 'Class Delete' });
											}
											}); 	
											return false;
										});				
									});
									</script>
                </div>
				<?php include('teacher_right_sidebar.php') ?>
            </div>
		<?php include('footer.php'); ?>
        </div>
		<?php include('script.php'); ?>
    </body>
</html>
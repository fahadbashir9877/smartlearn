<style>
	.jGrowl .test{
    background-color: #e83e8c !important;
}
</style>
<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
<body style="background-color:#dfdffb ; font-family:raleway,sans-serif!important; background-image: url(assets/images/work-process-bg.png);">
		<?php include('navbar_student.php'); ?>
		


        <div class="container-fluid">
            <div class="row-fluid">
			<div class="span3" id="sidebar">
		<?php include('count.php'); ?>

</div>  				<br><br><br> <br> 
               <div class="span6" id="content" style="margin: 0em 10em">
                     <div class="row-fluid">
					
					 
                        <!-- block -->
                        <div id="block_bg" class="block"  style="border-radius:10px; background-color: white">
                            <div class="navbar navbar-inner block-header" style="background-color: #9d5bd9; border-radius:10px;">
                                <div id="" class="muted pull-left"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<form action="read_message.php" method="post">
									
										
										<ul class="nav nav-pills" >
										<li class="active" ><a style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;"  href="student_message.php"><i  class="icon-envelope-alt"></i>inbox</a></li>
										<li class=""><a style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: #e83e8c;
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;"   href="sent_message_student.php"><i class="icon-envelope-alt"></i>Send messages</a></li>
										</ul>
									
									<?php
								 $query_announcement = mysqli_query($conn,"select * from message
																	LEFT JOIN student ON student.student_id = message.sender_id
																	where  message.reciever_id = '$session_id' order by date_sended DESC
																	")or die(mysqli_error());
								$count_my_message = mysqli_num_rows($query_announcement);	
								if ($count_my_message != '0'){
								 while($row = mysqli_fetch_array($query_announcement)){	
								 $id = $row['message_id'];
								 								 $id_2 = $row['message_id'];
								 $status = $row['message_status'];
								 $sender_id = $row['sender_id'];
								 $sender_name = $row['sender_name'];
								 $reciever_name = $row['reciever_name'];
								 ?>
											<div class="post"  id="del<?php echo $id; ?>">
											<div class="message_content">
											<?php echo $row['content']; ?>
											</div>
											<div class="pull-right" >
														<?php if ($status == 'read'){
														}else{ ?>
														<?php } ?>
														</div>
																<hr>
														Send by: <strong><?php echo $row['sender_name']; ?></strong>
														<i class="icon-calendar"></i> <?php echo $row['date_sended']; ?>
														<div class="pull-right">
															<a class="btn btn-link" style= "color: purple"   href="#reply<?php echo $id; ?>" data-toggle="modal" ><i class="icon-reply"></i> Reply </a>
														</div>
													<div class="pull-right">
													<a class="btn btn-link"  style= "color: purple"  href="#<?php echo $id; ?>" data-toggle="modal" ><i class="icon-remove"></i> Remove </a>
													<?php include("remove_inbox_message_modal.php"); ?>
													<?php include("reply_inbox_message_modal_student.php"); ?>
													</div>
											</div>
											
								<?php }}else{ ?>
								<div class="alert alert-info" style="background-color: #9d5bd9; border-color:#9d5bd9; border-radius:10px;"><i class="icon-info-sign" > </i> No Message Inbox</div>
								<?php } ?>		
								</form>		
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
			url: "remove_inbox_message.php",
			data: ({id: id}),
			cache: false,
			success: function(html){
			$("#del"+id).fadeOut('slow', function(){ $(this).remove();}); 
			$('#'+id).modal('hide');
			$.jGrowl("Your Sent message is delete Successfully ", { header: 'Delete Message' , theme: 'test'});	
			}
			}); 		
			return false;
		});				
	});
</script>
			<script>
		jQuery(document).ready(function(){
			jQuery("#reply").submit(function(e){
					e.preventDefault();
					var id = $('.reply').attr("id");
					var _this = $(e.target);
					var formData = jQuery(this).serialize();
					$.ajax({
						type: "POST",
						url: "reply.php",
						data: formData,
						success: function(html){
						$.jGrowl("Message sent Successfully ", { header: 'Message Sent' , , theme: 'test' });
						$('#reply'+id).modal('hide');
						}
						
					});
					return false;
				});
			}); 
			</script>
	

                </div>
				<?php include('create_message_student.php') ?>
            </div>
        </div>
		<?php include('footer.php'); ?>

		<?php include('script.php'); ?>
    </body>
</html>
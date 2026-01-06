<?php include('header_dashboard.php'); ?>
<?php include('session.php'); ?>
    <body>
		<?php include('navbar_teacher.php'); ?>
        <div class="container-fluid" style="    margin-top: -20px;">
            <div class="row-fluid">
				
                <div class="span6" id="content">
                     <div class="row-fluid">
					 
					 
                        <!-- block -->
                        <div id="block_bg" class="block" style="margin:12em 24em; width:700px; border-radius:10px;">
                            <div class="navbar navbar-inner block-header" style=" border-radius:10px;">
                                <div id="" class="muted pull-left"></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
  								
										<ul class="nav nav-pills">
										<li class="">
										<a style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;" href="complaint_receiver.php" style="background-color:#80329d; color:white;"><i class="icon-envelope-alt"></i>Inbox</a>
										</li>
										<li class="active">
										<li class=""><a style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: #e83e8c;
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;" href="sent_complaint_receiver.php" style="background-color:#80329d; color:white;"><i class="icon-envelope-alt"></i>Replies</a></li>
										</ul>
									
								<?php
								 $query_announcement = mysqli_query($conn,"select * from complaint
								 LEFT JOIN teacher ON teacher.teacher_id = complaint.sender_id
								 where  complaint.receiver_id = '$session_id' order by date DESC
								 ")or die(mysqli_error($conn));					
								 $count_my_message = mysqli_num_rows($query_announcement);
								 if ($count_my_message != '0'){								 
								 while($row = mysqli_fetch_array($query_announcement)){
								 $id = $row['complaint_id'];
								 $sender_name = $row['sender_name'];
								 $id_2 = $row['complaint_id'];
								 
								 $sender_id = $row['sender_id'];
								 
								 $receiver_name = $row['receiver_name'];
								 ?>
											<div class="post"  id="del<?php echo $id; ?>">
											<?php echo $row['content']; ?>
													<hr>
											Sent by: <strong><?php echo $row['sender_name'];  ?></strong>
											<i class="icon-calendar"></i> <?php echo $row['date']; ?>
											<div class="pull-right">
														<a style="color:purple;"class="btn btn-link"  href="#reply<?php echo $id; ?>" data-toggle="modal" ><i class="icon-reply"></i> Reply </a>
													</div>
													<div class="pull-right">
													<!-- <a class="btn btn-link"  href="#<?php echo $id; ?>" data-toggle="modal" ><i class="icon-remove"></i> Remove </a> -->
													<?php include("remove_inbox_message_modal.php"); ?>
													<?php include("reply_inbox_message_modal.php"); ?>
													</div>
											</div>
								<?php }}else{ ?>
								<div class="alert alert-info"><i class="icon-info-sign"></i> No Registered Complaints</div>
								<?php } ?>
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
			url: "remove_sent_message.php",
			data: ({id: id}),
			cache: false,
			success: function(html){
			$("#del"+id).fadeOut('slow', function(){ $(this).remove();}); 
			$('#'+id).modal('hide');
			$.jGrowl("Your Sent message is Successfully Deleted", { header: 'Data Delete' });
		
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
						$.jGrowl("Complaint Successfully Sent", { header: ' Sent' });
						$('#reply'+id).modal('hide');
						}
						
					});
					return false;
				});
			}); 
			</script>
</div>
<?php include('footer.php'); ?>
        
	
		<?php include('script.php'); ?>
    </body>
</html>
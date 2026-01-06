<style>
	.jGrowl .test{
    background-color: #e83e8c !important;
}
</style>
<div class="span3" id="">
	<div class="row-fluid">

	   <!-- block -->
       <div class="block" style= "margin: 1em -8em ;width: 350px; background-color: white ; border-radius:10px;">
				<div class="navbar navbar-inner block-header" style="color:#f5f5f5 ; background-color: #9d5bd9 ; border-radius:10px;">
					<div id="" class="muted pull-left" style="color:#f5f5f5"><h4><i class="icon-pencil" ></i> Create Message</h4></div>
				</div>
				<div class="block-content collapse in">
					<div class="span12">
					
						<ul class="nav nav-tabs" >
							<li class="active">
								<a href="student_message.php"  style="color: #af22c9 ">For Teacher</a>
							</li>
							<li><a href="student_message_student.php" style="color: #af22c9 ">For Student</a></li>
						</ul>
								<form method="post" id="send_message" class="input-block-level">
										<div class="control-group" class="input-block-level">
											<label>To:</label>
                                          <div class="controls">
                                            <select name="teacher_id" class="input-block-level" style="color: #af22c9 "required>
                                              	<option></option>
											<?php
											$query = mysqli_query($conn,"select * from teacher order by firstname");
											while($row = mysqli_fetch_array($query)){
											
											?>
											
											<option class="input-block-level" value="<?php echo $row['teacher_id']; ?>"><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?> </option>
											
											<?php } ?>
                                            </select>
                                          </div>
                                        </div>
								
							
										<div class="control-group" class="input-block-level">
											<label>Content:</label>
                                          <div class="controls">
											<textarea name="my_message" class="input-block-level"class="my_message" required></textarea>
                                          </div>
                                        </div>
										<div class="control-group">
                                          <div class="controls">
												<button  style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: #e83e8c;
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;" ><i class="icon-envelope-alt"></i> Send </button>

                                          </div>
                                        </div>
                                </form>

			</div>
          </div>

        </div> <!-- /block -->
	</div>
</div>



					
								
								
							
								
								
<script>
			jQuery(document).ready(function(){
			jQuery("#send_message").submit(function(e){
					e.preventDefault();
					var formData = jQuery(this).serialize();
					$.ajax({
						type: "POST",
						url: "send_message_student.php",
						data: formData,
						success: function(html){
						
						$.jGrowl("Message Successfully Sent", { header: 'Message Sent' , theme: 'test' });
						var delay = 2000;
							setTimeout(function(){ window.location = 'student_message.php'  }, delay);  
						
						
						}
						
					});
					return false;
				});
			});
			</script>
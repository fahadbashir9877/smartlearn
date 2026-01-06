<div class="span3" id="">
	<div class="row-fluid">
	
				      <!-- block -->
                        <div class="block" style="margin:10em ;background-color:white; width:400px;border-color:white; border-radius:10px;">
                            <div class="navbar navbar-inner block-header " style="border-radius:10px; background-color:#8261ee">
                                <div id="" class="muted pull-left" style="color:white;"><h4><i class="icon-pencil"></i> Register Complaint</h4></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
									<ul class="nav nav-tabs">
										<li class="active">
											<a href="teacher_message.php" style="color:#80329d;">For Teacher</a>
										</li>
										<!-- <li><a href="teacher_message_teacher.php" style="color:#80329d;">For Student</a></li> -->
									</ul>
									
								


								<form method="post" id="send_message">
									<div class="control-group">
											<label style=" font-weight:700;  ">To:</label>
                                          <div class="controls" >
                                            <select name="teacher_id"  style="width:100%" class="chzn-select" required>
                                             	<option></option>
											<?php
											$query = mysqli_query($conn,"select * from teacher order by firstname");
											while($row = mysqli_fetch_array($query)){
											
											?>
											
											<option value="<?php echo $row['teacher_id']; ?>"><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?> </option>
											
											<?php } ?>
                                            </select>
							
                                          </div>
                                        </div>
										
										<div class="control-group">
											<label style=" font-weight:700;  ">Content:</label>
                                          <div class="controls">
											<textarea name="my_complaint" style="width:100%; height: 100%" class="my_complaint" required style="height: 50px;"></textarea>
                                          </div>
                                        </div>
										<div class="control-group">
                                          <div class="controls">
												<button   style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white"><i class="icon-envelope-alt"></i> Send </button>

                                          </div>
                                        </div>
                                </form>

						
								
							
								
								
										<script>
			jQuery(document).ready(function(){
			jQuery("#send_message").submit(function(e){
					e.preventDefault();
					var formData = jQuery(this).serialize();
					$.ajax({
						type: "POST",
						url: "send_complaint_student.php",
						data: formData,
						success: function(html){
						
						$.jGrowl("Successfully", { header: 'Complaint Registered' });
						var delay = 2000;
							setTimeout(function(){ window.location = 'complaint_sender.php'  }, delay);  
						
						
						}
						
					});
					return false;
				});
			});
			</script>
			
			
								
								
								
								</div>
                            </div>
                        </div>
                        <!-- /block -->
						

	</div>
</div>
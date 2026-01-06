<div class="span3" id="" >
	<div class="row-fluid">
	
				      <!-- block -->
                        <div class="block" style="margin:15em 16em ; width:300px; border-color:white; border-radius:10px; ">
                            <div class="navbar navbar-inner block-header" style="border-radius:10px;">
                                <div id="" class="muted pull-left" style="color:white;"><h4><i class="icon-pencil"  ></i> Create Message</h4></div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
									<ul class="nav nav-tabs">
										<li>
											<a href="teacher_message.php" style="color:#80329d;">For Teacher</a>
										</li>
										<li class="active"><a href="teacher_message_teacher.php" style="color:#80329d;">For Student</a></li>
									</ul>
									
		
								<form method="post" id="send_message_student">
									<div class="control-group">
											<label  style="font-weight:700;" >To:</label>
                                          <div class="controls">
                                            <select name="student_id"  class="chzn-select" required>
                                             	<option></option>
											<?php
											$query = mysqli_query($conn,"select * from teacher_class_student
																  LEFT JOIN student ON student.student_id = teacher_class_student.student_id
											 group by teacher_class_student.student_id order by firstname ASC");
											while($row = mysqli_fetch_array($query)){
											
											?>
											<option value="<?php echo $row['student_id']; ?>"><?php echo $row['firstname']; ?> <?php echo $row['lastname']; ?> </option>
											<?php } ?>
                                            </select>
                                          </div>
                                        </div>
										
										<div class="control-group">
											<label style=" font-weight:700;">Content:</label>
                                          <div class="controls">
											<textarea name="my_message" class="my_message" required style="height: 50px;"></textarea>
                                          </div>
                                        </div>
										<div class="control-group">
                                          <div class="controls">
												<button  style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white"><i class="icon-envelope-alt"></i> Send </button> <!-- button class remove for applying inline css-->

                                          </div>
                                        </div>
                                </form>
						
								
			<script>
			jQuery(document).ready(function(){
			jQuery("#send_message_student").submit(function(e){
					e.preventDefault();
					var formData = jQuery(this).serialize();
					$.ajax({
						type: "POST",
						url: "send_message_teacher_to_student.php",
						data: formData,
						success: function(html){
						
						$.jGrowl("Message Successfully Sended", { header: 'Message Sent' });
						var delay = 2000;
							setTimeout(function(){ window.location = 'teacher_message.php'  }, delay);  
						
						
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
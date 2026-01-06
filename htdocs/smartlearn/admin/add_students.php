<div class="box" style="margin-top:47%; width:110%">
                        <!-- block -->
                        <div class="block" style="background:#dfdffb">
                            <div class="navbar navbar-inner block-header" style="background:white">
                                <div class="muted pull-left">Add Student</div>
                            </div>
                            <div class="block-content collapse in">
                                <div class="span12">
								<form id="add_student" method="post">
								<div class="box">
									<div class="col-lg-8 col-md-6 col-sm-12" style="margin-top:4px">
           								 <div class="contact-form1" >
											<form  id="contact1" method="post">
											<div class="mycontainer " style="position:relative; margin-left:10px; width:320px;">
                        
												<div class="controls">
														<select style="margin-left:7%;width: 90%;padding-left: 30px;
																			padding-bottom: 15px;
																			line-height-step: 10px;
																			height: 60px;
																			border-radius: 25px;
																			margin-bottom: 10px;"   
																			name="class_id" class="" placeholder="Class" required>
															<option></option>
														<?php
														$cys_query = mysqli_query($conn,"select * from class order by class_name");
														while($cys_row = mysqli_fetch_array($cys_query)){
														
														?>
														<option value="<?php echo $cys_row['class_id']; ?>"><?php echo $cys_row['class_name']; ?></option>
														<?php } ?>
														</select>
												</div>
												<input style="margin-left:7%;width: 90%;" name="un" class="input focused" id="focusedInput" type="text" placeholder = "ID Number" required>
												<input style="margin-left:7%;width: 90%;"name="fn" class="input focused" id="focusedInput" type="text" placeholder = "Firstname" required>
												<input  style="margin-left:7%;width: 90%;"name="ln" class="input focused" id="focusedInput" type="text" placeholder = "Lastname" required>
												<button name="save" style="background:#a45ad3; width:70px; border-radius: 60%"><i class="icon-plus-sign icon-large"></i>Add</button>
											</div>
												<!-- <input style="margin-left:7%;width: 90%;" class="input focused" name="firstname" id="focusedInput" type="text" placeholder = "Firstname" required> -->
								        <!-- <div class="control-group"> -->
                                   
                                          
                                        <!-- </div> -->
								
										<!-- <div class="control-group">
                                          <div class="controls">
                                            
                                          </div>
                                        </div>
										
										<div class="control-group">
                                          <div class="controls">
                                            
                                          </div>
                                        </div>
										
										<div class="control-group">
                                          <div class="controls">
                                            
                                          </div>
                                        </div>
								
										
											<div class="control-group">
                                          <div class="controls">
												

                                          </div>
                                        </div> -->
                                </form>
								</div>
        </div>
        <!-- ***** Contact Form End ***** -->
    </div>
								</div>
                            </div>
                        </div>
                        <!-- /block -->
                    </div>
					
			<script>
			jQuery(document).ready(function($){
				$("#add_student").submit(function(e){
					e.preventDefault();
					var _this = $(e.target);
					var formData = $(this).serialize();
					$.ajax({
						type: "POST",
						url: "save_student.php",
						data: formData,
						success: function(html){
							$.jGrowl("Student Successfully  Added", { header: 'Student Added' });
							$('#studentTableDiv').load('student_table.php', function(response){
								$("#studentTableDiv").html(response);
								$('#example').dataTable( {
									"sDom": "<'row'<'span6'l><'span6'f>r>t<'row'<'span6'i><'span6'p>>",
									"sPaginationType": "bootstrap",
									"oLanguage": {
										"sLengthMenu": "_MENU_ records per page"
									}
								} );
								$(_this).find(":input").val('');
								$(_this).find('select option').attr('selected',false);
								$(_this).find('select option:first').attr('selected',true);
							});
						}
					});
				});
			});
			</script>		

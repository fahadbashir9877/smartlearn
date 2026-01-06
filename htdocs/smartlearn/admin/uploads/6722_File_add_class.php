						<!-- block -->
                        <div class="block" style="border-radius:10px;" >
                            <div class="navbar navbar-inner block-header" style="  background-image: linear-gradient(
127deg, #a759d1 0%, #8261ee 91%); border-radius:10px; ">
                                <div id="" class="muted pull-left" style="color:white; "><h4><i class="icon-plus-sign"></i> Add New Class</h4></div>
                            </div>
                            <div class="block-content collapse in" >
                                <div class="span12">
								<form method="post" id="add_class">
										<div class="control-group">
											<label>Class Name:</label>
                                          <div class="controls">
											<input type="hidden" name="session_id" value="<?php echo $session_id; ?>">
                                            <select name="class_id"  class="" required style="    width: 100%; border-radius:40px;
   
 
    display: inline-block;
    border: 2px solid #ccc;
    
    min-height: 60px;
    background: #fff;">
                                             	<option></option>
											<?php
											$query = mysqli_query($conn,"select * from class order by class_name");
											while($row = mysqli_fetch_array($query)){
											
											?>
											<option value="<?php echo $row['class_id']; ?>"><?php echo $row['class_name']; ?></option>
											<?php } ?>
                                            </select>
                                          </div>
                                        </div>
										
										<div class="control-group" >
											<label>Subject:</label>
                                          <div class="controls" >
                                            <select name="subject_id"  class="" required style="    width: 100%; border-radius:40px;
   
 
   display: inline-block;
   border: 2px solid #ccc;
   
   min-height: 60px;
   background: #fff;">
                                             	<option></option>
												 <?php
											$query = mysqli_query($conn,"select * from subject");
											while($row = mysqli_fetch_array($query)){
											
											?>
											<option value="<?php echo $row['subject_id']; ?>"><?php echo $row['subject_code']; ?></option>
											<?php } ?>
                                            </select>
                                          </div>
                                        </div>
										
									 
											<div class="control-group">
                                          <div class="controls">
												<button style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;"name="save" ><i class="icon-save"></i> Save</button>
                                          </div>
                                        </div>
                                </form>
								
            <script>
			jQuery(document).ready(function($){
				$("#add_class").submit(function(e){
					e.preventDefault();
					var _this = $(e.target);
					var formData = $(this).serialize();
					$.ajax({
						type: "POST",
						url: "add_class_action.php",
						data: formData,
						success: function(html){
						if(html=="true")
						{
						$.jGrowl("Class Already Exist", { header: 'Add Class Failed' });
						}else{
							$.jGrowl("Classs Successfully  Added", { header: 'Class Added' });
							var delay = 500;
							setTimeout(function(){ window.location = 'addclass.php'  }, delay);  
						}
						}
					});
				});
			});
			</script>		

								</div>
                            </div>
                        </div>
                        <!-- /block -->
						
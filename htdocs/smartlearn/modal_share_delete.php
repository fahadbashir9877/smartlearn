				<!-- user delete modal -->
					<div id="backup_delete" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-header" style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
					<h3 id="myModalLabel" style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;">Copy File?</h3>
					</div>
					<div class="modal-body">
																					<center>
										<div class="control-group">
                                   		<div class="control-group">
                                          <div class="controls">
										  <p>Move To:</p>
										  					<div class="control-group">
                                          <div class="controls">
                                            <select name="teacher_class_id"  class="" required>
                                             	<option></option>
																		<?php $query = mysqli_query($conn,"select * from teacher_class
										LEFT JOIN class ON class.class_id = teacher_class.class_id
										LEFT JOIN subject ON subject.subject_id = teacher_class.subject_id
										where teacher_id = '$session_id' and school_year = '$school_year' ")or die(mysqli_error());	
										while($row = mysqli_fetch_array($query)){
										$id = $row['teacher_class_id'];
										?>		
									
											<option value="<?php echo $row['teacher_class_id']; ?>">

											<?php echo $row['class_name']; ?> &nbsp;&nbsp;&nbsp;&nbsp; <?php echo $row['subject_code']; ?></option>
									
									<?php } ?>
										
                                            </select>
																	
									
                                          </div>
                                        </div>
										
										  	<button name="share" style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
    background-color: rgb(155, 122, 161);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;"><i class="icon-copy"></i> Share</button>
                                          </div>
                                        </div>
                                        </div>
										
									
										</center>
										

					</div>
					<div class="modal-footer">
					<button class="btn" data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-large"></i> Close</button>
				
					</div>
					</div>
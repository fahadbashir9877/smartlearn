		<!-- Modal -->
<div id="reply<?php echo $id; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-header"  style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h3 id="myModalLabel" style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;" >Reply</h3>
	</div>
		<div class="modal-body">
		<center>

		<div class="control-group">
			<label class="control-label" for="inputEmail">To:</label>
			<div class="controls">
				<input type="hidden" name="sender_id" id="inputEmail" value="<?php echo $sender_id; ?>" readonly>
				<input type="hidden" name="my_name" value="<?php echo $reciever_name; ?>" readonly>
				<input style="    width: 70%; border-radius:40px;
   
 
   display: inline-block;
   border: 2px solid #ccc;
   
   min-height: 40px;
   background: #fff;" type="text" name="name_of_sender"  id="inputEmail" value="<?php echo $sender_name; ?>" readonly>
			</div>
		</div>
		<div class="control-group">
			<label class="control-label" for="inputPassword">Content:</label>
			<div class="controls">
				<textarea name="my_message"></textarea>
			</div>
		</div>
		<div class="control-group">
			<div class="controls">
			<button 
			style="font-size: 13px;
    border-radius: 20px;
    padding: 12px 20px;
	background-image: linear-gradient( 
127deg
, #a759d1 0%, #8261ee 91%);
    text-transform: uppercase;
    color: rgb(100, 9, 93);
    letter-spacing: 0.25px;     transition: all 0.3s ease 0s; border: 0;
    outline: 0; color:white;"
	type="submit" name="reply" id="<?php echo $id; ?>" ><i class="icon-reply"></i> Reply</button>
			</div>
		</div>
 
	</center>
		</div>
	<div class="modal-footer">
		<button class="btn"  data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-large"></i> Close</button>
		
	</div>
</div>
				
				

			
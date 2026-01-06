		<!-- Modal -->
<div id="<?php echo $id; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-header" style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h3 id="myModalLabel" style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;">Delete Assignment</h3>
	</div>
		<div class="modal-body">
		<div class="alert alert-danger"  style="background-color:white;color:black;">
			Are you sure you want to delete this Assignment?
		</div>
		</div>
	<div class="modal-footer">
		<form method="post" action="delete_assignment.php">
		<button class="btn"  data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-large"></i> Close</button>
		<input type="hidden" name="id" value="<?php echo $id; ?>">
		<input type="hidden" name="get_id" value="<?php echo $get_id; ?>">
		<button class="btn btn-danger remove" name="change" style="background:#9d5dd9;"><i class="icon-check icon-large" ></i> Yes</button>
		</form>
	</div>
</div>
				
		<!-- Modal -->
<div id="<?php echo $id; ?>" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-header" style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;">
		<button style="color:white !important" type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h3 id="myModalLabel"  style="background-image: linear-gradient( 
127deg, #a759d1 0%, #8261ee 91%);border-color:white; border-radius:10px;">Remove Student</h3>
	</div>
		<div class="modal-body">
		<div class="alert alert-danger" style="background-color:white;color:black;">
			Are you sure you want to Remove this student on your class?
		</div>
		</div>
	<div class="modal-footer">

		<button class="btn" class="btn"  data-dismiss="modal" aria-hidden="true"><i class="icon-remove icon-large"></i> Close</button>
	
		<button name="remove" style="background:#9d5dd9;" class="btn btn-danger remove"id="<?php echo $id; ?>" ><i class="icon-check icon-large"></i> Yes</button>

	</div>
</div>
				
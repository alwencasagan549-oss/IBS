<?php
require_once('./../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT d.*,c.name as `category` from `accessories_damage_list` d inner join `accessory_list` a on d.accessory_id = a.id inner join category_list c on a.category_id = c.id where d.id = '{$_GET['id']}' and c.`delete_flag` = 0 and a.`delete_flag` = 0 ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
	<form action="" id="damage-form">
		<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="accessory_id" class="control-label">Accessory</label>
			<select name="accessory_id" id="accessory_id" class="form-control form-control-sm rounded-0" required="required">
				<option value="" <?= !isset($accessory_id) ? 'selected' : '' ?>></option>
				<?php 
				$accessory = $conn->query("SELECT a.*, c.name as category FROM `accessory_list` a inner join `category_list` c on a.category_id = c.id where a.delete_flag = 0 and c.delete_flag = 0 and c.`status` = 1 order by `batch` asc");
				while($row = $accessory->fetch_assoc()):
				?>
				<option value="<?= $row['id'] ?>" data-available="<?= $row['available'] ?>" <?= isset($accessory_id) && $accessory_id == $row['id'] ? 'selected' : '' ?>><?= $row["category"] . " | " . $row['batch'] ?></option>
				<?php endwhile; ?>
			</select>
			<small class="form-text text-muted" id="available-info">Available: <span id="available-count">-</span></small>
		</div>
		<div class="form-group">
			<label for="quantity" class="control-label">Quantity Damaged</label>
			<input type="number" name="quantity" id="quantity" class="form-control form-control-sm rounded-0" min="1" value="<?php echo isset($quantity) ? $quantity : 1; ?>" required="required">
		</div>
		<div class="form-group">
			<label for="description" class="control-label">Issue</label>
			<textarea rows="3" name="description" id="description" class="form-control form-control-sm rounded-0" required><?php echo isset($description) ? $description : ''; ?></textarea>
		</div>
		<div class="form-group">
			<label for="status" class="control-label">Status</label>
			<select name="status" id="status" class="form-control form-control-sm rounded-0" required="required">
				<option value="0" <?= isset($status) && $status == 0 ? 'selected' : '' ?>>Unfixed</option>
				<option value="1" <?= isset($status) && $status == 1 ? 'selected' : '' ?>>Fixed</option>
			</select>
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		$('#uni_modal').on('shown.bs.modal',function(){
			$('#accessory_id').select2({
				placeholder:"Please select accessory here",
				width:'100%',
				dropdownParent:$('#uni_modal'),
				containerCssClass:'form-control form-control-sm rounded-0'
			});
			
			// Show available quantity when accessory is selected
			updateAvailableInfo();
			
			$('#accessory_id').on('change', function(){
				updateAvailableInfo();
			});
		});
		
		function updateAvailableInfo(){
			var selectedOption = $('#accessory_id option:selected');
			var available = selectedOption.data('available');
			if(available !== undefined){
				$('#available-count').text(available);
				$('#quantity').attr('max', available);
			} else {
				$('#available-count').text('-');
				$('#quantity').removeAttr('max');
			}
		}
		
		$('#damage-form').submit(function(e){
			e.preventDefault();
			
			// Validate quantity doesn't exceed available
			var available = parseInt($('#accessory_id option:selected').data('available'));
			var quantity = parseInt($('#quantity').val());
			
			if(available !== undefined && quantity > available){
				alert_toast("Quantity damaged (" + quantity + ") cannot exceed available quantity (" + available + ")",'error');
				return false;
			}
			
			start_loader();
			$.ajax({
				url:_base_url_+'classes/AccessoriesDamage.php?f=save_damage',
				data: new FormData($(this)[0]),
				cache: false,
			    contentType: false,
			    processData: false,
			    method: 'POST',
			    type: 'POST',
			    dataType: 'json',
				error:err=>{
					console.log(err);
					alert_toast("An error occured",'error');
					end_loader();
				},
				success:function(resp){
					if(resp.status == 'success'){
						alert_toast("Accessories Damage data successfully saved",'success');
						$('#uni_modal').modal('hide');
						location.reload();
					}else if(resp.status == 'failed' && !!resp.msg){
						alert_toast(resp.msg,'error');
					}else{
						console.log(resp);
						alert_toast("An error occured",'error');
						end_loader();
					}
				}
			});
		});
	})
</script>

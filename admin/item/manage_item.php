<?php
require_once('./../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT i.*, c.name as `category` from `item_list` i inner join category_list c on i.category_id = c.id where i.id = '{$_GET['id']}' and c.`delete_flag` = 0 and i.`delete_flag` = 0 ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
	<form action="" id="item-form">
		<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
		<div class="form-group">
			<label for="category_id" class="control-label">Category</label>
			<select name="category_id" id="category_id" class="form-control form-control-sm rounded-0" required="required">
				<option value="" <?= !isset($category_id) ? 'selected' : '' ?>></option>
				<?php 
				$category = $conn->query("SELECT * FROM `category_list` where delete_flag = 0 and `status` = 1 order by `name` asc");
				while($row = $category->fetch_assoc()):
				?>
				<option value="<?= $row['id'] ?>" <?= isset($category_id) && $category_id == $row['id'] ? 'selected' : '' ?>><?= $row['name'] ?></option>
				<?php endwhile; ?>
			</select>
		</div>
		<div class="form-group">
			<label for="LabID" class="control-label">LabID</label>
			<input type="text" name="LabID" id="LabID" class="form-control form-control-sm rounded-0" value="<?php echo isset($LabID) ? $LabID : ''; ?>"  required/>
		</div>
		<div class="form-group">
			<label for="batch" class="control-label">Batch</label>
			<textarea rows="3" name="batch" id="batch" class="form-control form-control-sm rounded-0" required><?php echo isset($batch) ? $batch : ''; ?></textarea>
		</div>
		<div class="form-group">
			<label for="dcp_package" class="control-label">DCP Package</label>
			<input type="text" name="dcp_package" id="dcp_package" class="form-control form-control-sm rounded-0" value="<?php echo isset($dcp_package) ? $dcp_package : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="acquisition_cost" class="control-label">Acquisition Cost</label>
			<input type="number" step="any" name="acquisition_cost" id="acquisition_cost" class="form-control form-control-sm rounded-0" value="<?php echo isset($acquisition_cost) ? $acquisition_cost : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="acquisition_date" class="control-label">Acquisition Date</label>
			<input type="date" name="acquisition_date" id="acquisition_date" class="form-control form-control-sm rounded-0" value="<?php echo isset($acquisition_date) ? $acquisition_date : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="mode_of_acquisition" class="control-label">Mode of Acquisition</label>
			<select name="mode_of_acquisition" id="mode_of_acquisition" class="form-control form-control-sm rounded-0">
				<option value="" <?= !isset($mode_of_acquisition) ? 'selected' : '' ?>></option>
				<option value="Deped Purchase" <?= isset($mode_of_acquisition) && $mode_of_acquisition == 'Deped Purchase' ? 'selected' : '' ?>>Deped Purchase</option>
				<option value="Donation" <?= isset($mode_of_acquisition) && $mode_of_acquisition == 'Donation' ? 'selected' : '' ?>>Donation</option>
				<option value="Grant" <?= isset($mode_of_acquisition) && $mode_of_acquisition == 'Grant' ? 'selected' : '' ?>>Grant</option>
			</select>
		</div>
		<div class="form-group">
			<label for="source_of_acquisition" class="control-label">Source of Acquisition</label>
			<select name="source_of_acquisition" id="source_of_acquisition" class="form-control form-control-sm rounded-0">
				<option value="" <?= !isset($source_of_acquisition) ? 'selected' : '' ?>></option>
				<option value="Central office" <?= isset($source_of_acquisition) && $source_of_acquisition == 'Central office' ? 'selected' : '' ?>>Central office</option>
				<option value="Regional Office" <?= isset($source_of_acquisition) && $source_of_acquisition == 'Regional Office' ? 'selected' : '' ?>>Regional Office</option>
				<option value="School Division Office" <?= isset($source_of_acquisition) && $source_of_acquisition == 'School Division Office' ? 'selected' : '' ?>>School Division Office</option>
				<option value="School" <?= isset($source_of_acquisition) && $source_of_acquisition == 'School' ? 'selected' : '' ?>>School</option>
				<option value="Local Government Unit (LGUI)" <?= isset($source_of_acquisition) && $source_of_acquisition == 'Local Government Unit (LGUI)' ? 'selected' : '' ?>>Local Government Unit (LGUI)</option>
				<option value="Private Corporation" <?= isset($source_of_acquisition) && $source_of_acquisition == 'Private Corporation' ? 'selected' : '' ?>>Private Corporation</option>
				<option value="non-Government Organization (NGO)" <?= isset($source_of_acquisition) && $source_of_acquisition == 'non-Government Organization (NGO)' ? 'selected' : '' ?>>non-Government Organization (NGO)</option>
				<option value="DICT" <?= isset($source_of_acquisition) && $source_of_acquisition == 'DICT' ? 'selected' : '' ?>>DICT</option>
			</select>
		</div>
		<div class="form-group">
			<label for="supporting_document" class="control-label">Supporting Document</label>
			<select name="supporting_document" id="supporting_document" class="form-control form-control-sm rounded-0">
				<option value="" <?= !isset($supporting_document) ? 'selected' : '' ?>></option>
				<option value="sale invoice (SI)" <?= isset($supporting_document) && $supporting_document == 'sale invoice (SI)' ? 'selected' : '' ?>>sale invoice (SI)</option>
				<option value="Official Receipt (OR)" <?= isset($supporting_document) && $supporting_document == 'Official Receipt (OR)' ? 'selected' : '' ?>>Official Receipt (OR)</option>
				<option value="Delivery Receipt (DR)" <?= isset($supporting_document) && $supporting_document == 'Delivery Receipt (DR)' ? 'selected' : '' ?>>Delivery Receipt (DR)</option>
				<option value="Inspection Acceptance Report(IAR)" <?= isset($supporting_document) && $supporting_document == 'Inspection Acceptance Report(IAR)' ? 'selected' : '' ?>>Inspection Acceptance Report(IAR)</option>
				<option value="Report of Receipt and Stock position(RRSP)" <?= isset($supporting_document) && $supporting_document == 'Report of Receipt and Stock position(RRSP)' ? 'selected' : '' ?>>Report of Receipt and Stock position(RRSP)</option>
				<option value="Property Acknowledgement Receipt (PAR)" <?= isset($supporting_document) && $supporting_document == 'Property Acknowledgement Receipt (PAR)' ? 'selected' : '' ?>>Property Acknowledgement Receipt (PAR)</option>
				<option value="Inventory Custodian Slip (ICS)" <?= isset($supporting_document) && $supporting_document == 'Inventory Custodian Slip (ICS)' ? 'selected' : '' ?>>Inventory Custodian Slip (ICS)</option>
				<option value="Return and Receipt of property Equipment(RRPE)" <?= isset($supporting_document) && $supporting_document == 'Return and Receipt of property Equipment(RRPE)' ? 'selected' : '' ?>>Return and Receipt of property Equipment(RRPE)</option>
				<option value="Waste Material Report(WMR)" <?= isset($supporting_document) && $supporting_document == 'Waste Material Report(WMR)' ? 'selected' : '' ?>>Waste Material Report(WMR)</option>
			</select>
		</div>
		<div class="form-group">
			<label for="si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp" class="control-label" title="SI/OR/DR/IAR/ICS/RRSP/PAR/RRPE/WMR/RRSP" style="cursor:help;">SI/OR/DR...</label>
			<input type="text" name="si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp" id="si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp" class="form-control form-control-sm rounded-0" value="<?php echo isset($si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp) ? $si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="supplier_distributor" class="control-label">Supplier/Distributor</label>
			<input type="text" name="supplier_distributor" id="supplier_distributor" class="form-control form-control-sm rounded-0" value="<?php echo isset($supplier_distributor) ? $supplier_distributor : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="equipment_location" class="control-label">Equipment Location</label>
			<input type="text" name="equipment_location" id="equipment_location" class="form-control form-control-sm rounded-0" value="<?php echo isset($equipment_location) ? $equipment_location : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="accountability" class="control-label">Accountability</label>
			<select name="accountability" id="accountability" class="form-control form-control-sm rounded-0">
				<option value="" <?= !isset($accountability) ? 'selected' : '' ?>></option>
				<option value="Normal" <?= isset($accountability) && $accountability == 'Normal' ? 'selected' : '' ?>>Normal</option>
				<option value="Transferred" <?= isset($accountability) && $accountability == 'Transferred' ? 'selected' : '' ?>>Transferred</option>
				<option value="Stolen" <?= isset($accountability) && $accountability == 'Stolen' ? 'selected' : '' ?>>Stolen</option>
				<option value="Lost" <?= isset($accountability) && $accountability == 'Lost' ? 'selected' : '' ?>>Lost</option>
				<option value="Damage Due to Calamity" <?= isset($accountability) && $accountability == 'Damage Due to Calamity' ? 'selected' : '' ?>>Damage Due to Calamity</option>
				<option value="For Disposal" <?= isset($accountability) && $accountability == 'For Disposal' ? 'selected' : '' ?>>For Disposal</option>
				<option value="Donated" <?= isset($accountability) && $accountability == 'Donated' ? 'selected' : '' ?>>Donated</option>
			</select>
		</div>
				<div class="form-group">
			<label for="brand" class="control-label">Brand</label>
			<input type="text" name="brand" id="brand" class="form-control form-control-sm rounded-0" value="<?php echo isset($brand) ? $brand : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="model" class="control-label">Model</label>
			<input type="text" name="model" id="model" class="form-control form-control-sm rounded-0" value="<?php echo isset($model) ? $model : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="supplier_name" class="control-label">Supplier</label>
			<input type="text" name="supplier_name" id="supplier_name" class="form-control form-control-sm rounded-0" value="<?php echo isset($supplier_name) ? $supplier_name : ''; ?>" />
		</div>
		<div class="form-group">
			<label for="serial_id" class="control-label">Serial ID</label>
			<input type="text" name="serial_id" id="serial_id" class="form-control form-control-sm rounded-0" value="<?php echo isset($serial_id) ? $serial_id : ''; ?>" required/>
			<small id="serial_error" class="text-danger" style="display:none;"></small>
		</div>
		<div class="form-group">
			<label for="property_number" class="control-label">Property Number</label>
			<input type="text" name="property_number" id="property_number" class="form-control form-control-sm rounded-0" value="<?php echo isset($property_number) ? $property_number : ''; ?>" />
		</div>


		<div class="form-group">
			<label for="status" class="control-label">Status</label>
			<select name="status" id="status" class="form-control form-control-sm rounded-0" required="required">
				<option value="1" <?= isset($status) && $status == 1 ? 'selected' : '' ?>>Working</option>
				<option value="0" <?= isset($status) && $status == 0 ? 'selected' : '' ?>>Not Working</option>
			</select>
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		$('#uni_modal').on('shown.bs.modal',function(){
			$('#category_id').select2({
				placeholder:"Please select category here",
				width:'100%',
				dropdownParent:$('#uni_modal'),
				containerCssClass:'form-control form-control-sm rounded-0'
			})
		})
		// Serial ID uniqueness check removed - users can now input custom serial IDs
		$('#item-form').submit(function(e){
			e.preventDefault();
            var _this = $(this)
			 $('.err-msg').remove();
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=save_item",
				data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                dataType: 'json',
				error:err=>{
					console.log(err)
					alert_toast("An error occured",'error');
					end_loader();
				},
				success:function(resp){
					if(typeof resp =='object' && resp.status == 'success'){
						// location.reload()
						alert_toast(resp.msg, 'success')
						uni_modal("<i class='fa fa-th-list'></i> Item Details ","item/view_item.php?id="+resp.cid)
						$('#uni_modal').on('hide.bs.modal', function(){
							location.reload()
						})
					}else if(resp.status == 'failed' && !!resp.msg){
                        var el = $('<div>')
                            el.addClass("alert alert-danger err-msg").text(resp.msg)
                            _this.prepend(el)
                            el.show('slow')
                            $("html, body").scrollTop(0);
                            end_loader()
                    }else{
						alert_toast("An error occured",'error');
						end_loader();
                        console.log(resp)
					}
				}
			})
		})

	})
</script>
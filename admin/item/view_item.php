<?php
require_once(__DIR__.'/../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
	$qry = $conn->query("SELECT i.*, c.name as `category`, c.image_path from `item_list` i inner join category_list c on i.category_id = c.id where i.id = '{$_GET['id']}' and c.`delete_flag` = 0 and i.`delete_flag` = 0 ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }else{
		echo '<script>alert("Item ID is not valid."); location.replace("./?page=item")</script>';
	}
}else{
	echo '<script>alert("Item ID is Required."); location.replace("./?page=item")</script>';
}
?>
<style>
	#uni_modal .modal-footer{
		display:none;
	}
	#cimg{
		width: 150px;
		height: 150px;
		object-fit: scale-down;
		object-position: center center;
	}
</style>
<div class="container-fluid">
	<div class="d-flex w-100 justify-content-center">
		<img src="<?= validate_image($image_path ?? $_settings->info('logo')) ?>" alt="<?= $name ?? '' ?>" id="cimg">
	</div>
	<dl>
		<dt class="text-muted">Category</dt>
		<dd class="pl-4"><?= isset($category) ? $category : "" ?></dd>
		<dt class="text-muted">LabID</dt>
		<dd class="pl-4"><?= isset($LabID) ? $LabID : "" ?></dd>
		<dt class="text-muted">Batch</dt>
		<dd class="pl-4"><?= isset($batch) ? $batch : "" ?></dd>
		<dt class="text-muted">DCP Package</dt>
		<dd class="pl-4"><?= isset($dcp_package) ? $dcp_package : "" ?></dd>
		<dt class="text-muted">Acquisition Cost</dt>
		<dd class="pl-4"><?= isset($acquisition_cost) ? $acquisition_cost : "" ?></dd>
		<dt class="text-muted">Acquisition Date</dt>
		<dd class="pl-4"><?= isset($acquisition_date) ? $acquisition_date : "" ?></dd>
		<dt class="text-muted">Mode of Acquisition</dt>
		<dd class="pl-4"><?= isset($mode_of_acquisition) ? $mode_of_acquisition : "" ?></dd>
		<dt class="text-muted">Source of Acquisition</dt>
		<dd class="pl-4"><?= isset($source_of_acquisition) ? $source_of_acquisition : "" ?></dd>
		<dt class="text-muted">Supporting Document</dt>
		<dd class="pl-4"><?= isset($supporting_document) ? $supporting_document : "" ?></dd>
		<dt class="text-muted" title="SI/OR/DR/IAR/ICS/RRSP/PAR/RRPE/WMR/RRSP" style="cursor:help;">SI/OR/DR...</dt>
		<dd class="pl-4"><?= isset($si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp) ? $si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp : "" ?></dd>
		<dt class="text-muted">Supplier/Distributor</dt>
		<dd class="pl-4"><?= isset($supplier_distributor) ? $supplier_distributor : "" ?></dd>
		<dt class="text-muted">Equipment Location</dt>
		<dd class="pl-4"><?= isset($equipment_location) ? $equipment_location : "" ?></dd>
		<dt class="text-muted">Accountability</dt>
		<dd class="pl-4"><?= isset($accountability) ? $accountability : "" ?></dd>
				<dt class="text-muted">Brand</dt>
		<dd class="pl-4"><?= isset($brand) ? $brand : "" ?></dd>
		<dt class="text-muted">Model</dt>
		<dd class="pl-4"><?= isset($model) ? $model : "" ?></dd>
		<dt class="text-muted">Supplier</dt>
		<dd class="pl-4"><?= isset($supplier_name) ? $supplier_name : "" ?></dd>
		<dt class="text-muted">Serial ID</dt>
		<dd class="pl-4"><?= isset($serial_id) ? $serial_id : "" ?></dd>
		<dt class="text-muted">Property Number</dt>
		<dd class="pl-4"><?= isset($property_number) ? $property_number : "" ?></dd>

		<dt class="text-muted">Status</dt>
		<dd class="pl-4">
			<?php if($status == 1): ?>
				<span class="badge badge-success px-3 rounded-pill">Working</span>
			<?php else: ?>
				<span class="badge badge-danger px-3 rounded-pill">Not Working</span>
			<?php endif; ?>
		</dd>
	</dl>
</div>
<hr class="mx-n3">
<div class="text-right pt-1">
	<button class="btn btn-sm btn-flat btn-light bg-gradient-light border" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
</div>

<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>
<style>
	.item-img{
		width:3em;
		height:3em;
		object-fit:cover;
		object-position:center center;
	}
</style>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">List of Items</h3>
		<div class="card-tools">
			<a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span>  Create New</a>
		</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-hover table-striped table-bordered" id="list">

				<thead>
					<tr>
						<th>#</th>
						<th>Category</th>
						<th>LabID</th>
						<th>Batch</th>
						<th>DCP Package</th>
						<th>Acquisition Cost</th>
						<th>Acquisition Date</th>
						<th>Mode of Acquisition</th>
						<th>Source of Acquisition</th>
						<th>Supporting Document</th>
						<th title="SI/OR/DR/IAR/ICS/RRSP/PAR/RRPE/WMR/RRSP" style="cursor:help;">SI/OR/DR...</th>
						<th>Supplier/Distributor</th>
						<th>Equipment Location</th>
						<th>Accountability</th>
						<th>Brand</th>
						<th>Model</th>
						<th>Supplier</th>
						<th>Serial ID</th>
						<th>Property Number</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$i = 1;
						$qry = $conn->query("SELECT i.*,c.name as `category` from `item_list` i inner join category_list c on i.category_id = c.id where c.delete_flag = 0 and i.delete_flag = 0 and i.category_id NOT IN (SELECT category_id FROM accessory_list WHERE delete_flag = 0) order by i.`LabID` asc ");
						while($row = $qry->fetch_assoc()):
					?>
						<tr>
						<td class="px-1 py-2 text-center"><?php echo $i++; ?></td>
						<td class="px-1 py-2"><?= $row['category'] ?></td>
							<td class="px-1 py-2"><?= $row['LabID'] ?></td>
							<td class="px-1 py-2"><?= $row['batch'] ?></td>
							<td class="px-1 py-2"><?= $row['dcp_package'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['acquisition_cost'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['acquisition_date'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['mode_of_acquisition'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['source_of_acquisition'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['supporting_document'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['si_or_dr_iar_ics_rrsp_par_rrpe_wmr_rrsp'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['supplier_distributor'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['equipment_location'] ?? '' ?></td>
							<td class="px-1 py-2"><?= $row['accountability'] ?? '' ?></td>
						<td class="px-1 py-2"><?= $row['brand'] ?? '' ?></td>
						<td class="px-1 py-2"><?= $row['model'] ?? '' ?></td>
						<td class="px-1 py-2"><?= $row['supplier_name'] ?? '' ?></td>
						<td class="px-1 py-2"><?= $row['serial_id'] ?? '' ?></td>
						<td class="px-1 py-2"><?= $row['property_number'] ?? '' ?></td>
						<td class="px-1 py-2 text-center">
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge badge-success px-3 rounded-pill">Working</span>
                                <?php else: ?>
                                    <span class="badge badge-danger px-3 rounded-pill">Not Working</span>
                                <?php endif; ?>
                            </td>
							<td align="center">
								 <button type="button" class="btn btn-flat p-1 btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
				                  		Action
				                    <span class="sr-only">Toggle Dropdown</span>
				                  </button>
				                  <div class="dropdown-menu" role="menu">
				                    <a class="dropdown-item view-data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-eye text-dark"></span> View</a>
				                    <div class="dropdown-divider"></div>
				                    <a class="dropdown-item edit-data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-edit text-primary"></span> Edit</a>
				                    <div class="dropdown-divider"></div>


				                    <div class="dropdown-divider"></div>
				                    <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Delete</a>
				                    <div class="dropdown-divider"></div>

				                  </div>
							</td>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('.table').on('click', '.delete_data', function(){
			_conf("Are you sure to delete this Item permanently?","delete_item",[$(this).attr('data-id')])
		})
		$('#create_new').click(function(){
			uni_modal("<i class='far fa-plus-square'></i> Add New Item ","item/manage_item.php")
		})
		$('.table').on('click', '.edit-data', function(){
			uni_modal("<i class='fa fa-edit'></i> Add New Item ","item/manage_item.php?id="+$(this).attr('data-id'))
		})
		$('.table').on('click', '.view-data', function(){
			uni_modal("<i class='fa fa-th-list'></i> Item Details ","item/view_item.php?id="+$(this).attr('data-id'))
		})



						$('.table').dataTable({
			scrollX: true,
			columnDefs: [
					{ orderable: false, targets: [20] }
			],
			order:[0,'asc']
		});
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	})
	function delete_item($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_item",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}



</script>

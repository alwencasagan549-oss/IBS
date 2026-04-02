<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>
<style>
	.damage-img{
		width:3em;
		height:3em;
		object-fit:cover;
		object-position:center center;
	}
</style>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">List of Accessories Damages</h3>
		<div class="card-tools">
			<a href="javascript:void(0)" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span>  Create New</a>
		</div>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-hover table-striped table-bordered" id="list">
				<colgroup>
					<col width="15%">
					<col width="15%">
					<col width="15%">
					<col width="25%">
					<col width="10%">
					<col width="20%">
				</colgroup>
				<thead>
					<tr>
						<th>Category</th>
						<th>Batch</th>
						<th>Quantity</th>
						<th>Issue</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$qry = $conn->query("SELECT d.*,c.name as `category`, a.batch as accessory_name from `accessories_damage_list` d inner join `accessory_list` a on d.accessory_id = a.id inner join category_list c on a.category_id = c.id where c.delete_flag = 0 and d.delete_flag = 0 order by a.batch asc ");
						while($row = $qry->fetch_assoc()):
					?>
						<tr>
							<td class="px-1 py-2"><?= $row['category'] ?></td>
							<td class="px-1 py-2"><?= $row['accessory_name'] ?></td>
							<td class="px-1 py-2 text-center"><?= isset($row['quantity']) ? $row['quantity'] : 1 ?></td>
							<td class="px-1 py-2"><?= $row['description'] ?></td>
							<td class="px-1 py-2 text-center">
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge badge-success px-3 rounded-pill">Fixed</span>
                                <?php else: ?>
                                    <span class="badge badge-danger px-3 rounded-pill">Unfixed</span>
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
				                    <?php if($row['status'] == 0): ?>
				                    <a class="dropdown-item fix-data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-wrench text-success"></span> Fix</a>
				                    <div class="dropdown-divider"></div>
				                    <?php endif; ?>
				                    <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Delete</a>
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
		$('#list').dataTable({
			columnDefs: [
				{
					targets: [4],
					orderable: false
				}
			]
		})
		$('#create_new').click(function(){
			uni_modal("Add New Accessories Damage","accessories_damage/manage_accessory_damage.php","mid-large")
		})
		$('.view-data').click(function(){
			uni_modal("Accessories Damage Details","accessories_damage/view_accessory_damage.php?id="+$(this).attr('data-id'),"mid-large")
		})
		$('.edit-data').click(function(){
			uni_modal("Update Accessories Damage","accessories_damage/manage_accessory_damage.php?id="+$(this).attr('data-id'),"mid-large")
		})
		$('.fix-data').click(function(){
			_conf("Are you sure to mark this damage as fixed?","fix_damage",[$(this).attr('data-id')])
		})
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this accessories damage permanently?","delete_damage",[$(this).attr('data-id')])
		})
	})
	function fix_damage($id){
		start_loader()
		$.ajax({
			url:_base_url_+'classes/AccessoriesDamage.php?f=fix_damage',
			method:'POST',
			data:{id:$id},
			dataType:'json',
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error')
				end_loader()
			},
			success:function(resp){
				if(resp.status == 'success'){
					location.reload()
				}else{
					alert_toast(resp.msg,'error')
					end_loader()
				}
			}
		})
	}
	function delete_damage($id){
		start_loader()
		$.ajax({
			url:_base_url_+'classes/AccessoriesDamage.php?f=delete_damage',
			method:'POST',
			data:{id:$id},
			dataType:'json',
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error')
				end_loader()
			},
			success:function(resp){
				if(resp.status == 'success'){
					location.reload()
				}else{
					alert_toast(resp.msg,'error')
					end_loader()
				}
			}
		})
	}
</script>

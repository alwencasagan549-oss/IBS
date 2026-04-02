<?php
require_once('./../../config.php');
$qry = $conn->query("SELECT d.*,c.name as `category`, a.batch as accessory_name from `accessories_damage_list` d inner join `accessory_list` a on d.accessory_id = a.id inner join category_list c on a.category_id = c.id where d.id = '{$_GET['id']}' and c.delete_flag = 0 and a.delete_flag = 0 ");
if($qry->num_rows > 0){
    foreach($qry->fetch_assoc() as $k => $v){
        $$k=$v;
    }
}
?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-6">
			<p><b>Category:</b> <?= $category ?></p>
			<p><b>Batch:</b> <?= $accessory_name ?></p>
			<p><b>Quantity Damaged:</b> <?= isset($quantity) ? $quantity : 1 ?></p>
			<p><b>Issue:</b> <?= $description ?></p>
			<p><b>Status:</b> 
				<?php if($status == 1): ?>
					<span class="badge badge-success px-3 rounded-pill">Fixed</span>
				<?php else: ?>
					<span class="badge badge-danger px-3 rounded-pill">Unfixed</span>
				<?php endif; ?>
			</p>
		</div>
		<div class="col-md-6">
			<p><b>Date Created:</b> <?= date("M d, Y", strtotime($date_created)) ?></p>
			<p><b>Last Updated:</b> <?= date("M d, Y", strtotime($date_updated)) ?></p>
		</div>
	</div>
</div>

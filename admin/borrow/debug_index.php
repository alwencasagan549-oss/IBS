<?php 
require_once('../../config.php');
?>

<style>
	.borrow-img{
		width:3em;
		height:3em;
		object-fit:cover;
		object-position:center center;
	}
</style>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Debug: List of Borrowing Records</h3>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<table class="table table-hover table-striped table-bordered" id="list">
				<colgroup>
					<col width="10%">
					<col width="15%">
					<col width="15%">
					<col width="15%">
					<col width="15%">
					<col width="10%">
					<col width="20%">
				</colgroup>
				<thead>
					<tr>
						<th>ID</th>
						<th>Borrower Name</th>
						<th>Borrowed Date</th>
						<th>Returned Date</th>
						<th>Status</th>
						<th>Debug Info</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$i = 1;
						$qry = $conn->query("SELECT * from `record_list` where delete_flag = 0 and `type` = 1 order by abs(unix_timestamp(`created_at`)) asc ");
						while($row = $qry->fetch_assoc()):
							$meta_sql = "SELECT * FROM `record_meta` where record_id = '{$row['id']}'";
							$meta_qry = $conn->query($meta_sql);
							$meta = array_column($meta_qry->fetch_all(MYSQLI_ASSOC), 'meta_value', 'meta_name');
							
							// Debug: Show raw meta data
							echo "<tr><td colspan='6'><strong>Record ID: {$row['id']} - Raw Meta Data:</strong><pre>";
							print_r($meta);
							echo "</pre></td></tr>";
					?>
						<tr>
							<td class="px-2 py-1"><?= $row['id'] ?></td>
							<td class="px-2 py-1"><?= $meta['borrower_name'] ?? "---" ?></td>
							<td class="px-2 py-1"><?= $meta['borrowed_date'] ?? "---" ?></td>
							<td class="px-2 py-1">
								<?php 
									echo $meta['returned_date'] ?? "---"; 
									echo " (isset: " . (isset($meta['returned_date']) ? 'true' : 'false') . ")";
									echo " (empty: " . (empty($meta['returned_date']) ? 'true' : 'false') . ")";
								?>
							</td>
							<td class="text-center">
								<?php if(isset($meta['returned_date']) && !empty($meta['returned_date'])): ?>
									<span class="badge badge-primary px-3 rounded-pill">Returned</span>
								<?php else: ?>
									<span class="badge badge-info px-3 rounded-pill">Borrowed</span>
								<?php endif; ?>
                            </td>
							<td class="px-2 py-1">
								<?php 
									echo "returned_date exists: " . (array_key_exists('returned_date', $meta) ? 'YES' : 'NO') . "<br>";
									echo "returned_date value: '" . ($meta['returned_date'] ?? 'NOT_SET') . "'<br>";
									echo "returned_date length: " . strlen($meta['returned_date'] ?? '') . "<br>";
								?>
							</td>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

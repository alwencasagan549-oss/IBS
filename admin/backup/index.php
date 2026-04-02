<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>
<div class="card card-outline rounded-0 card-navy">
	<div class="card-header">
		<h3 class="card-title">Database Backup</h3>
	</div>
	<div class="card-body">
        <div class="container-fluid">
			<div class="row">
				<div class="col-md-6">
					<div class="callout callout-info">
						<h5><i class="fas fa-info"></i> Backup Information</h5>
						<p>Create a backup of your entire database. The backup will include all tables, data, stored procedures, and triggers.</p>
						<p><strong>Database:</strong> <?php echo DB_NAME ?></p>
						<p><strong>Backup Location:</strong> /backups/ folder</p>
					</div>
					<button class="btn btn-primary btn-flat" id="backup_btn">
						<i class="fas fa-download"></i> Create Database Backup
					</button>
				</div>
				<div class="col-md-6">
					<div id="backup_status" class="alert" style="display: none;"></div>
					<div id="backup_info" style="display: none;">
						<h5>Backup Details:</h5>
						<p><strong>Filename:</strong> <span id="backup_filename"></span></p>
						<p><strong>File Size:</strong> <span id="backup_filesize"></span></p>
						<p><strong>Created:</strong> <span id="backup_created"></span></p>
					</div>
				</div>
			</div>
			
			<hr>
			
			<h5>Recent Backups</h5>
			<div class="table-responsive">
				<table class="table table-hover table-striped table-bordered" id="backup_list">
					<thead>
						<tr>
							<th>Filename</th>
							<th>Size</th>
							<th>Date Created</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$backup_dir = __DIR__ . '/../../backups';
						if (is_dir($backup_dir)) {
							$files = scandir($backup_dir);
							$backup_files = array_filter($files, function($file) use ($backup_dir) {
								return $file != '.' && $file != '..' && pathinfo($file, PATHINFO_EXTENSION) == 'sql' && is_file($backup_dir . '/' . $file);
							});
							rsort($backup_files); // Show newest first
							
							foreach ($backup_files as $file) {
								$filepath = $backup_dir . '/' . $file;
								$filesize = filesize($filepath);
								$filedate = date('Y-m-d H:i:s', filemtime($filepath));
								echo '<tr>';
								echo '<td>' . htmlspecialchars($file) . '</td>';
								echo '<td>' . number_format($filesize / 1024, 2) . ' KB</td>';
								echo '<td>' . $filedate . '</td>';
								echo '<td>';
								echo '<a href="' . base_url . 'admin/backup/download.php?file=' . urlencode($file) . '&t=' . time() . '" class="btn btn-sm btn-primary" download><i class="fas fa-download"></i> Download</a> ';
								echo '<button class="btn btn-sm btn-danger delete_backup" data-file="' . htmlspecialchars($file) . '"><i class="fas fa-trash"></i> Delete</button>';
								echo '</td>';
								echo '</tr>';
							}
						}
						?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
$(document).ready(function(){
	$('#backup_btn').click(function(){
		var btn = $(this);
		btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating Backup...');
		
		$('#backup_status').removeClass('alert-success alert-danger').addClass('alert-info').html('Creating database backup...').show();
		
		$.ajax({
			url: _base_url_ + 'classes/Master.php?f=backup_database',
			method: 'POST',
			dataType: 'json',
			error: function(err){
				console.log(err);
				$('#backup_status').removeClass('alert-info').addClass('alert-danger').html('Error creating backup: ' + err.responseText).show();
				btn.prop('disabled', false).html('<i class="fas fa-download"></i> Create Database Backup');
			},
			success: function(resp){
				btn.prop('disabled', false).html('<i class="fas fa-download"></i> Create Database Backup');
				
				if(resp.status == 'success'){
					$('#backup_status').removeClass('alert-info').addClass('alert-success').html(resp.message).show();
					$('#backup_filename').text(resp.filename);
					$('#backup_filesize').text((resp.filesize / 1024).toFixed(2) + ' KB');
					$('#backup_created').text(new Date().toLocaleString());
					$('#backup_info').show();
					
					// Refresh the backup list after 2 seconds
					setTimeout(function(){
						location.reload();
					}, 2000);
				} else {
					$('#backup_status').removeClass('alert-info').addClass('alert-danger').html('Error: ' + resp.error).show();
				}
			}
		});
	});
	
	$('.delete_backup').click(function(){
		var filename = $(this).data('file');
		if(confirm('Are you sure you want to delete this backup file: ' + filename + '?')){
			$.ajax({
				url: '../backups/' + filename,
				method: 'DELETE',
				success: function(){
					location.reload();
				},
				error: function(){
					alert('Error deleting backup file. You may need to delete it manually.');
				}
			});
		}
	});
});
</script>

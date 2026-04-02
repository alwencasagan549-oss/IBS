<?php require_once('../config.php'); ?>
<?php require_once('inc/sess_auth.php'); ?>
<!DOCTYPE html>
<html lang="en" class="" style="height: auto;">
<?php require_once('../inc/header.php') ?>
<body class="sidebar-mini layout-fixed control-sidebar-slide-open layout-navbar-fixed sidebar-mini-md sidebar-mini-xs" data-new-gr-c-s-check-loaded="14.991.0" data-gr-ext-installed="" style="height: auto;">
  <div class="wrapper">
     <?php require_once('../inc/topBarNav.php') ?>
     <?php require_once('../inc/navigation.php') ?>
      <div class="content-wrapper pt-3">
       <div class="container-fluid">
        <div class="welcome-banner glass-card mb-4 p-5 d-flex align-items-center justify-content-between">
            <div>
                <h1 class="display-4 font-weight-bold glow-text mb-0">Welcome, <?php echo esc($_settings->userdata('firstname')); ?>!</h1>
                <p class="lead text-muted mt-2">Access your tools and track your requests in real-time.</p>
            </div>
            <div class="d-none d-md-block">
                <i class="fas fa-user-graduate fa-4x text-primary" style="opacity: 0.3; filter: drop-shadow(0 0 10px var(--accent-glow));"></i>
            </div>
        </div>

        <div class="row">
          <!-- Reservation Form -->
          <div class="col-md-5">
            <div class="card glass-card">
              <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-paper-plane mr-2 text-primary"></i> New Reservation</h3>
              </div>
              <div class="card-body">
                <form id="reservation-form" method="post">
                  <div class="form-group">
                    <label class="control-label text-muted">Select Items</label>
                    <select class="form-control select2" name="items[]" multiple required>
                      <?php
                      $items = $conn->query("SELECT i.*, c.name as category_name FROM item_list i INNER JOIN category_list c ON i.category_id = c.id WHERE i.status = 1 AND i.delete_flag = 0 AND i.available > 0");
                      while($row = $items->fetch_assoc()){
                        echo "<option value='{$row['id']}'>".esc($row['category_name'])." - [".esc($row['LabID'])."]</option>";
                      }
                      ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label class="control-label text-muted">Date & Time</label>
                    <input type="datetime-local" class="form-control" name="date_time" required>
                  </div>
                  <button type="submit" class="btn btn-primary btn-block py-2 mt-3">Submit Request</button>
                </form>
              </div>
            </div>
          </div>

          <!-- Reservation History -->
          <div class="col-md-7">
            <div class="card glass-card">
              <div class="card-header">
                <h3 class="card-title font-weight-bold"><i class="fas fa-history mr-2 text-primary"></i> My Reservations</h3>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="reservation-table">
                    <thead>
                        <tr>
                        <th class="text-center">ID</th>
                        <th>Items Requested</th>
                        <th class="text-center">Scheduled For</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $user_id = $_settings->userdata('id');
                        $user_type = 1; // student
                        $stmt = $conn->prepare("SELECT * FROM reservations WHERE user_type = ? AND user_id = ? ORDER BY id DESC");
                        $stmt->bind_param('ii', $user_type, $user_id);
                        $stmt->execute();
                        $reservations = $stmt->get_result();
                        while($row = $reservations->fetch_assoc()){
                        $status_label = '';
                        $actions = '';
                        
                        // Action Buttons Logic
                        $actions .= "<button class='btn btn-xs btn-outline-info receipt-btn mr-1' data-id='{$row['id']}' title='View Receipt'><i class='fas fa-file-invoice'></i></button>";
                        
                        switch($row['status']){
                            case 0: 
                                $status_label = '<span class="badge badge-amber badge-glass">Pending</span>'; 
                                $actions .= "<button class='btn btn-xs btn-outline-danger cancel-btn' data-id='{$row['id']}' title='Cancel Reservation'><i class='fas fa-times'></i></button>";
                                break;
                            case 2: 
                                $status_label = '<span class="badge badge-emerald badge-glass">Approved</span>'; 
                                $actions .= "<button class='btn btn-xs btn-outline-success return-btn' data-id='{$row['id']}' title='Mark as Returned'><i class='fas fa-undo'></i></button>";
                                break;
                            case 3: 
                                $status_label = '<span class="badge badge-purple badge-glass">Returned</span>'; 
                                break;
                            case 4: 
                                $status_label = '<span class="badge badge-crimson badge-glass">Cancelled</span>'; 
                                break;
                            default: 
                                $status_label = '<span class="badge badge-secondary badge-glass">Unknown</span>'; 
                                break;
                        }
                        
                        $items_stmt = $conn->prepare("SELECT CONCAT(c.name, ' (', i.LabID, ')') as item_info FROM item_list i INNER JOIN category_list c ON i.category_id = c.id WHERE i.id IN (SELECT item_id FROM reservation_items WHERE reservation_id = ?)");
                        $items_stmt->bind_param('i', $row['id']);
                        $items_stmt->execute();
                        $items_qry = $items_stmt->get_result();
                        $item_list = [];
                        while($i = $items_qry->fetch_assoc()) $item_list[] = esc($i['item_info']);
                        echo "<tr>
                                <td class='text-center'>{$row['id']}</td>
                                <td>".implode(', ', $item_list)."</td>
                                <td class='text-center'>".date("M d, Y h:i A", strtotime($row['date_time']))."</td>
                                <td class='text-center'>$status_label</td>
                                <td class='text-center'>$actions</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                    </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php require_once('../inc/footer.php') ?>
  </div>
  <script>
    $(document).ready(function(){
      $('.select2').select2({
        placeholder: 'Select items',
        allowClear: true
      });
      $('#reservation-table').DataTable();
      $('#reservation-form').submit(function(e){
        e.preventDefault();
        var data = $(this).serialize();
        $.ajax({
          url: '../classes/Master.php?f=save_reservation',
          method: 'POST',
          data: data,
          dataType: 'json',
          success: function(resp){
            if(resp.status == 'success'){
              alert_toast(resp.msg, 'success');
              setTimeout(function(){
                location.reload();
              }, 2000);
            } else {
              alert_toast(resp.msg, 'error');
            }
          }
        });
      });
      $(document).on('click', '.return-btn', function(){
        var id = $(this).data('id');
        if(confirm('Are you sure you want to return this reservation?')){
          $.ajax({
            url: '../classes/Master.php?f=return_reservation',
            method: 'POST',
            data: {id: id},
            dataType: 'json',
            success: function(resp){
              if(resp.status == 'success'){
                alert_toast('Reservation returned successfully.', 'success');
                setTimeout(function(){
                  location.reload();
                }, 2000);
              } else {
                alert_toast('Failed to return reservation.', 'error');
              }
            }
          });
        }
      });
      $(document).on('click', '.cancel-btn', function(){
        var id = $(this).data('id');
        if(confirm('Are you sure you want to cancel this reservation?')){
          $.ajax({
            url: '../classes/Master.php?f=cancel_reservation',
            method: 'POST',
            data: {id: id},
            dataType: 'json',
            success: function(resp){
              if(resp.status == 'success'){
                alert_toast('Reservation cancelled successfully.', 'success');
                setTimeout(function(){
                  location.reload();
                }, 2000);
              } else {
                alert_toast(resp.msg || 'Failed to cancel reservation.', 'error');
              }
            }
          });
        }
      });
      $(document).on('click', '.receipt-btn', function(){
        var id = $(this).data('id');
        window.open('../receipt.php?id=' + id, 'receipt', 'width=600,height=400,scrollbars=yes,resizable=yes');
      });
    });
  </script>
</body>
</html>

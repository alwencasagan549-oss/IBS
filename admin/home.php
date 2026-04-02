<?php
if (!defined('base_url')) {
  require_once('../config.php');
  header('Location: ' . base_url . 'admin/index.php?page=home');
  exit;
}
?>
<?php if ($_settings->chk_flashdata('success')): ?>
  <script>
    alert_toast("<?php echo esc($_settings->flashdata('success')) ?>", 'success')
  </script>
<?php endif; ?>
<div class="row mb-4">
  <div class="col-md-5">
    <div class="welcome-banner glass-card h-100 p-4 mb-0"
      style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.08), rgba(168, 85, 247, 0.08)) !important; border: 1px solid rgba(255,255,255,0.1) !important;">
      <h3 class="font-weight-bold text-primary mb-3"><i class="fas fa-microchip mr-2 text-glow"></i> About IBS</h3>
      <p class="text-muted leading-relaxed" style="font-size: 0.9rem; line-height: 1.6; text-align: justify;">
        The <b>Inventory & Borrowing System (IBS)</b> is a centralized digital engine designed to automate the lifecycle
        of institutional assets.
        By integrating real-time tracking with high-performance reservation logic, it enhances equipment utilization and
        transparency across all departments.
      </p>
      <div class="mt-4 pt-3 border-top border-secondary" style="border-top-style: dashed !important; opacity: 0.8;">
        <div class="d-flex flex-wrap">
          <span class="badge badge-emerald badge-glass mr-2 mb-2"><i class="fas fa-check-circle mr-1"></i> Real-time
            Sync</span>
          <span class="badge badge-purple badge-glass mb-2"><i class="fas fa-shield-alt mr-1"></i> Secure
            Operations</span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-7">
    <div class="welcome-banner glass-card h-100 p-4 mb-0"
      style="border: 1px solid rgba(255,255,255,0.1) !important; background: rgba(255,255,255,0.03) !important;">
      <h5 class="font-weight-bold text-primary mb-4"><i class="fas fa-award mr-2"></i> Research Team</h5>
      <div class="row">
        <!-- Lead & Core -->
        <div class="col-md-6 border-right border-secondary"
          style="border-right-style: solid !important; border-right-width: 1px !important;">
          <div class="d-flex align-items-center mb-4">
            <div class="bg-primary rounded-circle mr-3 d-flex align-items-center justify-content-center"
              style="width: 40px; height: 40px; background: var(--accent) !important; box-shadow: 0 0 20px var(--accent-glow);">
              <i class="fas fa-crown text-white small"></i>
            </div>
            <div>
              <p class="text-white font-weight-bold mb-0" style="font-size: 14px;">Alwen Casagan</p>
              <p class="text-muted mb-0" style="font-size: 8px; letter-spacing: 0.3px; font-weight: 800;">LEAD DEVELOPER
                • ARCHITECT • PROGRAMMER</p>
            </div>
          </div>
          <div class="mb-4 pl-3 border-left border-primary" style="border-left-width: 3px !important;">
            <p class="text-white font-weight-bold mb-0 small">Riza M. Wenceslao</p>
            <p class="text-muted mb-0" style="font-size: 10px;">Documentary Expert</p>
          </div>
          <div class="mb-0 pl-3 border-left border-primary" style="border-left-width: 3px !important;">
            <p class="text-white font-weight-bold mb-0 small">Princess Lujean S. Omac</p>
            <p class="text-muted mb-0" style="font-size: 10px;">Secretary</p>
          </div>
        </div>
        <!-- Members -->
        <div class="col-md-6">
          <div class="mb-3 pl-3">
            <p class="text-white font-weight-bold mb-0 small">Belle Silvano</p>
            <p class="text-muted mb-0" style="font-size: 10px;">System Analyst</p>
          </div>
          <div class="mb-3 pl-3">
            <p class="text-white font-weight-bold mb-0 small">KC Bantilan</p>
            <p class="text-muted mb-0" style="font-size: 10px;">Member</p>
          </div>
          <div class="mb-3 pl-3">
            <p class="text-white font-weight-bold mb-0 small">Karl Jhon V. Guisihan</p>
            <p class="text-muted mb-0" style="font-size: 10px;">Member</p>
          </div>
          <div class="mb-0 pl-3">
            <p class="text-white font-weight-bold mb-0 small">John Philip E. Andes</p>
            <p class="text-muted mb-0" style="font-size: 10px;">Member</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="welcome-banner glass-card mb-4">
  <h1 class="display-4 font-weight-bold glow-text">Welcome back, <?php echo esc($_settings->userdata('firstname')) ?>!</h1>
  <p class="lead text-muted">Here's what's happening with the Inventory & Borrowing System today.</p>
</div>

<div class="row">
  <div class="col-md-3">
    <div class="info-box glass-card">
      <span class="info-box-icon"><i class="fas fa-th-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Categories</span>
        <span class="info-box-number">
          <?php echo format_num($conn->query("SELECT id FROM category_list where delete_flag = 0 and `status` = 1")->num_rows); ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="info-box glass-card">
      <span class="info-box-icon"><i class="fas fa-boxes text-primary"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Items</span>
        <span class="info-box-number">
          <?php echo format_num($conn->query("SELECT id FROM item_list where delete_flag = 0")->num_rows); ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="info-box glass-card">
      <span class="info-box-icon"><i class="fas fa-calendar-check text-warning"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Pending Res.</span>
        <span class="info-box-number">
          <?php echo format_num($conn->query("SELECT id FROM reservations where `status` = 0")->num_rows); ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="info-box glass-card">
      <span class="info-box-icon"><i class="fas fa-hand-holding text-success"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">On Borrow</span>
        <span class="info-box-number">
          <?php echo format_num($conn->query("SELECT id FROM record_list where `type` = 1 and `availability` = 0 and delete_flag = 0")->num_rows); ?>
        </span>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-8">
    <div class="card glass-card">
      <div class="card-header">
        <h3 class="card-title font-weight-bold">Recent Reservations</h3>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>Date</th>
              <th>Client</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $recent = $conn->query("SELECT r.*, CASE WHEN r.user_type = 1 THEN (SELECT full_name FROM students WHERE id = r.user_id) WHEN r.user_type = 2 THEN (SELECT full_name FROM faculty WHERE id = r.user_id) END as client_name FROM reservations r ORDER BY id DESC LIMIT 5");
            while ($row = $recent->fetch_assoc()): ?>
              <tr>
                <td><?php echo date("M d, Y", strtotime($row['date_time'])) ?></td>
                <td><?php echo esc($row['client_name']) ?></td>
                <td>
                  <?php if ($row['status'] == 0): ?> <span class="badge badge-warning">Pending</span>
                  <?php elseif ($row['status'] == 2): ?> <span class="badge badge-primary">Approved</span>
                  <?php elseif ($row['status'] == 3): ?> <span class="badge badge-success">Returned</span>
                  <?php else: ?> <span class="badge badge-danger">Cancelled</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card glass-card">
      <div class="card-header border-0">
        <h3 class="card-title font-weight-bold text-primary"><i class="fas fa-fingerprint mr-2 text-emerald"></i> System Identity</h3>
      </div>
      <div class="card-body p-2">
        <img src="<?= validate_image('uploads/logo.png') ?>" alt="system-logo" id="system-logo-dashboard" class="img-fluid" style="max-height: 250px; width: 100%; object-fit: contain; filter: drop-shadow(0 0 25px var(--accent-glow));">
      </div>
    </div>
  </div>
</div>
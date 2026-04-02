
<style>
  .admin-top-date {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      padding: 5px 15px;
      border-radius: 10px;
      color: var(--text-primary);
      font-size: 0.85rem;
      margin-left: 20px;
      border: 1px solid rgba(255,255,255,0.1);
  }
  .search-input-modern {
      background: rgba(255,255,255,0.05) !important;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.1) !important;
      border-radius: 10px !important;
      color: white !important;
      width: 250px !important;
      padding-left: 35px !important;
  }
  .search-wrapper {
      position: relative;
      margin: 0 20px;
  }
  .search-wrapper i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
  }
</style>
<!-- Navbar -->
      <nav class="main-header navbar navbar-expand navbar-light text-sm">
        <!-- Left navbar links -->
        <ul class="navbar-nav align-items-center">
          <li class="nav-item">
          <a class="nav-link text-white" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>
          <li class="nav-item d-none d-sm-inline-block">
             <div class="admin-top-date">
                 <i class="far fa-calendar-alt mr-2"></i>
                 <?php echo date('F d, Y | h:i A') ?>
             </div>
          </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto align-items-center">
          <!-- Search Removed -->
          
          <!-- Notifications -->
          <li class="nav-item">
            <a class="nav-link text-white" href="#">
              <i class="far fa-bell"></i>
              <span class="badge badge-warning navbar-badge">3</span>
            </a>
          </li>

          <!-- User Profile -->
          <li class="nav-item dropdown ml-2">
            <a class="nav-link d-flex align-items-center p-0" data-toggle="dropdown" href="#">
                <img src="<?php echo validate_image($_settings->userdata('avatar')) ?>" class="img-circle elevation-1 border" alt="User Image" style="width: 32px; height: 32px; object-fit: cover;">
                <span class="ml-2 text-white font-weight-bold d-none d-sm-inline-block"><?php echo $_settings->userdata('firstname') ?> <i class="fas fa-chevron-down ml-1" style="font-size: 0.7rem;"></i></span>
            </a>
            <div class="dropdown-menu dropdown-menu-right rounded-lg shadow-lg border-0 bg-dark" style="background: var(--bg-darker) !important;">
                <a href="<?php echo base_url.'admin/?page=user' ?>" class="dropdown-item text-white">
                    <i class="fas fa-user-circle mr-2 text-primary"></i> My Profile
                </a>
                <div class="dropdown-divider border-secondary"></div>
                <a href="<?php echo base_url.'/classes/Login.php?f=logout' ?>" class="dropdown-item text-white">
                    <i class="fas fa-power-off mr-2 text-danger"></i> Logout
                </a>
            </div>
          </li>
        </ul>
      </nav>
      <!-- /.navbar -->
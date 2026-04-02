
<!-- Main Sidebar Container -->
<aside class="main-sidebar elevation-4">
    <!-- Brand Logo -->
    <a href="./" class="brand-link bg-navy text-sm text-decoration-none">
        <img src="<?php echo validate_image($_settings->info('logo'))?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8;width: 1.5rem;height: 1.5rem;max-height: unset">
        <span class="brand-text font-weight-light text-light glow-text"><?php echo $_settings->info('short_name') ?></span>
    </a>
    <!-- Sidebar -->
    <div class="sidebar os-host os-theme-light">
        <div class="os-content" style="padding: 0px 8px; height: 100%; width: 100%;">
            <!-- Sidebar Menu -->
            <nav class="mt-1">
                <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                    <li class="nav-item">
                        <a href="./" class="nav-link nav-home">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <?php if($_settings->userdata('login_type') == 2): // Faculty ?>
                    <li class="nav-header">Manage</li>
                    <li class="nav-item">
                        <a href="./?page=reservation" class="nav-link nav-reservation">
                            <i class="nav-icon fas fa-calendar-check"></i>
                            <p>My Reservations</p>
                        </a>
                    </li>
                    <?php else: // Student ?>
                    <li class="nav-header">Manage</li>
                    <li class="nav-item">
                        <a href="./?page=reservation" class="nav-link nav-reservation">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Reservations</p>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        
        <!-- Sidebar Profile Removed (Redundant) -->
    </div>
</aside>
<script>
    $(document).ready(function(){
      var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
      if($('.nav-link.nav-'+page).length > 0){
             $('.nav-link.nav-'+page).addClass('active')
      }
    })
</script>


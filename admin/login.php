<?php require_once('../config.php') ?>
<!DOCTYPE html>
<html lang="en" class="" style="height: auto;">
 <?php require_once('inc/header.php') ?>
<body class="hold-transition login-page">
  <script>
    start_loader()
  </script>
  <style>
    body{
      background-image: url("<?php echo validate_image($_settings->info('cover')) ?>");
      background-size:cover;
      background-repeat:no-repeat;
      backdrop-filter: contrast(1);
    }
    #page-title{
      text-shadow: 6px 4px 7px black;
      font-size: clamp(1.5rem, 8vw, 3.5rem);
      color: #fff4f4 !important;
      background: rgba(128, 128, 128, 0.1);
    }
  </style>
  <h1 class="text-center text-white px-2 py-4 py-md-5" id="page-title"><b><?php echo $_settings->info('name') ?></b></h1>
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-navy my-2">
    <div class="card-body">
      <p class="login-box-msg" id="login-msg">Please enter your credentials</p>
      <form id="login-frm" action="" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="username" id="username" autofocus placeholder="Username">
          <select class="form-control" name="teacher_level" id="teacher_level_select" style="display:none;">
            <option value="">Select Teacher Level</option>
            <option value="Teacher I">Teacher I</option>
            <option value="Teacher II">Teacher II</option>
            <option value="Teacher III">Teacher III</option>
            <option value="Master Teacher I">Master Teacher I</option>
            <option value="Master Teacher II">Master Teacher II</option>
            <option value="Master Teacher III">Master Teacher III</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control"  name="password" id="password" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-eye" id="toggle-password" style="cursor: pointer;"></span>
            </div>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col-12 col-md-8 mb-3 mb-md-0 text-center text-md-left">
            <p id="signup-link" class="mb-0"><a href="#" id="signup-url">Don't have an account? Sign Up</a></p>
          </div>
          <!-- /.col -->
          <div class="col-12 col-md-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
      <!-- /.social-auth-links -->

      <!-- <p class="mb-1">
        <a href="forgot-password.html">I forgot my password</a>
      </p> -->
      
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
  <div class="text-center mt-3 portal-buttons">
    <button class="btn btn-primary" id="admin-btn">Login as Admin</button>
    <button class="btn btn-success" id="student-btn">Login as Student</button>
    <button class="btn btn-warning" id="faculty-btn">Login as Faculty</button>
  </div>
  <div class="action-tip" id="portal-tip"></div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="<?= base_url ?>plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?= base_url ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= base_url ?>dist/js/adminlte.min.js"></script>

<script>
  $(document).ready(function(){
    end_loader();
    $('#toggle-password').click(function(){
      var passwordField = $('#password');
      var icon = $(this);
      if(passwordField.attr('type') === 'password'){
        passwordField.attr('type', 'text');
        icon.removeClass('fa-eye').addClass('fa-eye-slash');
      } else {
        passwordField.attr('type', 'password');
        icon.removeClass('fa-eye-slash').addClass('fa-eye');
      }
    });
    var login_type = 'admin';
    $('#signup-link').hide();

    function show_tip(msg) {
      $('#portal-tip').text(msg).addClass('show');
      setTimeout(() => {
        $('#portal-tip').removeClass('show');
      }, 3500);
    }

    $('#admin-btn').click(function(){
      login_type = 'admin';
      $('#username').show();
      $('#teacher_level_select').hide();
      $('#username').attr('placeholder', 'Username');
      $('#username').attr('name', 'username');
      /* Restore admin input capabilities */
      $('#username').removeAttr('maxlength');
      $('#username').off('input.lrnOnly');
      
      $('#teacher_level_select').removeAttr('name');
      $('#login-msg').text('Please enter your Admin credentials');
      $('#signup-link').hide();
      show_tip('You are now in Admin login page, please login');
    });

    $('#student-btn').click(function(){
      login_type = 'student';
      $('#username').show();
      $('#teacher_level_select').hide();
      $('#username').attr('placeholder', 'LRN (12 Digits Only)');
      $('#username').attr('name', 'lrn');
      /* Enforce strict numeric 12-digit lock */
      $('#username').attr('maxlength', '12');
      $('#username').on('input.lrnOnly', function() {
          this.value = this.value.replace(/[^0-9]/g, '');
      });
      
      $('#teacher_level_select').removeAttr('name');
      $('#login-msg').text('Please enter your Student credentials');
      $('#signup-link').show();
      $('#signup-url').attr('href', '<?= base_url ?>student/signup.php');
      $('#signup-url').text('Don\'t have an account? Sign Up');
      show_tip('You are now in Student login page, please login');
    });

    $('#faculty-btn').click(function(){
      login_type = 'faculty';
      $('#username').show();
      $('#teacher_level_select').hide();
      $('#username').attr('placeholder', 'Username');
      $('#username').attr('name', 'username');
      /* Restore faculty input capabilities */
      $('#username').removeAttr('maxlength');
      $('#username').off('input.lrnOnly');
      
      $('#teacher_level_select').removeAttr('name');
      $('#login-msg').text('Please enter your Faculty credentials');
      $('#signup-link').show();
      $('#signup-url').attr('href', '<?= base_url ?>faculty/signup.php');
      $('#signup-url').text('Don\'t have an account? Sign Up');
      show_tip('You are now in Faculty login page, please login');
    });

    $('#login-frm').submit(function(e){
      e.preventDefault();
      var data = $(this).serialize();
      var url = '<?= base_url ?>classes/Login.php?f=login';
      if(login_type == 'student') url = '<?= base_url ?>classes/Login.php?f=login_student';
      if(login_type == 'faculty') url = '<?= base_url ?>classes/Login.php?f=login_faculty';
      $.ajax({
        url: url,
        method: 'POST',
        data: data,
        dataType: 'json',
        success: function(resp){
          if(resp.status == 'success'){
            if(login_type == 'admin') location.href = '<?= base_url ?>admin/home.php';
            else if(login_type == 'student') location.href = '<?= base_url ?>student/home.php';
            else if(login_type == 'faculty') location.href = '<?= base_url ?>faculty/home.php';
          }else{
            alert('Incorrect credentials');
          }
        }
      });
    });
  })
</script>
</body>
</html>
<?php require_once('../config.php') ?>
<!DOCTYPE html>
<html lang="en" class="" style="height: auto;">
 <?php require_once('../admin/inc/header.php') ?>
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
  <h1 class="text-center text-white px-2 py-4 py-md-5" id="page-title"><b><?php echo $_settings->info('name') ?> - Student Signup</b></h1>
<div class="login-box">
  <div class="card card-navy my-2">
    <div class="card-body">
      <p class="login-box-msg">Enter your details to sign up</p>
      <form id="signup-frm" action="" method="post">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Full Name" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="lrn" id="lrn" placeholder="LRN (12 digits)" maxlength="12" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-id-card"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <select class="form-control" name="grade_level" id="grade_level" required>
            <option value="">Select Grade Level</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-graduation-cap"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <select class="form-control" name="strand" id="strand" required>
            <option value="">Select Strand</option>
            <option value="ICT">ICT</option>
            <option value="TECHPRO">TECHPRO</option>
            <option value="HUMMS">HUMMS</option>
            <option value="ACADEMIC">ACADEMIC</option>
            <option value="AFA">AFA</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-book"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <select class="form-control" name="department" id="department" required>
            <option value="">Select Department</option>
            <option value="Junior High School">Junior High School</option>
            <option value="Senior High School">Senior High School</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-building"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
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
            <a href="../admin/login.php">Already have an account? Login</a>
          </div>
          <div class="col-12 col-md-4">
            <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="<?= base_url ?>plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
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
    $('#signup-frm').submit(function(e){
      e.preventDefault();
      var _this = $(this)
      $('.err-msg').remove();
      var el = $('<div>').addClass("alert alert-danger err-msg").hide();
      
      start_loader();
      $.ajax({
        url: '<?= base_url ?>classes/Login.php?f=signup_student',
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        error: err => {
          console.log(err);
          alert_toast("An error occurred. Check browser console.", 'error');
          end_loader();
        },
        success: function(resp){
          if(resp.status == 'success'){
            alert('Signup successful! Please login.');
            location.href = '../admin/login.php';
          }else if(resp.status == 'failed' && !!resp.msg){
            el.text(resp.msg);
            _this.prepend(el);
            el.show('slow');
            end_loader();
          }else{
            alert_toast("An error occurred.", 'error');
            console.log(resp);
            end_loader();
          }
        }
      });
    });
  })
</script>
</body>
</html>

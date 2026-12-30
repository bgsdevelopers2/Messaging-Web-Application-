<?php require_once('./config.php'); ?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once('inc/header.php'); ?>
<body class="hold-transition login-page">
  <script>
    if (typeof start_loader === 'function') { start_loader(); }
  </script>
  <style>
      body{
          width:100%;
          height:100%;
          background-image:url('<?= e(validate_image($_settings->info('cover'))) ?>');
          background-repeat: no-repeat;
          background-size:cover;
      }
      #logo-img{
          width:12em;
          height:12em;
          object-fit:scale-down;
          object-position:center center;
      }
      #system_name{
        color:#fff;
        text-shadow: 3px 3px 3px #000;
      }
  </style>
  <?php if ($_settings->chk_flashdata('success')): ?>
    <script>
      $(function(){
        alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success');
      });
    </script>
  <?php endif; ?>
  <center><img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="System Logo" class="img-thumbnail rounded-circle" id="logo-img"></center>
  <h1 class="text-center" id="system_name"><?= e($_settings->info('name')) ?></h1>
  <div class="clear-fix my-2"></div>
  <div class="login-box">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <a href="./login.php" class="h1 text-decoration-none"><b>Client Login</b></a>
      </div>
      <div class="card-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <form id="cclogin-frm" action="" method="post">
          <div class="input-group mb-3">
            <input type="email" class="form-control" name="email" autofocus placeholder="Email" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row align-items-end">
            <div class="col-8">
              <a href="<?= e(base_url) ?>">Back to Site</a>
            </div>
            <div class="col-4">
              <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </div>
            <div class="col-12 text-center mt-2">
              <a href="<?= e(base_url . 'register.php') ?>">Create an Account</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(base_url) ?>dist/js/adminlte.min.js"></script>
  <script>
    $(function(){
      end_loader();
      $('#cclogin-frm').submit(function(e){
        e.preventDefault();
        var _this = $(this);
        $('.err-msg').remove();
        var el = $('<div>').addClass("alert err-msg").hide();
        if (_this[0].checkValidity() === false) {
          _this[0].reportValidity();
          return false;
        }
        start_loader();
        $.ajax({
          url: _base_url_ + "classes/Login.php?f=login_client",
          data: new FormData($(this)[0]),
          cache: false,
          contentType: false,
          processData: false,
          method: 'POST',
          dataType: 'json',
          error: function(err){
            console.error(err);
            el.addClass('alert-danger').text("An error occurred");
            _this.prepend(el);
            el.show();
            end_loader();
          },
          success: function(resp){
            if (typeof resp === 'object' && resp.status === 'success') {
              location.href = './';
            } else if (resp && resp.status === 'failed' && resp.msg) {
              el.addClass('alert-danger').text(resp.msg);
              _this.prepend(el);
              el.show();
            } else {
              el.addClass('alert-danger').text("An error occurred");
              _this.prepend(el);
              el.show();
            }
            $("html, body").scrollTop(0);
            end_loader();
          }
        });
      });
    });
  </script>
</body>
</html>

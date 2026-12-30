<?php require_once('../config.php'); ?>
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
  <center><img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="System Logo" class="img-thumbnail rounded-circle" id="logo-img"></center>
  <h1 class="text-center" id="system_name"><?= e($_settings->info('name')) ?></h1>
  <div class="clear-fix my-2"></div>
  <div class="login-box">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <a href="./" class="h1 text-decoration-none"><b>Admin Login</b></a>
      </div>
      <div class="card-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <form id="login-frm" action="" method="post">
          <div class="input-group mb-3">
            <input type="text" class="form-control" name="username" autofocus placeholder="Username" required>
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
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(base_url) ?>dist/js/adminlte.min.js"></script>
  <script>
    $(document).ready(function(){
      end_loader();
    });
  </script>
</body>
</html>

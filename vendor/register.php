<?php require_once('../config.php'); ?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once('inc/header.php'); ?>
<body class="hold-transition">
  <script>
    if (typeof start_loader === 'function') { start_loader(); }
  </script>
  <style>
      body{
          width:100%;
          min-height:100%;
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
      #cimg{
          width:150px;
          height:150px;
          object-fit:scale-down;
          object-position:center center;
      }
  </style>
  <div class="d-flex justify-content-center align-items-center flex-wrap min-vh-100">
    <div class="col-md-5 py-4">
      <center><img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="System Logo" class="img-thumbnail rounded-circle" id="logo-img"></center>
      <h1 class="text-center" id="system_name"><?= e($_settings->info('name')) ?></h1>
    </div>
    <div class="col-md-7 min-vh-100 bg-gradient-light px-4 py-4 d-flex align-items-center">
      <div class="card card-outline card-primary col-12 rounded-0 shadow">
        <div class="card-header text-center">
          <a href="./register.php" class="h1 text-decoration-none"><b>Vendor Registration</b></a>
        </div>
        <div class="card-body">
          <p class="login-box-msg">Register your grocery shop</p>
          <form id="vregister-frm" action="" method="post">
            <input type="hidden" name="id">
            <div class="row">
              <div class="form-group col-md-6">
                <label for="shop_name" class="control-label">Shop Name</label>
                <input type="text" id="shop_name" autofocus name="shop_name" class="form-control form-control-sm form-control-border" required>
              </div>
              <div class="form-group col-md-6">
                <label for="shop_owner" class="control-label">Shop Owner Fullname</label>
                <input type="text" id="shop_owner" name="shop_owner" class="form-control form-control-sm form-control-border" required>
              </div>
              <div class="form-group col-md-6">
                <label for="contact" class="control-label">Contact #</label>
                <input type="text" id="contact" name="contact" class="form-control form-control-sm form-control-border" required>
              </div>
              <div class="form-group col-md-6">
                <label for="shop_type_id" class="control-label">Shop Type</label>
                <select id="shop_type_id" name="shop_type_id" class="form-control form-control-sm form-control-border" required>
                  <option value="" disabled selected>Select Shop Type</option>
                  <?php
                  $types = $conn->prepared("SELECT id, name FROM shop_type_list WHERE delete_flag = 0 AND status = 1 ORDER BY name ASC");
                  while ($types && ($row = $types->fetch_assoc())):
                  ?>
                  <option value="<?= (int)$row['id'] ?>"><?= e($row['name']) ?></option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-md-6">
                <label for="username" class="control-label">Username</label>
                <input type="text" id="username" name="username" class="form-control form-control-sm form-control-border" required>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-md-6">
                <label for="password" class="control-label">Password</label>
                <input type="password" id="password" name="password" class="form-control form-control-sm form-control-border" required>
              </div>
              <div class="form-group col-md-6">
                <label for="cpassword" class="control-label">Confirm Password</label>
                <input type="password" id="cpassword" class="form-control form-control-sm form-control-border" required>
              </div>
            </div>
            <div class="row">
              <div class="form-group col-md-6">
                <label for="logo" class="control-label">Shop Logo (Optional)</label>
                <input type="file" id="logo" name="img" class="form-control form-control-sm form-control-border" onchange="displayImg(this)" accept="image/png, image/jpeg">
              </div>
              <div class="form-group col-md-6 text-center">
                <img src="<?= e(validate_image('')) ?>" alt="Shop Logo" id="cimg" class="border border-gray img-thumbnail">
              </div>
            </div>
            <div class="row align-items-end">
              <div class="col-8">
                <a href="<?= e(base_url) ?>">Back to Site</a>
              </div>
              <div class="col-4">
                <button type="submit" class="btn btn-primary btn-block btn-flat">Register</button>
              </div>
              <div class="col-12 text-center mt-2">
                <a href="<?= e(base_url . 'vendor/login.php') ?>">Already have a Vendor Account</a>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    function displayImg(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) { $('#cimg').attr('src', e.target.result); };
            reader.readAsDataURL(input.files[0]);
        } else {
            $('#cimg').attr('src', <?= json_encode(validate_image('')) ?>);
        }
    }
    $(function(){
      end_loader();
      $('#vregister-frm').submit(function(e){
        e.preventDefault();
        var _this = $(this);
        $('.err-msg').remove();
        var el = $('<div>').addClass("alert err-msg").hide();
        if (_this[0].checkValidity() === false) {
          _this[0].reportValidity();
          return false;
        }
        if ($('#password').val() !== $('#cpassword').val()) {
          el.addClass('alert-danger').text('Password does not match.');
          _this.prepend(el);
          el.show();
          return false;
        }
        start_loader();
        $.ajax({
          url: _base_url_ + "classes/Users.php?f=save_vendor",
          data: new FormData($(this)[0]),
          cache: false,
          contentType: false,
          processData: false,
          method: 'POST',
          dataType: 'json',
          error: function(){
            el.addClass('alert-danger').text("An error occurred");
            _this.prepend(el);
            el.show();
            end_loader();
          },
          success: function(resp){
            if (typeof resp === 'object' && resp.status === 'success') {
              location.href = './login.php';
            } else if (resp && resp.status === 'failed' && resp.msg) {
              el.addClass('alert-danger').text(resp.msg);
              _this.prepend(el);
              el.show();
            } else {
              el.addClass('alert-danger').text("An error occurred");
              _this.prepend(el);
              el.show();
            }
            end_loader();
          }
        });
      });
    });
  </script>
</body>
</html>

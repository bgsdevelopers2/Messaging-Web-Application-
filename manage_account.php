<?php
require_page_role([3], 'login.php');
$user = $conn->prepared("SELECT * FROM client_list WHERE id = ? LIMIT 1", [current_user_id()]);
if ($user && $user->num_rows > 0) {
    foreach ($user->fetch_assoc() as $k => $v) {
        if ($k !== 'password') {
            $$k = $v;
        }
    }
}
?>
<style>
    #cimg{
        width:200px;
        height:200px;
        object-fit:scale-down;
        object-position:center center;
    }
</style>
<div class="content py-3">
    <div class="card card-outline rounded-0 card-primary shadow">
        <div class="card-header">
            <h5 class="card-title m-0"><b>Manage Account</b></h5>
        </div>
        <div class="card-body">
            <div class="container-fluid">
                <div id="msg"></div>
                <form action="" id="manage-user">
                    <input type="hidden" name="id" value="<?= (int)current_user_id() ?>">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="firstname" class="control-label">First Name</label>
                            <input type="text" id="firstname" autofocus name="firstname" class="form-control form-control-sm form-control-border" value="<?= e($firstname ?? '') ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="middlename" class="control-label">Middle Name</label>
                            <input type="text" id="middlename" name="middlename" class="form-control form-control-sm form-control-border" value="<?= e($middlename ?? '') ?>" placeholder="optional">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="lastname" class="control-label">Last Name</label>
                            <input type="text" id="lastname" name="lastname" class="form-control form-control-sm form-control-border" value="<?= e($lastname ?? '') ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="gender" class="control-label">Gender</label>
                            <select id="gender" name="gender" class="form-control form-control-sm form-control-border" required>
                                <option value="Male" <?= (isset($gender) && $gender === 'Male') ? 'selected' : '' ?>>Male</option>
                                <option value="Female" <?= (isset($gender) && $gender === 'Female') ? 'selected' : '' ?>>Female</option>
                                <option value="Other" <?= (isset($gender) && $gender === 'Other') ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="contact" class="control-label">Contact #</label>
                            <input type="text" id="contact" name="contact" class="form-control form-control-sm form-control-border" value="<?= e($contact ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-12">
                            <label for="address" class="control-label">Address</label>
                            <textarea rows="3" id="address" name="address" class="form-control form-control-sm rounded-0" required><?= e($address ?? '') ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="email" class="control-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control form-control-sm form-control-border" value="<?= e($email ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="password" class="control-label">New Password</label>
                            <div class="input-group input-group-sm">
                                <input type="password" id="password" name="password" class="form-control form-control-sm form-control-border">
                                <div class="input-group-append bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
                                    <span class="input-group-text bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
                                        <a href="javascript:void(0)" class="text-reset text-decoration-none pass_view"><i class="fa fa-eye-slash"></i></a>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="cpassword" class="control-label">Confirm Password</label>
                            <div class="input-group input-group-sm">
                                <input type="password" id="cpassword" class="form-control form-control-sm form-control-border">
                                <div class="input-group-append bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
                                    <span class="input-group-text bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
                                        <a href="javascript:void(0)" class="text-reset text-decoration-none pass_view"><i class="fa fa-eye-slash"></i></a>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-2">
                            <small class="text-muted"><i>Leave the New Password fields blank if you don't want to update it.</i></small>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="logo" class="control-label">Image</label>
                            <input type="file" id="logo" name="img" class="form-control form-control-sm form-control-border" onchange="displayImg(this)" accept="image/png, image/jpeg">
                        </div>
                        <div class="form-group col-md-6 text-center">
                            <img src="<?= e(validate_image($avatar ?? '')) ?>" alt="Profile Avatar" id="cimg" class="border border-gray img-thumbnail">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="oldpassword" class="control-label">Enter Current Password</label>
                            <div class="input-group input-group-sm">
                                <input type="password" id="oldpassword" name="oldpassword" class="form-control form-control-sm form-control-border" required>
                                <div class="input-group-append bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
                                    <span class="input-group-text bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
                                        <a href="javascript:void(0)" class="text-reset text-decoration-none pass_view"><i class="fa fa-eye-slash"></i></a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card-footer text-center">
            <button class="btn btn-sm btn-primary" form="manage-user">Update</button>
        </div>
    </div>
</div>
<script>
    function displayImg(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#cimg').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            $('#cimg').attr('src', <?= json_encode(validate_image($avatar ?? '')) ?>);
        }
    }
    $(function(){
        $('.pass_view').click(function(){
            var _el = $(this).closest('.input-group');
            var type = _el.find('input').attr('type');
            if (type === 'password') {
                _el.find('input').attr('type','text').focus();
                $(this).find('i.fa').removeClass('fa-eye-slash').addClass('fa-eye');
            } else {
                _el.find('input').attr('type','password').focus();
                $(this).find('i.fa').addClass('fa-eye-slash').removeClass('fa-eye');
            }
        });
        $('#manage-user').submit(function(e){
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
                $('html,body').scrollTop(0);
                return false;
            }
            start_loader();
            $.ajax({
                url: _base_url_ + "classes/Users.php?f=save_client",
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
                        location.reload();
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

<?php
$vendor = $conn->prepared("SELECT * FROM vendor_list WHERE id = ? LIMIT 1", [current_user_id()]);
if ($vendor && $vendor->num_rows > 0) {
    foreach ($vendor->fetch_assoc() as $k => $v) {
        if ($k !== 'password') {
            $$k = $v;
        }
    }
}
?>
<style>
	#cimg{
        width:180px;
        height:180px;
        object-fit:scale-down;
        object-position:center center;
    }
</style>
<div class="card card-outline rounded-0 card-primary shadow">
	<div class="card-header">
		<h5 class="card-title m-0"><b>My Vendor Account</b></h5>
	</div>
	<div class="card-body">
		<div class="container-fluid">
			<div id="msg"></div>
			<form action="" id="manage-user">
				<input type="hidden" name="id" value="<?= (int)current_user_id() ?>">
				<div class="row">
					<div class="form-group col-md-6">
						<label for="shop_name" class="control-label">Shop Name</label>
						<input type="text" id="shop_name" name="shop_name" class="form-control form-control-sm form-control-border" value="<?= e($shop_name ?? '') ?>" required>
					</div>
					<div class="form-group col-md-6">
						<label for="shop_owner" class="control-label">Shop Owner Fullname</label>
						<input type="text" id="shop_owner" name="shop_owner" class="form-control form-control-sm form-control-border" value="<?= e($shop_owner ?? '') ?>" required>
					</div>
					<div class="form-group col-md-6">
						<label for="contact" class="control-label">Contact #</label>
						<input type="text" id="contact" name="contact" class="form-control form-control-sm form-control-border" value="<?= e($contact ?? '') ?>" required>
					</div>
					<div class="form-group col-md-6">
						<label for="shop_type_id" class="control-label">Shop Type</label>
						<select id="shop_type_id" name="shop_type_id" class="form-control form-control-sm form-control-border" required>
							<?php
							$types = $conn->prepared("SELECT id, name FROM shop_type_list WHERE delete_flag = 0 AND status = 1 ORDER BY name ASC");
							while ($types && ($row = $types->fetch_assoc())):
							?>
							<option value="<?= (int)$row['id'] ?>" <?= isset($shop_type_id) && (int)$shop_type_id === (int)$row['id'] ? 'selected' : '' ?>><?= e($row['name']) ?></option>
							<?php endwhile; ?>
						</select>
					</div>
					<div class="form-group col-md-6">
						<label for="username" class="control-label">Username</label>
						<input type="text" id="username" name="username" class="form-control form-control-sm form-control-border" value="<?= e($username ?? '') ?>" required>
					</div>
				</div>
				<div class="row">
					<div class="form-group col-md-6">
						<label for="password" class="control-label">New Password</label>
						<input type="password" id="password" name="password" class="form-control form-control-sm form-control-border">
					</div>
					<div class="form-group col-md-6">
						<label for="cpassword" class="control-label">Confirm New Password</label>
						<input type="password" id="cpassword" class="form-control form-control-sm form-control-border">
					</div>
					<div class="col-12 mb-2">
						<small class="text-muted">Leave New Password blank if you don't wish to update it.</small>
					</div>
				</div>
				<div class="row">
					<div class="form-group col-md-6">
						<label for="logo" class="control-label">Shop Logo</label>
						<input type="file" id="logo" name="img" class="form-control form-control-sm form-control-border" onchange="displayImg(this)" accept="image/png, image/jpeg">
					</div>
					<div class="form-group col-md-6 text-center">
						<img src="<?= e(validate_image($avatar ?? '')) ?>" alt="Shop Logo" id="cimg" class="border border-gray img-thumbnail">
					</div>
				</div>
				<div class="row">
					<div class="form-group col-md-6">
						<label for="oldpassword" class="control-label">Current Password</label>
						<input type="password" id="oldpassword" name="oldpassword" class="form-control form-control-sm form-control-border" required>
					</div>
				</div>
			</form>
		</div>
	</div>
	<div class="card-footer">
		<button class="btn btn-sm btn-primary" form="manage-user">Update</button>
	</div>
</div>
<script>
	function displayImg(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function (e) { $('#cimg').attr('src', e.target.result); };
			reader.readAsDataURL(input.files[0]);
		}
	}
	$(function(){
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
					end_loader();
				}
			});
		});
	});
</script>

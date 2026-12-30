<?php
$vendorId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$found = false;
if ($vendorId > 0) {
    $vendor = $conn->prepared("SELECT * FROM vendor_list WHERE id = ?", [$vendorId]);
    if ($vendor && $vendor->num_rows > 0) {
        $found = true;
        foreach ($vendor->fetch_assoc() as $k => $v) {
            if ($k !== 'password') {
                $$k = $v;
            }
        }
    }
}
if (!$found) {
    echo '<script>alert("Unknown Vendor"); location.replace("./?page=vendors");</script>';
    exit;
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
		<div class="card-body">
			<div class="container-fluid">
				<div id="msg"></div>
				<form action="" id="manage-user">
					<input type="hidden" name="id" value="<?= (int)$vendorId ?>">
					<div class="row">
						<div class="form-group col-md-6">
							<label for="shop_name" class="control-label">Shop Name</label>
							<input type="text" id="shop_name" autofocus name="shop_name" class="form-control form-control-sm form-control-border" value="<?= e($shop_name ?? '') ?>" required>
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
								<option value="" disabled>Select Shop Type</option>
								<?php
								$types = $conn->prepared(
									"SELECT * FROM shop_type_list WHERE (delete_flag = 0 AND status = 1) OR id = ? ORDER BY name ASC",
									[(int)($shop_type_id ?? 0)]
								);
								while ($types && ($row = $types->fetch_assoc())):
								?>
								<option value="<?= (int)$row['id'] ?>" <?= isset($shop_type_id) && (int)$shop_type_id === (int)$row['id'] ? 'selected' : '' ?>><?= e($row['name']) ?></option>
								<?php endwhile; ?>
							</select>
						</div>
					</div>
					<div class="row">
						<div class="form-group col-md-6">
							<label for="username" class="control-label">Username</label>
							<input type="text" id="username" name="username" class="form-control form-control-sm form-control-border" value="<?= e($username ?? '') ?>" required>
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
							<label for="cpassword" class="control-label">Confirm New Password</label>
							<div class="input-group input-group-sm">
								<input type="password" id="cpassword" class="form-control form-control-sm form-control-border">
								<div class="input-group-append bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
									<span class="input-group-text bg-transparent border-top-0 border-left-0 border-right-0 rounded-0">
										<a href="javascript:void(0)" class="text-reset text-decoration-none pass_view"><i class="fa fa-eye-slash"></i></a>
									</span>
								</div>
							</div>
						</div>
						<div class="col-12 mb-2"><small class="text-muted">Leave the New Password Field Blank if you don't wish to update it.</small></div>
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
						<div class="form-group col-md-4">
							<label for="status" class="control-label">Status</label>
							<select id="status" name="status" class="form-control form-control-sm form-control-border" required>
								<option value="1" <?= isset($status) && (int)$status === 1 ? 'selected' : '' ?>>Active</option>
								<option value="0" <?= isset($status) && (int)$status === 0 ? 'selected' : '' ?>>Inactive</option>
							</select>
						</div>
					</div>
				</form>
			</div>
		</div>
		<div class="card-footer">
			<button class="btn btn-sm btn-primary" form="manage-user">Update</button>
			<a class="btn btn-sm btn-secondary" href="./?page=vendors">Cancel</a>
		</div>
	</div>
</div>
<script>
	function displayImg(input) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) { $('#cimg').attr('src', e.target.result); };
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
						location.href = "./?page=vendors";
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

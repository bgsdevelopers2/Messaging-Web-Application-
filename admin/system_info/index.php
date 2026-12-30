<?php if ($_settings->chk_flashdata('success')): ?>
<script>
	$(function(){ alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success'); });
</script>
<?php endif; ?>
<style>
	img#cimg{
		height: 15vh;
		width: 15vh;
		object-fit: cover;
		border-radius: 100%;
	}
	img#cimg2{
		height: 40vh;
		width: 100%;
		object-fit: contain;
	}
</style>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-header">
			<h5 class="card-title">System Information</h5>
		</div>
		<div class="card-body">
			<form action="" id="system-frm">
				<div id="msg" class="form-group"></div>
				<div class="form-group">
					<label for="name" class="control-label">System Name</label>
					<input type="text" class="form-control form-control-sm" name="name" id="name" value="<?= e($_settings->info('name')) ?>">
				</div>
				<div class="form-group">
					<label for="short_name" class="control-label">System Short Name</label>
					<input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="<?= e($_settings->info('short_name')) ?>">
				</div>
				<div class="form-group">
					<label class="control-label">Welcome Content</label>
					<textarea name="content[welcome]" cols="30" rows="4" class="form-control"><?= is_file(base_app . 'welcome.html') ? e(file_get_contents(base_app . 'welcome.html')) : '' ?></textarea>
				</div>
				<div class="form-group">
					<label class="control-label">About Us Content</label>
					<textarea name="content[about]" cols="30" rows="4" class="form-control"><?= is_file(base_app . 'about.html') ? e(file_get_contents(base_app . 'about.html')) : '' ?></textarea>
				</div>
				<div class="form-group">
					<label class="control-label">System Logo</label>
					<div class="custom-file">
						<input type="file" class="custom-file-input rounded-circle" id="customFileLogo" name="img" onchange="displayImg(this,$(this))" accept="image/png, image/jpeg">
						<label class="custom-file-label" for="customFileLogo">Choose file</label>
					</div>
				</div>
				<div class="form-group d-flex justify-content-center">
					<img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="" id="cimg" class="img-fluid img-thumbnail">
				</div>
				<div class="form-group">
					<label class="control-label">Website Cover</label>
					<div class="custom-file">
						<input type="file" class="custom-file-input rounded-circle" id="customFileCover" name="cover" onchange="displayImg2(this,$(this))" accept="image/png, image/jpeg">
						<label class="custom-file-label" for="customFileCover">Choose file</label>
					</div>
				</div>
				<div class="form-group d-flex justify-content-center">
					<img src="<?= e(validate_image($_settings->info('cover'))) ?>" alt="" id="cimg2" class="img-fluid img-thumbnail">
				</div>
			</form>
		</div>
		<div class="card-footer">
			<button class="btn btn-sm btn-primary" form="system-frm">Update</button>
		</div>
	</div>
</div>
<script>
	function displayImg(input, _this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	$('#cimg').attr('src', e.target.result);
	        	_this.siblings('.custom-file-label').html(input.files[0].name);
	        };
	        reader.readAsDataURL(input.files[0]);
	    }
	}
	function displayImg2(input, _this) {
	    if (input.files && input.files[0]) {
	        var reader = new FileReader();
	        reader.onload = function (e) {
	        	_this.siblings('.custom-file-label').html(input.files[0].name);
	        	$('#cimg2').attr('src', e.target.result);
	        };
	        reader.readAsDataURL(input.files[0]);
	    }
	}
</script>

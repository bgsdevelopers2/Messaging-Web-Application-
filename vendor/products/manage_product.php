<?php
require_once('./../../config.php');
require_page_role([2], 'vendor/login.php');

$vendorId = current_user_id();
$prodId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($prodId > 0) {
    $qry = $conn->prepared(
        "SELECT * FROM product_list WHERE id = ? AND vendor_id = ? AND delete_flag = 0",
        [$prodId, $vendorId]
    );
    if ($qry && $qry->num_rows > 0) {
        foreach ($qry->fetch_assoc() as $k => $v) {
            $$k = $v;
        }
    } else {
?>
        <center>Unknown Product</center>
        <style>#uni_modal .modal-footer{display:none}</style>
        <div class="text-right mt-3">
            <button class="btn btn-default bg-gradient-dark btn-flat btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
        </div>
<?php
        exit;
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
<div class="container-fluid">
	<form action="" id="product-form">
		<input type="hidden" name="id" value="<?= isset($id) ? (int)$id : '' ?>">
		<input type="hidden" name="vendor_id" value="<?= (int)$vendorId ?>">
		<div class="row">
			<div class="form-group col-md-6">
				<label for="name" class="control-label">Product Name</label>
				<input name="name" id="name" type="text" class="form-control form-control-sm form-control-border" value="<?= e($name ?? '') ?>" required>
			</div>
			<div class="form-group col-md-6">
				<label for="category_id" class="control-label">Category</label>
				<select name="category_id" id="category_id" class="custom-select custom-select-sm" required>
					<option value="" disabled <?= !isset($category_id) ? 'selected' : '' ?>>Select Category</option>
					<?php
					$cats = $conn->prepared("SELECT id, name FROM category_list WHERE vendor_id = ? AND delete_flag = 0 AND status = 1 ORDER BY name ASC", [$vendorId]);
					while ($cats && ($crow = $cats->fetch_assoc())):
					?>
					<option value="<?= (int)$crow['id'] ?>" <?= isset($category_id) && (int)$category_id === (int)$crow['id'] ? 'selected' : '' ?>><?= e($crow['name']) ?></option>
					<?php endwhile; ?>
				</select>
			</div>
			<div class="form-group col-md-6">
				<label for="price" class="control-label">Price</label>
				<input name="price" id="price" type="number" step="0.01" min="0" class="form-control form-control-sm form-control-border text-right" value="<?= isset($price) ? e($price) : '0.00' ?>" required>
			</div>
			<div class="form-group col-md-6">
				<label for="status" class="control-label">Status</label>
				<select name="status" id="status" class="custom-select custom-select-sm" required>
					<option value="1" <?= !isset($status) || (int)$status === 1 ? 'selected' : '' ?>>Active</option>
					<option value="0" <?= isset($status) && (int)$status === 0 ? 'selected' : '' ?>>Inactive</option>
				</select>
			</div>
		</div>
		<div class="form-group">
			<label for="description" class="control-label">Description</label>
			<textarea name="description" id="description" rows="4" class="form-control form-control-sm rounded-0" required><?= e(isset($description) ? strip_tags(html_entity_decode((string)$description)) : '') ?></textarea>
		</div>
		<div class="row">
			<div class="form-group col-md-6">
				<label for="customFile" class="control-label">Product Image</label>
				<input type="file" id="customFile" name="img" class="form-control form-control-sm" onchange="displayImg(this)" accept="image/png, image/jpeg">
			</div>
			<div class="form-group col-md-6 text-center">
				<img src="<?= e(validate_image($image_path ?? '')) ?>" alt="Product Image" id="cimg" class="border border-gray img-thumbnail">
			</div>
		</div>
	</form>
</div>
<script>
	function displayImg(input) {
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function (e) { $('#cimg').attr('src', e.target.result); };
			reader.readAsDataURL(input.files[0]);
		}
	}
	$(document).ready(function(){
		$('#uni_modal #product-form').submit(function(e){
			e.preventDefault();
			var _this = $(this);
			$('.err-msg').remove();
			if (_this[0].checkValidity() === false) {
				_this[0].reportValidity();
				return false;
			}
			var el = $('<div>').addClass("alert err-msg").hide();
			start_loader();
			$.ajax({
				url: _base_url_ + "classes/Master.php?f=save_product",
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

<?php
require_once('./../../config.php');
require_page_role([2], 'vendor/login.php');

$catId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($catId > 0) {
    $qry = $conn->prepared(
        "SELECT * FROM category_list WHERE id = ? AND vendor_id = ? AND delete_flag = 0",
        [$catId, current_user_id()]
    );
    if ($qry && $qry->num_rows > 0) {
        foreach ($qry->fetch_assoc() as $k => $v) {
            $$k = $v;
        }
    } else {
?>
        <center>Unknown Category</center>
        <style>#uni_modal .modal-footer{display:none}</style>
        <div class="text-right mt-3">
            <button class="btn btn-default bg-gradient-dark btn-flat btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
        </div>
<?php
        exit;
    }
}
?>
<div class="container-fluid">
	<form action="" id="category-form">
		<input type="hidden" name="id" value="<?= isset($id) ? (int)$id : '' ?>">
		<input type="hidden" name="vendor_id" value="<?= (int)current_user_id() ?>">
		<div class="form-group">
			<label for="name" class="control-label">Name</label>
			<input name="name" id="name" type="text" class="form-control form-control-sm form-control-border" value="<?= e($name ?? '') ?>" required>
		</div>
		<div class="form-group">
			<label for="description" class="control-label">Description</label>
			<textarea name="description" id="description" rows="4" class="form-control form-control-sm rounded-0" required><?= e($description ?? '') ?></textarea>
		</div>
		<div class="form-group">
			<label for="status" class="control-label">Status</label>
			<select name="status" id="status" class="custom-select" required>
				<option value="1" <?= isset($status) && (int)$status === 1 ? 'selected' : '' ?>>Active</option>
				<option value="0" <?= isset($status) && (int)$status === 0 ? 'selected' : '' ?>>Inactive</option>
			</select>
		</div>
	</form>
</div>
<script>
	$(document).ready(function(){
		$('#uni_modal #category-form').submit(function(e){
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
				url: _base_url_ + "classes/Master.php?f=save_category",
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
					$("html, body").scrollTop(0);
					end_loader();
				}
			});
		});
	});
</script>

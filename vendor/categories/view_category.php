<?php
require_once('./../../config.php');
require_page_role([2], 'vendor/login.php');

$catId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$found = false;
if ($catId > 0) {
    $qry = $conn->prepared(
        "SELECT * FROM category_list WHERE id = ? AND vendor_id = ? AND delete_flag = 0",
        [$catId, current_user_id()]
    );
    if ($qry && $qry->num_rows > 0) {
        $found = true;
        foreach ($qry->fetch_assoc() as $k => $v) {
            $$k = $v;
        }
    }
}
if (!$found):
?>
    <center>Unknown Category</center>
    <style>#uni_modal .modal-footer{display:none}</style>
    <div class="text-right mt-3">
        <button class="btn btn-default bg-gradient-dark btn-flat btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
<?php
    exit;
endif;
?>
<style>#uni_modal .modal-footer{display:none}</style>
<div class="container-fluid">
	<dl>
        <dt class="text-muted">Category</dt>
        <dd class="pl-3"><?= e($name ?? '') ?></dd>
        <dt class="text-muted">Description</dt>
        <dd class="pl-3"><?= e($description ?? '') ?></dd>
        <dt class="text-muted">Status</dt>
        <dd class="pl-3">
            <?php if ((int)($status ?? 0) === 1): ?>
                <span class="badge badge-success bg-gradient-success px-3 rounded-pill">Active</span>
            <?php else: ?>
                <span class="badge badge-danger bg-gradient-danger px-3 rounded-pill">Inactive</span>
            <?php endif; ?>
        </dd>
    </dl>
	<div class="clear-fix mb-3"></div>
	<div class="text-right">
		<button class="btn btn-default bg-gradient-dark btn-sm btn-flat" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
	</div>
</div>

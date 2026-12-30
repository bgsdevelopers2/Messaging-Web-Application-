<?php
require_once('./../../config.php');
require_page_role([1], 'admin/login.php');

$prodId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$found = false;
if ($prodId > 0) {
    $qry = $conn->prepared(
        "SELECT p.*, c.name AS category, v.code, v.shop_name AS vendor
         FROM product_list p
         INNER JOIN category_list c ON p.category_id = c.id
         INNER JOIN vendor_list v ON p.vendor_id = v.id
         WHERE p.id = ? AND p.delete_flag = 0",
        [$prodId]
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
    <center>Unknown Product</center>
    <style>#uni_modal .modal-footer{display:none}</style>
    <div class="text-right mt-3">
        <button class="btn btn-default bg-gradient-dark btn-flat btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
<?php
    exit;
endif;
?>
<style>
	#uni_modal .modal-footer{display:none}
	#prod-img-view{
		width:15em;
		max-height:15em;
		object-fit:scale-down;
		object-position:center center;
	}
</style>
<div class="container-fluid">
	<center><img src="<?= e(validate_image($image_path ?? '')) ?>" alt="Product Image" class="img-thumbnail p-0 bg-gradient-gray" id="prod-img-view"></center>
	<dl class="mt-3">
		<dt class="text-muted">Vendor</dt>
        <dd class="pl-3"><?= e(($code ?? '') . ' - ' . ($vendor ?? '')) ?></dd>
        <dt class="text-muted">Product</dt>
        <dd class="pl-3"><?= e($name ?? '') ?></dd>
        <dt class="text-muted">Category</dt>
        <dd class="pl-3"><?= e($category ?? '') ?></dd>
		<dt class="text-muted">Price</dt>
        <dd class="pl-3"><?= e(format_num($price ?? 0, 2)) ?></dd>
        <dt class="text-muted">Description</dt>
        <dd class="pl-3"><?= strip_tags(html_entity_decode((string)($description ?? '')), '<p><br><b><strong><i><em><ul><ol><li>') ?></dd>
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

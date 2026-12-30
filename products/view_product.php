<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
if ($id > 0) {
    $qry = $conn->prepared(
        "SELECT p.*, v.shop_name AS vendor, v.code AS vcode, c.name AS category
         FROM product_list p
         INNER JOIN vendor_list v ON p.vendor_id = v.id
         INNER JOIN category_list c ON p.category_id = c.id
         WHERE p.id = ? AND p.delete_flag = 0 AND p.status = 1 AND v.delete_flag = 0 AND v.status = 1
         LIMIT 1",
        [$id]
    );
    if ($qry && $qry->num_rows > 0) {
        $product = $qry->fetch_assoc();
    }
}
?>
<div class="content py-3">
    <?php if (!$product): ?>
        <div class="card card-outline card-danger shadow rounded-0">
            <div class="card-body text-center py-5">
                <h4>Product Not Found</h4>
                <p class="text-muted">The product you are looking for is unavailable or has been removed.</p>
                <a href="./?page=products" class="btn btn-primary btn-sm btn-flat">Back to Products</a>
            </div>
        </div>
    <?php else: ?>
        <div class="card card-outline card-primary shadow rounded-0">
            <div class="card-header">
                <h4 class="card-title m-0"><b><?= e($product['name']) ?></b></h4>
                <div class="card-tools">
                    <a href="./?page=products" class="btn btn-default border btn-sm btn-flat"><i class="fa fa-angle-left"></i> Back to List</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5 text-center mb-3">
                        <img src="<?= e(validate_image($product['image_path'])) ?>" alt="<?= e($product['name']) ?>" class="img-fluid img-thumbnail bg-gradient-gray" style="max-height: 360px; object-fit: contain;">
                    </div>
                    <div class="col-md-7">
                        <h3><b><?= e($product['name']) ?></b></h3>
                        <p class="text-muted mb-1">Vendor: <b><?= e($product['vcode'] . ' - ' . $product['vendor']) ?></b></p>
                        <p class="text-muted mb-3">Category: <b><?= e($product['category']) ?></b></p>
                        <h4 class="text-primary font-weight-bold mb-3"><?= e(format_num($product['price'], 2)) ?></h4>
                        <div class="mb-4">
                            <?= strip_tags(html_entity_decode((string)$product['description']), '<p><br><b><strong><i><em><ul><ol><li>') ?>
                        </div>
                        <?php if (current_login_type() === 3 && current_user_id() > 0): ?>
                            <form id="add-to-cart-frm">
                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                <div class="form-row align-items-end">
                                    <div class="col-auto">
                                        <label for="quantity" class="control-label">Quantity</label>
                                        <input type="number" name="quantity" id="quantity" value="1" min="1" step="1" class="form-control form-control-sm rounded-0" style="width: 100px;" required>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-cart-plus"></i> Add to Cart</button>
                                    </div>
                                </div>
                            </form>
                        <?php else: ?>
                            <a href="./login.php" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-sign-in-alt"></i> Login as Client to Order</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $(function(){
                $('#add-to-cart-frm').submit(function(e){
                    e.preventDefault();
                    var _this = $(this);
                    $('.err-msg').remove();
                    start_loader();
                    $.ajax({
                        url: _base_url_ + 'classes/Master.php?f=add_to_cart',
                        method: 'POST',
                        data: _this.serialize(),
                        dataType: 'json',
                        error: function(err){
                            console.error(err);
                            alert_toast('An error occurred.', 'error');
                            end_loader();
                        },
                        success: function(resp){
                            if (typeof resp === 'object' && resp.status === 'success') {
                                location.reload();
                            } else {
                                alert_toast((resp && resp.msg) ? resp.msg : 'Failed to add product to cart.', 'error');
                                end_loader();
                            }
                        }
                    });
                });
            });
        </script>
    <?php endif; ?>
</div>

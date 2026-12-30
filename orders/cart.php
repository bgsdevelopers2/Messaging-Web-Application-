<?php
require_page_role([3], 'login.php');
$clientId = current_user_id();
?>
<style>
    .prod-img{
        width:calc(100%);
        height:auto;
        max-height: 10em;
        object-fit:scale-down;
        object-position:center center;
    }
</style>
<div class="content py-3">
    <div id="msg"></div>
    <div class="card card-outline card-primary rounded-0 shadow-0">
        <div class="card-header">
            <h5 class="card-title">Cart List</h5>
        </div>
        <div class="card-body">
            <div id="cart-list">
                <div class="row">
                <?php
                $gtotal = 0;
                $vendors = $conn->prepared(
                    "SELECT DISTINCT v.* FROM vendor_list v
                     INNER JOIN product_list p ON p.vendor_id = v.id
                     INNER JOIN cart_list c ON c.product_id = p.id
                     WHERE c.client_id = ?
                     ORDER BY v.shop_name ASC",
                    [$clientId]
                );
                while ($vendors && ($vrow = $vendors->fetch_assoc())):
                ?>
                    <div class="col-12 border py-1 bg-light">
                        <span>Vendor: <b><?= e($vrow['code'] . ' - ' . $vrow['shop_name']) ?></b></span>
                    </div>
                    <div class="col-12 border p-0">
                        <?php
                        $vtotal = 0;
                        $products = $conn->prepared(
                            "SELECT c.*, p.name AS name, p.price, p.image_path
                             FROM cart_list c
                             INNER JOIN product_list p ON c.product_id = p.id
                             WHERE c.client_id = ? AND p.vendor_id = ?
                             ORDER BY p.name ASC",
                            [$clientId, (int)$vrow['id']]
                        );
                        while ($products && ($prow = $products->fetch_assoc())):
                            $total = (float)$prow['price'] * (float)$prow['quantity'];
                            $gtotal += $total;
                            $vtotal += $total;
                        ?>
                        <div class="d-flex align-items-center border p-2">
                            <div class="col-2 text-center">
                                <a href="./?page=products/view_product&id=<?= (int)$prow['product_id'] ?>"><img src="<?= e(validate_image($prow['image_path'])) ?>" alt="" class="img-center prod-img border bg-gradient-gray"></a>
                            </div>
                            <div class="col-auto flex-shrink-1 flex-grow-1">
                                <h4><b><?= e($prow['name']) ?></b></h4>
                                <div class="d-flex">
                                    <div class="col-auto px-0"><small class="text-muted">Price: </small></div>
                                    <div class="col-auto px-0 flex-shrink-1 flex-grow-1"><p class="m-0 pl-3"><small class="text-primary"><?= e(format_num($prow['price'], 2)) ?></small></p></div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="col-auto px-0"><small class="text-muted">Qty: </small></div>
                                    <div class="col-auto">
                                        <div style="width:10em">
                                            <div class="input-group input-group-sm">
                                                <div class="input-group-prepend"><button class="btn btn-primary min-qty" data-id="<?= (int)$prow['id'] ?>" type="button"><i class="fa fa-minus"></i></button></div>
                                                <input type="text" value="<?= e($prow['quantity']) ?>" class="form-control text-center" readonly="readonly">
                                                <div class="input-group-append"><button class="btn btn-primary plus-qty" data-id="<?= (int)$prow['id'] ?>" type="button"><i class="fa fa-plus"></i></button></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto flex-shrink-1 flex-grow-1">
                                        <button class="btn btn-flat btn-outline-danger btn-sm rem_item" data-id="<?= (int)$prow['id'] ?>"><i class="fa fa-times"></i> Remove</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 text-right font-weight-bold"><?= e(format_num($total, 2)) ?></div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="col-12 border mb-2">
                        <div class="d-flex">
                            <div class="col-9 text-right font-weight-bold text-muted">Total</div>
                            <div class="col-3 text-right font-weight-bold"><?= e(format_num($vtotal, 2)) ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
                    <div class="col-12 border">
                        <div class="d-flex">
                            <div class="col-9 h4 font-weight-bold text-right text-muted">Grand Total</div>
                            <div class="col-3 h4 font-weight-bold text-right"><?= e(format_num($gtotal, 2)) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="clear-fix mb-2"></div>
    <div class="text-right">
        <a href="./?page=orders/checkout" class="btn btn-flat btn-primary btn-sm"><i class="fa fa-money-bill-wave"></i> Checkout</a>
    </div>
</div>
<script>
    $(function(){
        $('.plus-qty').click(function(){
            var group = $(this).closest('.input-group');
            var qty = parseFloat(group.find('input').val()) + 1;
            group.find('input').val(qty);
            var cart_id = $(this).attr('data-id');
            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/Master.php?f=update_cart_qty',
                method: 'POST',
                data: {cart_id: cart_id, quantity: qty},
                dataType: 'json',
                error: function(){
                    alert_toast('An error occurred.', 'error');
                    end_loader();
                },
                success: function(resp){
                    if (resp && resp.status === 'success') {
                        location.reload();
                    } else {
                        alert_toast((resp && resp.msg) ? resp.msg : 'An error occurred.', 'error');
                        end_loader();
                    }
                }
            });
        });
        $('.min-qty').click(function(){
            var group = $(this).closest('.input-group');
            if (parseFloat(group.find('input').val()) <= 1) {
                return false;
            }
            var qty = parseFloat(group.find('input').val()) - 1;
            group.find('input').val(qty);
            var cart_id = $(this).attr('data-id');
            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/Master.php?f=update_cart_qty',
                method: 'POST',
                data: {cart_id: cart_id, quantity: qty},
                dataType: 'json',
                error: function(){
                    alert_toast('An error occurred.', 'error');
                    end_loader();
                },
                success: function(resp){
                    if (resp && resp.status === 'success') {
                        location.reload();
                    } else {
                        alert_toast((resp && resp.msg) ? resp.msg : 'An error occurred.', 'error');
                        end_loader();
                    }
                }
            });
        });
        $('.rem_item').click(function(){
            _conf("Are you sure to delete this item from cart list?", 'delete_cart', [$(this).attr('data-id')]);
        });
    });
    function delete_cart($id){
        start_loader();
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=delete_cart",
            method: "POST",
            data: {id: $id},
            dataType: "json",
            error: function(){
                alert_toast("An error occurred.", 'error');
                end_loader();
            },
            success: function(resp){
                if (typeof resp === 'object' && resp.status === 'success') {
                    location.reload();
                } else {
                    alert_toast("An error occurred.", 'error');
                    end_loader();
                }
            }
        });
    }
</script>

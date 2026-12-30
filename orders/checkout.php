<?php
require_page_role([3], 'login.php');
$clientId = current_user_id();
?>
<div class="content py-3">
    <div class="card card-outline card-primary shadow rounded-0">
        <div class="card-header">
            <div class="h5 card-title">Checkout</div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <form action="" id="checkout-form">
                        <div class="form-group">
                            <label for="delivery_address" class="control-label">Delivery Address</label>
                            <textarea name="delivery_address" id="delivery_address" rows="4" class="form-control rounded-0" required><?= e($_settings->userdata('address') ?? '') ?></textarea>
                        </div>
                        <div class="form-group text-right">
                            <button class="btn btn-flat btn-default btn-sm bg-navy">Place Order</button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4">
                    <div class="row" id="summary">
                    <div class="col-12 border">
                        <h2 class="text-center"><b>Summary</b></h2>
                    </div>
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
                        $vRes = $conn->prepared(
                            "SELECT COALESCE(SUM(c.quantity * p.price), 0) AS total
                             FROM cart_list c
                             INNER JOIN product_list p ON c.product_id = p.id
                             WHERE c.client_id = ? AND p.vendor_id = ?",
                            [$clientId, (int)$vrow['id']]
                        );
                        $vRow = $vRes ? $vRes->fetch_assoc() : ['total' => 0];
                        $vtotal = (float)($vRow['total'] ?? 0);
                        $gtotal += $vtotal;
                    ?>
                    <div class="col-12 border item">
                        <b class="text-muted"><small><?= e($vrow['code'] . " - " . $vrow['shop_name']) ?></small></b>
                        <div class="text-right"><b><?= e(format_num($vtotal, 2)) ?></b></div>
                    </div>
                    <?php endwhile; ?>
                    <div class="col-12 border">
                        <b class="text-muted">Grand Total</b>
                        <div class="text-right h3" id="total"><b><?= e(format_num($gtotal, 2)) ?></b></div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('#checkout-form').submit(function(e){
        e.preventDefault();
        var _this = $(this);
        if (_this[0].checkValidity() === false) {
            _this[0].reportValidity();
            return false;
        }
        if ($('#summary .item').length <= 0) {
            alert_toast("There is no order listed in the cart yet.", 'error');
            return false;
        }
        $('.pop_msg').remove();
        var el = $('<div>').addClass("alert alert-danger pop_msg").hide();
        start_loader();
        $.ajax({
            url: _base_url_ + 'classes/Master.php?f=place_order',
            method: 'POST',
            data: _this.serialize(),
            dataType: 'json',
            error: function(){
                alert_toast("An error occurred.", 'error');
                end_loader();
            },
            success: function(resp){
                if (resp && resp.status === 'success') {
                    location.replace('./?page=orders/my_orders');
                } else if (resp && resp.msg) {
                    el.text(resp.msg);
                    _this.prepend(el);
                    el.show();
                    $('html,body').scrollTop(0);
                } else {
                    el.text("An error occurred.");
                    _this.prepend(el);
                    el.show();
                    $('html,body').scrollTop(0);
                }
                end_loader();
            }
        });
    });
</script>

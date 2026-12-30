<?php
require_once('./../config.php');
require_page_role([3], 'login.php');

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$clientId = current_user_id();
$found = false;

if ($orderId > 0) {
    $qry = $conn->prepared(
        "SELECT o.*, v.shop_name, v.code AS vcode
         FROM order_list o
         INNER JOIN vendor_list v ON o.vendor_id = v.id
         WHERE o.id = ? AND o.client_id = ?",
        [$orderId, $clientId]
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
    <center>Unknown order</center>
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
    .prod-img{
        width:100%;
        height:auto;
        max-height:10em;
        object-fit:scale-down;
        object-position:center center;
    }
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-3 border bg-gradient-primary"><span>Reference Code</span></div>
        <div class="col-9 border"><span class="font-weight-bolder"><?= e($code ?? '') ?></span></div>
        <div class="col-3 border bg-gradient-primary"><span>Vendor</span></div>
        <div class="col-9 border"><span class="font-weight-bolder"><?= e(($vcode ?? '') . ' - ' . ($shop_name ?? '')) ?></span></div>
        <div class="col-3 border bg-gradient-primary"><span>Delivery Address</span></div>
        <div class="col-9 border"><span class="font-weight-bolder"><?= e($delivery_address ?? '') ?></span></div>
        <div class="col-3 border bg-gradient-primary"><span>Status</span></div>
        <div class="col-9 border"><span class="font-weight-bolder">
            <?php
                switch ((int)($status ?? -1)) {
                    case 0: echo '<span class="badge badge-secondary bg-gradient-secondary px-3 rounded-pill">Pending</span>'; break;
                    case 1: echo '<span class="badge badge-primary bg-gradient-primary px-3 rounded-pill">Confirmed</span>'; break;
                    case 2: echo '<span class="badge badge-info bg-gradient-info px-3 rounded-pill">Packed</span>'; break;
                    case 3: echo '<span class="badge badge-warning bg-gradient-warning px-3 rounded-pill">Out for Delivery</span>'; break;
                    case 4: echo '<span class="badge badge-success bg-gradient-success px-3 rounded-pill">Delivered</span>'; break;
                    case 5: echo '<span class="badge badge-danger bg-gradient-danger px-3 rounded-pill">Cancelled</span>'; break;
                    default: echo '<span class="badge badge-light bg-gradient-light border px-3 rounded-pill">N/A</span>'; break;
                }
            ?>
        </span></div>
    </div>
    <div class="clear-fix mb-2"></div>
    <div id="order-list" class="row">
    <?php
        $gtotal = 0;
        $products = $conn->prepared(
            "SELECT o.*, p.name AS name, p.image_path
             FROM order_items o
             INNER JOIN product_list p ON o.product_id = p.id
             WHERE o.order_id = ?
             ORDER BY p.name ASC",
            [$orderId]
        );
        while ($products && ($prow = $products->fetch_assoc())):
            $total = (float)$prow['price'] * (float)$prow['quantity'];
            $gtotal += $total;
    ?>
        <div class="col-12 border">
            <div class="d-flex align-items-center p-2">
                <div class="col-2 text-center">
                    <a href="./?page=products/view_product&id=<?= (int)$prow['product_id'] ?>"><img src="<?= e(validate_image($prow['image_path'])) ?>" alt="" class="img-center prod-img border bg-gradient-gray"></a>
                </div>
                <div class="col-auto flex-shrink-1 flex-grow-1">
                    <h4><b><?= e($prow['name']) ?></b></h4>
                    <div class="d-flex">
                        <div class="col-auto px-0"><small class="text-muted">Price: </small></div>
                        <div class="col-auto px-0 flex-shrink-1 flex-grow-1"><p class="m-0 pl-3"><small class="text-primary"><?= e(format_num($prow['price'], 2)) ?></small></p></div>
                    </div>
                    <div class="d-flex">
                        <div class="col-auto px-0"><small class="text-muted">Qty: </small></div>
                        <div class="col-auto px-0 flex-shrink-1 flex-grow-1"><p class="m-0 pl-3"><small class="text-primary"><?= e(format_num($prow['quantity'])) ?></small></p></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
        <div class="col-12 border">
            <div class="d-flex">
                <div class="col-9 h4 font-weight-bold text-right text-muted">Total</div>
                <div class="col-3 h4 font-weight-bold text-right"><?= e(format_num($gtotal, 2)) ?></div>
            </div>
        </div>
    </div>
    <div class="clear-fix mb-3"></div>
    <div class="text-right">
        <?php if (isset($status) && (int)$status === 0): ?>
            <button class="btn btn-default bg-gradient-danger text-light btn-sm btn-flat" type="button" id="cancel_order">Cancel Order</button>
        <?php endif; ?>
        <button class="btn btn-default bg-gradient-dark text-light btn-sm btn-flat" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
</div>
<script>
    $(function(){
        $('#cancel_order').click(function(){
            _conf("Are you sure to cancel this order?", "cancel_order", [<?= (int)$orderId ?>]);
        });
    });
    function cancel_order($id){
        start_loader();
        $.ajax({
            url: _base_url_ + "classes/Master.php?f=cancel_order",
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
                    alert_toast((resp && resp.msg) ? resp.msg : "An error occurred.", 'error');
                    end_loader();
                }
            }
        });
    }
</script>

<?php
require_once('./../../config.php');
require_page_role([2], 'vendor/login.php');

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$found = false;
if ($orderId > 0) {
    $qry = $conn->prepared(
        "SELECT id, status FROM order_list WHERE id = ? AND vendor_id = ?",
        [$orderId, current_user_id()]
    );
    if ($qry && $qry->num_rows > 0) {
        $found = true;
        $row = $qry->fetch_assoc();
        $status = (int)$row['status'];
    }
}
if (!$found):
?>
    <center>Unknown Order</center>
    <style>#uni_modal .modal-footer{display:none}</style>
    <div class="text-right mt-3">
        <button class="btn btn-default bg-gradient-dark btn-flat btn-sm" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
<?php
    exit;
endif;
?>
<div class="container-fluid">
    <form action="" id="update-status-form">
        <input type="hidden" name="id" value="<?= (int)$orderId ?>">
        <div class="form-group">
            <label for="status" class="control-label">Status</label>
            <select name="status" id="status" class="custom-select" required>
                <option value="0" <?= $status === 0 ? 'selected' : '' ?>>Pending</option>
                <option value="1" <?= $status === 1 ? 'selected' : '' ?>>Confirmed</option>
                <option value="2" <?= $status === 2 ? 'selected' : '' ?>>Packed</option>
                <option value="3" <?= $status === 3 ? 'selected' : '' ?>>Out for Delivery</option>
                <option value="4" <?= $status === 4 ? 'selected' : '' ?>>Delivered</option>
                <option value="5" <?= $status === 5 ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
        <div class="text-right">
            <button class="btn btn-primary btn-sm btn-flat" type="submit">Update Status</button>
            <button class="btn btn-secondary btn-sm btn-flat" type="button" data-dismiss="modal">Cancel</button>
        </div>
    </form>
</div>
<script>
    $(function(){
        $('#update-status-form').submit(function(e){
            e.preventDefault();
            var _this = $(this);
            $('.err-msg').remove();
            var el = $('<div>').addClass('alert err-msg').hide();
            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/Master.php?f=update_status',
                method: 'POST',
                data: _this.serialize(),
                dataType: 'json',
                error: function(){
                    el.addClass('alert-danger').text('An error occurred.');
                    _this.prepend(el);
                    el.show();
                    end_loader();
                },
                success: function(resp){
                    if (typeof resp === 'object' && resp.status === 'success') {
                        location.reload();
                    } else {
                        el.addClass('alert-danger').text((resp && resp.msg) ? resp.msg : 'Failed to update status.');
                        _this.prepend(el);
                        el.show();
                        end_loader();
                    }
                }
            });
        });
    });
</script>

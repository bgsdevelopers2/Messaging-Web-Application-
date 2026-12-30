<?php
require_once('../config.php');

$allowedPages = [
    'home',
    'products',
    'orders',
    'vendors',
    'vendors/manage_vendor',
    'clients',
    'clients/manage_client',
    'reports/order_reports',
    'shop_types',
    'user',
    'user/list',
    'user/manage_user',
    'system_info',
];

$adminOnlyPages = [
    'shop_types',
    'user/list',
    'user/manage_user',
    'system_info',
];

$rawPage = isset($_GET['page']) ? (string)$_GET['page'] : 'home';
$page = resolve_allowed_page($rawPage, $allowedPages, 'home');
if ($page !== null && in_array($page, $adminOnlyPages, true) && current_admin_type() !== 1) {
    $page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once('inc/header.php'); ?>
<body class="sidebar-mini layout-fixed control-sidebar-slide-open layout-navbar-fixed sidebar-mini-md sidebar-mini-xs" style="height: auto;">
<div class="wrapper">
  <?php require_once('inc/topBarNav.php'); ?>
  <?php require_once('inc/navigation.php'); ?>
  <?php if ($_settings->chk_flashdata('success')): ?>
    <script>
      $(function(){
        alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success');
      });
    </script>
  <?php endif; ?>
  <div class="content-wrapper pt-3" style="min-height: 567.854px;">
    <section class="content">
      <div class="container-fluid">
        <?php
          if ($page === null) {
              include '404.html';
          } elseif (is_dir($page) && is_file($page . '/index.php')) {
              include $page . '/index.php';
          } elseif (is_file($page . '.php')) {
              include $page . '.php';
          } else {
              include '404.html';
          }
        ?>
      </div>
    </section>

    <div class="modal fade" id="uni_modal" role="dialog">
      <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
        <div class="modal-content rounded-0">
          <div class="modal-header rounded-0">
            <h5 class="modal-title"></h5>
          </div>
          <div class="modal-body rounded-0"></div>
          <div class="modal-footer rounded-0">
            <button type="button" class="btn btn-sm btn-flat btn-primary" id="submit" onclick="$('#uni_modal form').submit()">Save</button>
            <button type="button" class="btn btn-sm btn-flat btn-secondary" data-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="uni_modal_right" role="dialog">
      <div class="modal-dialog modal-full-height modal-md" role="document">
        <div class="modal-content">
          <div class="modal-header rounded-0">
            <h5 class="modal-title"></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span class="fa fa-arrow-right"></span>
            </button>
          </div>
          <div class="modal-body rounded-0"></div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="viewer_modal" role="dialog">
      <div class="modal-dialog modal-md" role="document">
        <div class="modal-content rounded-0">
          <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
          <img src="" alt="">
        </div>
      </div>
    </div>

    <div class="modal fade" id="confirm_modal" role="dialog">
      <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
        <div class="modal-content">
          <div class="modal-header rounded-0">
            <h5 class="modal-title">Confirmation</h5>
          </div>
          <div class="modal-body rounded-0">
            <div id="delete_content"></div>
          </div>
          <div class="modal-footer rounded-0">
            <button type="button" class="btn btn-sm btn-flat btn-primary" id="confirm" onclick="">Continue</button>
            <button type="button" class="btn btn-sm btn-flat btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php require_once('inc/footer.php'); ?>
</body>
</html>

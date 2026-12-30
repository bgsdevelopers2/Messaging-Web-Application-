<?php
require_once('./config.php');

$allowedPages = [
    'home',
    'about',
    'products',
    'products/view_product',
    'manage_account',
    'orders/cart',
    'orders/checkout',
    'orders/my_orders',
];

$protectedClientPages = [
    'manage_account',
    'orders/cart',
    'orders/checkout',
    'orders/my_orders',
];

$rawPage = isset($_GET['page']) ? (string)$_GET['page'] : 'home';
$page = resolve_allowed_page($rawPage, $allowedPages, 'home');

if ($page !== null && in_array($page, $protectedClientPages, true)) {
    require_page_role([3], 'login.php');
}
?>
<!DOCTYPE html>
<html lang="en" class="" style="height: auto;">
<?php require_once('inc/header.php'); ?>
<body class="layout-top-nav layout-fixed layout-navbar-fixed" style="height: auto;">
<style>
  #header{
    height:70vh;
    width:calc(100%);
    position:relative;
    top:-1em;
  }
  #header:before{
    content:"";
    position:absolute;
    height:calc(100%);
    width:calc(100%);
    background-image:url('<?= e(validate_image($_settings->info("cover"))) ?>');
    background-size:cover;
    background-repeat:no-repeat;
    background-position: center center;
  }
  #header>div{
    position:absolute;
    height:calc(100%);
    width:calc(100%);
    z-index:2;
  }
  #top-Nav a.nav-link.active {
      color: #343a40;
      font-weight: 900;
      position: relative;
  }
  #top-Nav a.nav-link.active:before {
    content: "";
    position: absolute;
    border-bottom: 2px solid #343a40;
    width: 33.33%;
    left: 33.33%;
    bottom: 0;
  }
  @media (max-width:760px){
    #top-Nav a.nav-link.active {
      background: #343a40db;
      color: #fff;
    }
    #top-Nav a.nav-link.active:before {
      content: "";
      position: absolute;
      border-bottom: 2px solid #343a40;
      width: 100%;
      left: 0;
      bottom: 0;
    }
    h1.w-100.text-center.site-title.px-5{
      font-size:2.5em !important;
    }
  }
</style>
<div class="wrapper">
  <?php require_once('inc/topBarNav.php'); ?>
  <?php if ($_settings->chk_flashdata('success')): ?>
    <script>
      $(function(){
        alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success');
      });
    </script>
  <?php endif; ?>
  <div class="content-wrapper pt-5">
    <?php if ($page === 'home' || $page === 'about'): ?>
      <div id="header" class="shadow mb-4">
        <div class="d-flex justify-content-center h-100 w-100 align-items-center flex-column px-3">
          <h1 class="w-100 text-center site-title px-5"><?= e($_settings->info('name')) ?></h1>
        </div>
      </div>
    <?php endif; ?>
    <section class="content">
      <div class="container">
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

    <div class="modal fade rounded-0" id="uni_modal" role="dialog">
      <div class="modal-dialog modal-md modal-dialog-centered rounded-0" role="document">
        <div class="modal-content rounded-0">
          <div class="modal-header rounded-0">
            <h5 class="modal-title"></h5>
          </div>
          <div class="modal-body rounded-0"></div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="submit" onclick="$('#uni_modal form').submit()">Save</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade rounded-0" id="confirm_modal" role="dialog">
      <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header rounded-0">
            <h5 class="modal-title">Confirmation</h5>
          </div>
          <div class="modal-body rounded-0">
            <div id="delete_content"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="confirm" onclick="">Continue</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade rounded-0" id="uni_modal_right" role="dialog">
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
        <div class="modal-content">
          <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
          <img src="" alt="">
        </div>
      </div>
    </div>
  </div>
  <?php require_once('inc/footer.php'); ?>
</body>
</html>

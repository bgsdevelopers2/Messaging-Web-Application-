<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand">
  <a href="<?= e(base_url) ?>vendor/" class="brand-link bg-primary text-sm">
    <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="Store Logo" class="brand-image img-circle elevation-3" style="opacity: .8;width: 1.6rem;height: 1.6rem;max-height: unset">
    <span class="brand-text font-weight-light"><?= e($_settings->info('short_name')) ?></span>
  </a>
  <div class="sidebar">
    <nav class="mt-4">
      <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="<?= e(base_url) ?>vendor/" class="nav-link nav-home">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>vendor/?page=categories" class="nav-link nav-categories">
            <i class="nav-icon fas fa-th-list"></i>
            <p>Category List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>vendor/?page=products" class="nav-link nav-products">
            <i class="nav-icon fas fa-boxes"></i>
            <p>Product List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>vendor/?page=orders" class="nav-link nav-orders">
            <i class="nav-icon fas fa-list"></i>
            <p>Order List</p>
          </a>
        </li>
        <li class="nav-header">Reports</li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>vendor/?page=reports/order_reports" class="nav-link nav-reports_order_reports">
            <i class="nav-icon fas fa-calendar"></i>
            <p>Monthly Order Report</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
<script>
  $(document).ready(function(){
    var page = <?= json_encode(isset($_GET['page']) ? (string)$_GET['page'] : 'home') ?>;
    page = page.replace(/\//g, '_');
    if ($('.nav-link.nav-' + page).length > 0) {
      $('.nav-link.nav-' + page).addClass('active');
    }
  });
</script>

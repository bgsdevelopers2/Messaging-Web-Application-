<aside class="main-sidebar sidebar-dark-primary elevation-4 sidebar-no-expand">
  <a href="<?= e(base_url) ?>admin/" class="brand-link bg-primary text-sm">
    <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="Store Logo" class="brand-image img-circle elevation-3" style="opacity: .8;width: 1.6rem;height: 1.6rem;max-height: unset">
    <span class="brand-text font-weight-light"><?= e($_settings->info('short_name')) ?></span>
  </a>
  <div class="sidebar os-host os-theme-light os-host-overflow os-host-overflow-y os-host-resize-disabled os-host-transition os-host-scrollbar-horizontal-hidden">
    <div class="os-padding">
      <div class="os-viewport os-viewport-native-scrollbars-invisible" style="overflow-y: scroll;">
        <div class="os-content" style="padding: 0px 8px; height: 100%; width: 100%;">
          <div class="clearfix"></div>
          <nav class="mt-4">
            <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child" data-widget="treeview" role="menu" data-accordion="false">
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/" class="nav-link nav-home">
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=products" class="nav-link nav-products">
                  <i class="nav-icon fas fa-boxes"></i>
                  <p>Product List</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=orders" class="nav-link nav-orders">
                  <i class="nav-icon fas fa-list"></i>
                  <p>Order List</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=vendors" class="nav-link nav-vendors">
                  <i class="nav-icon fas fa-users"></i>
                  <p>Vendor List</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=clients" class="nav-link nav-clients">
                  <i class="nav-icon fas fa-user-friends"></i>
                  <p>Client List</p>
                </a>
              </li>
              <li class="nav-header">Reports</li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=reports/order_reports" class="nav-link nav-reports_order_reports">
                  <i class="nav-icon fas fa-calendar"></i>
                  <p>Monthly Order Report</p>
                </a>
              </li>
              <?php if (current_admin_type() === 1): ?>
              <li class="nav-header">Maintenance</li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=shop_types" class="nav-link nav-shop_types">
                  <i class="nav-icon fas fa-th-list"></i>
                  <p>Shop Type List</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=user/list" class="nav-link nav-user_list">
                  <i class="nav-icon fas fa-users-cog"></i>
                  <p>User List</p>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a href="<?= e(base_url) ?>admin/?page=system_info" class="nav-link nav-system_info">
                  <i class="nav-icon fas fa-cogs"></i>
                  <p>Settings</p>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </nav>
        </div>
      </div>
    </div>
  </div>
</aside>
<script>
  $(document).ready(function(){
    var page = <?= json_encode(isset($_GET['page']) ? (string)$_GET['page'] : 'home') ?>;
    var s = <?= json_encode(isset($_GET['s']) ? (string)$_GET['s'] : '') ?>;
    page = page.replace(/\//g, '_');
    if (s !== '') {
      page = page + '_' + s;
    }
    if ($('.nav-link.nav-' + page).length > 0) {
      $('.nav-link.nav-' + page).addClass('active');
      if ($('.nav-link.nav-' + page).hasClass('tree-item')) {
        $('.nav-link.nav-' + page).closest('.nav-treeview').siblings('a').addClass('active');
        $('.nav-link.nav-' + page).closest('.nav-treeview').parent().addClass('menu-open');
      }
      if ($('.nav-link.nav-' + page).hasClass('nav-is-tree')) {
        $('.nav-link.nav-' + page).parent().addClass('menu-open');
      }
    }
  });
</script>

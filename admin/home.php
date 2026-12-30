<h1 class="">Welcome to <?= e($_settings->info('name')) ?> - Admin Side</h1>
<style>
  #cover-image{
    width:100%;
    height:50vh;
    object-fit:cover;
    object-position:center center;
  }
</style>
<hr>
<div class="row">
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-th-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Categories</span>
        <span class="info-box-number text-right h4">
          <?php
            $total = $conn->prepared("SELECT COUNT(id) AS total FROM category_list WHERE delete_flag = 0")->fetch_assoc()['total'] ?? 0;
            echo e(format_num($total));
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-dark elevation-1"><i class="fas fa-th-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Shop Types</span>
        <span class="info-box-number text-right h4">
          <?php
            $total = $conn->prepared("SELECT COUNT(id) AS total FROM shop_type_list WHERE delete_flag = 0")->fetch_assoc()['total'] ?? 0;
            echo e(format_num($total));
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-boxes"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Products</span>
        <span class="info-box-number text-right h4">
          <?php
            $total = $conn->prepared("SELECT COUNT(id) AS total FROM product_list WHERE delete_flag = 0")->fetch_assoc()['total'] ?? 0;
            echo e(format_num($total));
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-light border elevation-1"><i class="fas fa-users"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Vendors</span>
        <span class="info-box-number text-right h4">
          <?php
            $total = $conn->prepared("SELECT COUNT(id) AS total FROM vendor_list WHERE delete_flag = 0")->fetch_assoc()['total'] ?? 0;
            echo e(format_num($total));
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-maroon elevation-1"><i class="fas fa-user-friends"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Clients</span>
        <span class="info-box-number text-right h4">
          <?php
            $total = $conn->prepared("SELECT COUNT(id) AS total FROM client_list WHERE delete_flag = 0")->fetch_assoc()['total'] ?? 0;
            echo e(format_num($total));
          ?>
        </span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-4 col-md-4">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-warning elevation-1"><i class="fas fa-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Pending Orders</span>
        <span class="info-box-number text-right h4">
          <?php
            $total = $conn->prepared("SELECT COUNT(id) AS total FROM order_list WHERE status = 0")->fetch_assoc()['total'] ?? 0;
            echo e(format_num($total));
          ?>
        </span>
      </div>
    </div>
  </div>
</div>

<div class="clear-fix mb-2">
  <div class="text-center w-100">
    <img src="<?= e(validate_image($_settings->info('cover'))) ?>" alt="System Cover image" class="w-100" id="cover-image">
  </div>
</div>

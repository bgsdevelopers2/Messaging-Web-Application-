<?php
$vendorId = current_user_id();
$catCount = (int)($conn->prepared("SELECT COUNT(id) AS total FROM category_list WHERE delete_flag = 0 AND vendor_id = ?", [$vendorId])->fetch_assoc()['total'] ?? 0);
$prodCount = (int)($conn->prepared("SELECT COUNT(id) AS total FROM product_list WHERE delete_flag = 0 AND vendor_id = ?", [$vendorId])->fetch_assoc()['total'] ?? 0);
$pendingOrders = (int)($conn->prepared("SELECT COUNT(id) AS total FROM order_list WHERE status = 0 AND vendor_id = ?", [$vendorId])->fetch_assoc()['total'] ?? 0);
$totalOrders = (int)($conn->prepared("SELECT COUNT(id) AS total FROM order_list WHERE vendor_id = ?", [$vendorId])->fetch_assoc()['total'] ?? 0);
?>
<h1>Welcome, <?= e($_settings->userdata('shop_name')) ?></h1>
<hr>
<div class="row">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-th-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Categories</span>
        <span class="info-box-number text-right h4"><?= e(format_num($catCount)) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-boxes"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Products</span>
        <span class="info-box-number text-right h4"><?= e(format_num($prodCount)) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-warning elevation-1"><i class="fas fa-clock"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Pending Orders</span>
        <span class="info-box-number text-right h4"><?= e(format_num($pendingOrders)) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box">
      <span class="info-box-icon bg-gradient-success elevation-1"><i class="fas fa-list"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Total Orders</span>
        <span class="info-box-number text-right h4"><?= e(format_num($totalOrders)) ?></span>
      </div>
    </div>
  </div>
</div>

<?php
$search = trim((string)($_GET['search'] ?? ''));
$vendor_id = isset($_GET['vendor_id']) && $_GET['vendor_id'] !== '' ? (int)$_GET['vendor_id'] : 0;
$category_id = isset($_GET['category_id']) && $_GET['category_id'] !== '' ? (int)$_GET['category_id'] : 0;

$where = ["p.delete_flag = 0", "p.status = 1", "v.delete_flag = 0", "v.status = 1"];
$params = [];

if ($search !== '') {
    $where[] = "(p.name LIKE ? OR p.description LIKE ? OR v.shop_name LIKE ? OR c.name LIKE ?)";
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like);
}
if ($vendor_id > 0) {
    $where[] = "p.vendor_id = ?";
    $params[] = $vendor_id;
}
if ($category_id > 0) {
    $where[] = "p.category_id = ?";
    $params[] = $category_id;
}

$sql = "SELECT p.*, v.shop_name AS vendor, c.name AS category
        FROM product_list p
        INNER JOIN vendor_list v ON p.vendor_id = v.id
        INNER JOIN category_list c ON p.category_id = c.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY p.name ASC";
$products = $conn->prepared($sql, $params);
?>
<div class="content py-3">
    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card card-outline card-primary shadow rounded-0">
                <div class="card-header">
                    <h5 class="card-title m-0"><b>Filter Products</b></h5>
                </div>
                <div class="card-body">
                    <form action="./" method="get" id="filter-form">
                        <input type="hidden" name="page" value="products">
                        <div class="form-group">
                            <label for="search" class="control-label">Search</label>
                            <input type="search" name="search" id="search" class="form-control form-control-sm rounded-0" placeholder="Product, shop, category..." value="<?= e($search) ?>">
                        </div>
                        <div class="form-group">
                            <label for="vendor_id" class="control-label">Vendor</label>
                            <select name="vendor_id" id="vendor_id" class="custom-select custom-select-sm rounded-0">
                                <option value="">All Vendors</option>
                                <?php
                                $vQry = $conn->prepared("SELECT id, shop_name FROM vendor_list WHERE delete_flag = 0 AND status = 1 ORDER BY shop_name ASC");
                                while ($vQry && ($vrow = $vQry->fetch_assoc())):
                                ?>
                                <option value="<?= (int)$vrow['id'] ?>" <?= $vendor_id === (int)$vrow['id'] ? 'selected' : '' ?>><?= e($vrow['shop_name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="category_id" class="control-label">Category</label>
                            <select name="category_id" id="category_id" class="custom-select custom-select-sm rounded-0">
                                <option value="">All Categories</option>
                                <?php
                                $cQry = $conn->prepared("SELECT c.id, c.name, v.shop_name FROM category_list c INNER JOIN vendor_list v ON c.vendor_id = v.id WHERE c.delete_flag = 0 AND c.status = 1 AND v.delete_flag = 0 AND v.status = 1 ORDER BY c.name ASC");
                                while ($cQry && ($crow = $cQry->fetch_assoc())):
                                ?>
                                <option value="<?= (int)$crow['id'] ?>" <?= $category_id === (int)$crow['id'] ? 'selected' : '' ?>><?= e($crow['name'] . ' (' . $crow['shop_name'] . ')') ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-search"></i> Apply</button>
                            <a href="./?page=products" class="btn btn-secondary btn-sm btn-flat">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card card-outline card-dark shadow rounded-0">
                <div class="card-header">
                    <h4 class="card-title m-0"><b>Available Grocery Products</b></h4>
                </div>
                <div class="card-body">
                    <?php if ($products && $products->num_rows > 0): ?>
                    <div class="row">
                        <?php while ($row = $products->fetch_assoc()): ?>
                        <div class="col-lg-4 col-md-6 col-sm-12 product-item mb-3">
                            <a href="./?page=products/view_product&id=<?= (int)$row['id'] ?>" class="card shadow-sm rounded-0 text-reset text-decoration-none h-100">
                                <div class="product-img-holder position-relative">
                                    <img src="<?= e(validate_image($row['image_path'])) ?>" alt="<?= e($row['name']) ?>" class="img-top product-img bg-gradient-gray">
                                </div>
                                <div class="card-body border-top border-gray">
                                    <h5 class="card-title text-truncate w-100"><?= e($row['name']) ?></h5>
                                    <div class="d-flex w-100">
                                        <div class="col-auto px-0"><small class="text-muted">Vendor: </small></div>
                                        <div class="col-auto px-0 flex-shrink-1 flex-grow-1"><p class="text-truncate m-0"><small class="text-muted"><?= e($row['vendor']) ?></small></p></div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="col-auto px-0"><small class="text-muted">Category: </small></div>
                                        <div class="col-auto px-0 flex-shrink-1 flex-grow-1"><p class="text-truncate m-0"><small class="text-muted"><?= e($row['category']) ?></small></p></div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="col-auto px-0"><small class="text-muted">Price: </small></div>
                                        <div class="col-auto px-0 flex-shrink-1 flex-grow-1"><p class="m-0 pl-3"><small class="text-primary font-weight-bold"><?= e(format_num($row['price'], 2)) ?></small></p></div>
                                    </div>
                                    <p class="card-text truncate-3 w-100"><?= e(strip_tags(html_entity_decode((string)$row['description']))) ?></p>
                                </div>
                            </a>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-box-open fa-3x mb-3"></i>
                        <p class="mb-0">No matching products found.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

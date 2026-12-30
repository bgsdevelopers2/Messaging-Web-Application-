<?php
require_once '../config.php';

class Master extends DBConnection
{
    private SystemSettings $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function save_shop_type(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1], 1);

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : 0;
        $name = trim((string)($_POST['name'] ?? ''));
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        if ($name === '') {
            return json_encode(['status' => 'failed', 'msg' => 'Shop Type name is required.']);
        }
        if (!in_array($status, [0, 1], true)) {
            $status = 1;
        }

        $check = $this->conn->prepared(
            "SELECT id FROM shop_type_list WHERE name = ? AND delete_flag = 0 AND id != ?",
            [$name, $id]
        );
        if ($check === false) {
            return json_encode(['status' => 'failed', 'msg' => 'Database error while checking shop type.']);
        }
        if ($check->num_rows > 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Shop Type already exists.']);
        }

        if ($id === 0) {
            $save = $this->conn->prepared(
                "INSERT INTO shop_type_list (name, status, delete_flag, date_created) VALUES (?, ?, 0, datetime('now'))",
                [$name, $status]
            );
            $msg = 'New Shop Type successfully saved.';
        } else {
            $save = $this->conn->prepared(
                "UPDATE shop_type_list SET name = ?, status = ?, date_updated = datetime('now') WHERE id = ?",
                [$name, $status, $id]
            );
            $msg = 'Shop Type successfully updated.';
        }

        if ($save) {
            $this->settings->set_flashdata('success', $msg);
            return json_encode(['status' => 'success', 'msg' => $msg]);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Failed to save Shop Type.']);
    }

    public function delete_shop_type(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1], 1);

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid Shop Type ID.']);
        }
        $del = $this->conn->prepared("UPDATE shop_type_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?", [$id]);
        if ($del) {
            $this->settings->set_flashdata('success', 'Shop Type successfully deleted.');
            return json_encode(['status' => 'success']);
        }
        return json_encode(['status' => 'failed', 'msg' => 'Failed to delete Shop Type.']);
    }

    public function save_category(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1, 2]);

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : 0;
        $vendor_id = (current_login_type() === 2) ? current_user_id() : (int)($_POST['vendor_id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        if ($vendor_id <= 0 || $name === '' || $description === '') {
            return json_encode(['status' => 'failed', 'msg' => 'All category fields are required.']);
        }
        if (!in_array($status, [0, 1], true)) {
            $status = 1;
        }

        if ($id > 0 && current_login_type() === 2) {
            $own = $this->conn->prepared("SELECT id FROM category_list WHERE id = ? AND vendor_id = ? AND delete_flag = 0", [$id, $vendor_id]);
            if (!$own || $own->num_rows === 0) {
                http_response_code(403);
                return json_encode(['status' => 'failed', 'msg' => 'Unauthorized category access.']);
            }
        }

        $check = $this->conn->prepared(
            "SELECT id FROM category_list WHERE name = ? AND vendor_id = ? AND delete_flag = 0 AND id != ?",
            [$name, $vendor_id, $id]
        );
        if ($check && $check->num_rows > 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Category already exists.']);
        }

        if ($id === 0) {
            $save = $this->conn->prepared(
                "INSERT INTO category_list (vendor_id, name, description, status, delete_flag, date_created) VALUES (?, ?, ?, ?, 0, datetime('now'))",
                [$vendor_id, $name, $description, $status]
            );
            $msg = 'New Category successfully saved.';
        } else {
            $save = $this->conn->prepared(
                "UPDATE category_list SET name = ?, description = ?, status = ?, date_updated = datetime('now') WHERE id = ? AND vendor_id = ?",
                [$name, $description, $status, $id, $vendor_id]
            );
            $msg = 'Category successfully updated.';
        }

        if ($save) {
            $this->settings->set_flashdata('success', $msg);
            return json_encode(['status' => 'success', 'msg' => $msg]);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Failed to save Category.']);
    }

    public function delete_category(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1, 2]);

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid category ID.']);
        }

        if (current_login_type() === 2) {
            $del = $this->conn->prepared(
                "UPDATE category_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ? AND vendor_id = ?",
                [$id, current_user_id()]
            );
        } else {
            $del = $this->conn->prepared(
                "UPDATE category_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?",
                [$id]
            );
        }

        if ($del && $this->conn->affected_rows > 0) {
            $this->settings->set_flashdata('success', 'Category successfully deleted.');
            return json_encode(['status' => 'success']);
        }
        return json_encode(['status' => 'failed', 'msg' => 'Failed to delete Category.']);
    }

    public function save_product(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1, 2]);

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : 0;
        $vendor_id = (current_login_type() === 2) ? current_user_id() : (int)($_POST['vendor_id'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $name = trim((string)($_POST['name'] ?? ''));
        $description = htmlentities(trim((string)($_POST['description'] ?? '')), ENT_QUOTES, 'UTF-8');
        $price = (float)($_POST['price'] ?? -1);
        $status = isset($_POST['status']) ? (int)$_POST['status'] : 1;

        if ($vendor_id <= 0 || $category_id <= 0 || $name === '' || $price < 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Please provide valid product details and non-negative price.']);
        }
        if (!in_array($status, [0, 1], true)) {
            $status = 1;
        }

        if ($id > 0 && current_login_type() === 2) {
            $own = $this->conn->prepared("SELECT id FROM product_list WHERE id = ? AND vendor_id = ? AND delete_flag = 0", [$id, $vendor_id]);
            if (!$own || $own->num_rows === 0) {
                http_response_code(403);
                return json_encode(['status' => 'failed', 'msg' => 'Unauthorized product access.']);
            }
        }

        $catCheck = $this->conn->prepared("SELECT id FROM category_list WHERE id = ? AND vendor_id = ? AND delete_flag = 0", [$category_id, $vendor_id]);
        if (!$catCheck || $catCheck->num_rows === 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid category selected for this vendor.']);
        }

        $check = $this->conn->prepared(
            "SELECT id FROM product_list WHERE vendor_id = ? AND name = ? AND delete_flag = 0 AND id != ?",
            [$vendor_id, $name, $id]
        );
        if ($check && $check->num_rows > 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Product Name already exists.']);
        }

        if ($id === 0) {
            $save = $this->conn->prepared(
                "INSERT INTO product_list (vendor_id, category_id, name, description, price, status, delete_flag, date_created) VALUES (?, ?, ?, ?, ?, ?, 0, datetime('now'))",
                [$vendor_id, $category_id, $name, $description, $price, $status]
            );
            $pid = $save ? $this->conn->insert_id : 0;
            $msg = 'New Product successfully saved.';
        } else {
            $save = $this->conn->prepared(
                "UPDATE product_list SET category_id = ?, name = ?, description = ?, price = ?, status = ?, date_updated = datetime('now') WHERE id = ? AND vendor_id = ?",
                [$category_id, $name, $description, $price, $status, $id, $vendor_id]
            );
            $pid = $id;
            $msg = 'Product successfully updated.';
        }

        if (!$save || $pid <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Product failed to save.']);
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $savedImg = save_uploaded_image($_FILES['img'], 'uploads/products/' . $pid);
            if ($savedImg !== null) {
                $this->conn->prepared("UPDATE product_list SET image_path = ? WHERE id = ?", [$savedImg . '?v=' . time(), $pid]);
            } else {
                $msg .= ' But Image failed to upload (PNG/JPEG under 5 MB required).';
            }
        }

        $this->settings->set_flashdata('success', $msg);
        return json_encode(['status' => 'success', 'pid' => $pid, 'msg' => $msg]);
    }

    public function delete_product(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1, 2]);

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid product ID.']);
        }

        if (current_login_type() === 2) {
            $del = $this->conn->prepared(
                "UPDATE product_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ? AND vendor_id = ?",
                [$id, current_user_id()]
            );
        } else {
            $del = $this->conn->prepared(
                "UPDATE product_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?",
                [$id]
            );
        }

        if ($del && $this->conn->affected_rows > 0) {
            $this->settings->set_flashdata('success', 'Product successfully deleted.');
            return json_encode(['status' => 'success']);
        }
        return json_encode(['status' => 'failed', 'msg' => 'Failed to delete product.']);
    }

    public function add_to_cart(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([3]);

        $client_id = current_user_id();
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity = (float)($_POST['quantity'] ?? 1);

        if ($product_id <= 0 || $quantity <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid product or quantity.']);
        }

        $prod = $this->conn->prepared(
            "SELECT p.id FROM product_list p INNER JOIN vendor_list v ON p.vendor_id = v.id WHERE p.id = ? AND p.delete_flag = 0 AND p.status = 1 AND v.delete_flag = 0 AND v.status = 1",
            [$product_id]
        );
        if (!$prod || $prod->num_rows === 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Product is unavailable.']);
        }

        $check = $this->conn->prepared(
            "SELECT id FROM cart_list WHERE product_id = ? AND client_id = ?",
            [$product_id, $client_id]
        );

        if ($check && $check->num_rows > 0) {
            $save = $this->conn->prepared(
                "UPDATE cart_list SET quantity = quantity + ? WHERE product_id = ? AND client_id = ?",
                [$quantity, $product_id, $client_id]
            );
        } else {
            $save = $this->conn->prepared(
                "INSERT INTO cart_list (client_id, product_id, quantity) VALUES (?, ?, ?)",
                [$client_id, $product_id, $quantity]
            );
        }

        if ($save) {
            $this->settings->set_flashdata('success', 'Product has been added to cart.');
            return json_encode(['status' => 'success', 'msg' => 'Product has been added to cart.']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'The product failed to add to the cart.']);
    }

    public function update_cart_qty(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([3]);

        $client_id = current_user_id();
        $cart_id = (int)($_POST['cart_id'] ?? 0);
        $quantity = (float)($_POST['quantity'] ?? 0);

        if ($cart_id <= 0 || $quantity <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Quantity must be at least 1.']);
        }

        $update_cart = $this->conn->prepared(
            "UPDATE cart_list SET quantity = ? WHERE id = ? AND client_id = ?",
            [$quantity, $cart_id, $client_id]
        );

        if ($update_cart && $this->conn->affected_rows > 0) {
            $this->settings->set_flashdata('success', 'Product Quantity updated successfully.');
            return json_encode(['status' => 'success', 'msg' => 'Product Quantity updated successfully.']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Product Quantity failed to update.']);
    }

    public function delete_cart(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([3]);

        $client_id = current_user_id();
        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid cart item.']);
        }

        $del = $this->conn->prepared("DELETE FROM cart_list WHERE id = ? AND client_id = ?", [$id, $client_id]);
        if ($del && $this->conn->affected_rows > 0) {
            $this->settings->set_flashdata('success', 'Cart Item has been deleted successfully.');
            return json_encode(['status' => 'success', 'msg' => 'Cart Item has been deleted successfully.']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Cart Item failed to delete.']);
    }

    public function place_order(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([3]);

        $client_id = current_user_id();
        $delivery_address = trim((string)($_POST['delivery_address'] ?? ''));
        if ($delivery_address === '') {
            return json_encode(['status' => 'failed', 'msg' => 'Delivery address is required.']);
        }

        $vendors = $this->conn->prepared(
            "SELECT DISTINCT v.id, v.shop_name FROM vendor_list v
             INNER JOIN product_list p ON p.vendor_id = v.id
             INNER JOIN cart_list c ON c.product_id = p.id
             WHERE c.client_id = ? AND p.delete_flag = 0 AND p.status = 1 AND v.delete_flag = 0 AND v.status = 1
             ORDER BY v.shop_name ASC",
            [$client_id]
        );

        if (!$vendors || $vendors->num_rows === 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Your cart is empty.']);
        }

        $prefix = date('Ym-');
        $seq = 1;
        $insertedOrderIds = [];
        $hasFailed = false;

        while ($vrow = $vendors->fetch_assoc()) {
            while (true) {
                $ref_code = $prefix . sprintf('%05d', $seq);
                $check = $this->conn->prepared("SELECT id FROM order_list WHERE code = ?", [$ref_code]);
                if ($check && $check->num_rows > 0) {
                    $seq++;
                } else {
                    break;
                }
            }
            $seq++;

            $products = $this->conn->prepared(
                "SELECT c.product_id, c.quantity, p.price
                 FROM cart_list c
                 INNER JOIN product_list p ON c.product_id = p.id
                 WHERE c.client_id = ? AND p.vendor_id = ? AND p.delete_flag = 0 AND p.status = 1
                 ORDER BY p.name ASC",
                [$client_id, (int)$vrow['id']]
            );

            $items = $products ? $products->fetch_all() : [];
            if (empty($items)) {
                continue;
            }

            $gtotal = 0.0;
            foreach ($items as $prow) {
                $gtotal += ((float)$prow['price']) * ((float)$prow['quantity']);
            }
            $gtotal = round($gtotal, 2);

            $saveOrder = $this->conn->prepared(
                "INSERT INTO order_list (code, client_id, vendor_id, total_amount, delivery_address, status, date_created) VALUES (?, ?, ?, ?, ?, 0, datetime('now'))",
                [$ref_code, $client_id, (int)$vrow['id'], $gtotal, $delivery_address]
            );

            if (!$saveOrder || $this->conn->insert_id <= 0) {
                $hasFailed = true;
                break;
            }

            $oid = $this->conn->insert_id;
            $insertedOrderIds[] = $oid;

            $batchStmts = [];
            foreach ($items as $prow) {
                $batchStmts[] = [
                    'sql' => "INSERT INTO order_items (order_id, product_id, quantity, price, date_created) VALUES (?, ?, ?, ?, datetime('now'))",
                    'params' => [$oid, (int)$prow['product_id'], (float)$prow['quantity'], (float)$prow['price']],
                ];
            }
            $batchRes = $this->conn->batch($batchStmts);
            if ($batchRes === false) {
                $hasFailed = true;
                break;
            }
        }

        if (!$hasFailed && !empty($insertedOrderIds)) {
            $this->conn->prepared("DELETE FROM cart_list WHERE client_id = ?", [$client_id]);
            $this->settings->set_flashdata('success', 'Order has been placed.');
            return json_encode(['status' => 'success', 'msg' => 'Order has been placed.']);
        }

        foreach ($insertedOrderIds as $oid) {
            $this->conn->prepared("DELETE FROM order_list WHERE id = ?", [(int)$oid]);
        }
        return json_encode(['status' => 'failed', 'msg' => 'Order failed to place.']);
    }

    public function cancel_order(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1, 2, 3]);

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid order ID.']);
        }

        $ltype = current_login_type();
        $uid = current_user_id();

        if ($ltype === 3) {
            $update = $this->conn->prepared(
                "UPDATE order_list SET status = 5, date_updated = datetime('now') WHERE id = ? AND client_id = ? AND status = 0",
                [$id, $uid]
            );
        } elseif ($ltype === 2) {
            $update = $this->conn->prepared(
                "UPDATE order_list SET status = 5, date_updated = datetime('now') WHERE id = ? AND vendor_id = ? AND status IN (0, 1, 2)",
                [$id, $uid]
            );
        } else {
            $update = $this->conn->prepared(
                "UPDATE order_list SET status = 5, date_updated = datetime('now') WHERE id = ?",
                [$id]
            );
        }

        if ($update && $this->conn->affected_rows > 0) {
            $this->settings->set_flashdata('success', 'Order has been cancelled successfully.');
            return json_encode(['status' => 'success', 'msg' => 'Order has been cancelled successfully.']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Order could not be cancelled.']);
    }

    public function update_status(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1, 2]);

        $id = (int)($_POST['id'] ?? 0);
        $status = isset($_POST['status']) ? (int)$_POST['status'] : -1;

        if ($id <= 0 || !in_array($status, [0, 1, 2, 3, 4, 5], true)) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid order ID or status.']);
        }

        if (current_login_type() === 2) {
            $update = $this->conn->prepared(
                "UPDATE order_list SET status = ?, date_updated = datetime('now') WHERE id = ? AND vendor_id = ?",
                [$status, $id, current_user_id()]
            );
        } else {
            $update = $this->conn->prepared(
                "UPDATE order_list SET status = ?, date_updated = datetime('now') WHERE id = ?",
                [$status, $id]
            );
        }

        if ($update && $this->conn->affected_rows > 0) {
            $this->settings->set_flashdata('success', 'Order Status has been updated successfully.');
            return json_encode(['status' => 'success', 'msg' => 'Order Status has been updated successfully.']);
        }

        return json_encode(['status' => 'failed', 'msg' => 'Order Status failed to update.']);
    }
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower((string)$_GET['f']);
switch ($action) {
    case 'save_shop_type':
        echo $Master->save_shop_type();
        break;
    case 'delete_shop_type':
        echo $Master->delete_shop_type();
        break;
    case 'save_category':
        echo $Master->save_category();
        break;
    case 'delete_category':
        echo $Master->delete_category();
        break;
    case 'save_product':
        echo $Master->save_product();
        break;
    case 'delete_product':
        echo $Master->delete_product();
        break;
    case 'add_to_cart':
        echo $Master->add_to_cart();
        break;
    case 'update_cart_qty':
        echo $Master->update_cart_qty();
        break;
    case 'delete_cart':
        echo $Master->delete_cart();
        break;
    case 'place_order':
        echo $Master->place_order();
        break;
    case 'cancel_order':
        echo $Master->cancel_order();
        break;
    case 'update_status':
        echo $Master->update_status();
        break;
    default:
        http_response_code(400);
        echo json_encode(['status' => 'failed', 'msg' => 'Unknown action.']);
        break;
}

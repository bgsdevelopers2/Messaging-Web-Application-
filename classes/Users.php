<?php
require_once '../config.php';

class Users extends DBConnection
{
    private SystemSettings $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    private function processAvatarUpload(array $file, string $subDir, int $entityId, int $maxSize = 200): ?string
    {
        $relNoExt = 'uploads/' . ($subDir !== '' ? trim($subDir, '/') . '/' : '') . ($subDir === '' ? 'avatar-' : '') . $entityId;
        $saved = save_uploaded_image($file, $relNoExt, $maxSize, $maxSize);
        return $saved !== null ? ($saved . '?v=' . time()) : null;
    }

    public function save_users()
    {
        require_json_role([1]);

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : 0;
        $isSelfEdit = ($id > 0 && $id === current_user_id());
        if (!$isSelfEdit && current_admin_type() !== 1) {
            http_response_code(403);
            return 2;
        }

        $firstname = trim((string)($_POST['firstname'] ?? ''));
        $lastname = trim((string)($_POST['lastname'] ?? ''));
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $type = isset($_POST['type']) && current_admin_type() === 1 ? (int)$_POST['type'] : ($isSelfEdit ? current_admin_type() : 2);
        if (!in_array($type, [1, 2], true)) {
            $type = 2;
        }

        if ($firstname === '' || $lastname === '' || $username === '') {
            return 2;
        }

        $chk = $this->conn->prepared(
            "SELECT id FROM users WHERE username = ? AND id != ?",
            [$username, $id]
        );
        if ($chk && $chk->num_rows > 0) {
            return 3;
        }

        if ($id === 0) {
            if ($password === '') {
                return 2;
            }
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $qry = $this->conn->prepared(
                "INSERT INTO users (firstname, lastname, username, password, type, date_added) VALUES (?, ?, ?, ?, ?, datetime('now'))",
                [$firstname, $lastname, $username, $hash, $type]
            );
            if ($qry) {
                $newId = $this->conn->insert_id;
                $this->settings->set_flashdata('success', 'User Details successfully saved.');
                if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
                    $avatar = $this->processAvatarUpload($_FILES['img'], '', $newId);
                    if ($avatar !== null) {
                        $this->conn->prepared("UPDATE users SET avatar = ? WHERE id = ?", [$avatar, $newId]);
                    }
                }
                return 1;
            }
            return 2;
        }

        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $qry = $this->conn->prepared(
                "UPDATE users SET firstname = ?, lastname = ?, username = ?, password = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                [$firstname, $lastname, $username, $hash, $type, $id]
            );
        } else {
            $qry = $this->conn->prepared(
                "UPDATE users SET firstname = ?, lastname = ?, username = ?, type = ?, date_updated = datetime('now') WHERE id = ?",
                [$firstname, $lastname, $username, $type, $id]
            );
        }

        if ($qry) {
            $this->settings->set_flashdata('success', 'User Details successfully updated.');
            if ($isSelfEdit) {
                $this->settings->set_userdata('firstname', $firstname);
                $this->settings->set_userdata('lastname', $lastname);
                $this->settings->set_userdata('username', $username);
            }
            if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
                $avatar = $this->processAvatarUpload($_FILES['img'], '', $id);
                if ($avatar !== null) {
                    $this->conn->prepared("UPDATE users SET avatar = ? WHERE id = ?", [$avatar, $id]);
                    if ($isSelfEdit) {
                        $this->settings->set_userdata('avatar', $avatar);
                    }
                }
            }
            return 1;
        }

        return 2;
    }

    public function delete_users(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1], 1);

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 1 || $id === current_user_id()) {
            return json_encode(['status' => 'failed', 'msg' => 'Cannot delete this account.']);
        }

        $rowRes = $this->conn->prepared("SELECT avatar FROM users WHERE id = ?", [$id]);
        $row = $rowRes ? $rowRes->fetch_assoc() : null;
        $qry = $this->conn->prepared("DELETE FROM users WHERE id = ?", [$id]);
        if ($qry) {
            $this->settings->set_flashdata('success', 'User Details successfully deleted.');
            if ($row && !empty($row['avatar'])) {
                $avatarPath = strip_query_string($row['avatar']);
                if ($avatarPath !== '' && is_file(base_app . $avatarPath)) {
                    @unlink(base_app . $avatarPath);
                }
            }
            return json_encode(['status' => 'success']);
        }
        return json_encode(['status' => 'failed']);
    }

    public function save_vendor(): string
    {
        header('Content-Type: application/json; charset=utf-8');

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : 0;
        $ltype = current_login_type();

        if ($id > 0) {
            if (!($ltype === 1 || ($ltype === 2 && current_user_id() === $id))) {
                http_response_code(403);
                return json_encode(['status' => 'failed', 'msg' => 'Unauthorized action.']);
            }
        }

        $shop_name = trim((string)($_POST['shop_name'] ?? ''));
        $shop_owner = trim((string)($_POST['shop_owner'] ?? ''));
        $contact = trim((string)($_POST['contact'] ?? ''));
        $shop_type_id = (int)($_POST['shop_type_id'] ?? 0);
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $oldpassword = $_POST['oldpassword'] ?? null;

        if ($shop_name === '' || $shop_owner === '' || $contact === '' || $shop_type_id <= 0 || $username === '') {
            return json_encode(['status' => 'failed', 'msg' => 'Please fill in all required fields.']);
        }

        if ($id > 0 && $oldpassword !== null && $ltype !== 1) {
            $curRes = $this->conn->prepared("SELECT password FROM vendor_list WHERE id = ?", [$id]);
            $curRow = $curRes ? $curRes->fetch_assoc() : null;
            $chkOld = $curRow ? verify_password_with_legacy_upgrade((string)$oldpassword, (string)$curRow['password']) : ['valid' => false];
            if (!$chkOld['valid']) {
                return json_encode(['status' => 'failed', 'msg' => 'Incorrect Current Password.']);
            }
        }

        $dup = $this->conn->prepared(
            "SELECT id FROM vendor_list WHERE username = ? AND delete_flag = 0 AND id != ?",
            [$username, $id]
        );
        if ($dup && $dup->num_rows > 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Username already exists.']);
        }

        if ($id === 0) {
            if ($password === '') {
                return json_encode(['status' => 'failed', 'msg' => 'Password is required.']);
            }
            $prefix = date('Ym-');
            $seq = 1;
            while (true) {
                $code = $prefix . sprintf('%05d', $seq);
                $chkCode = $this->conn->prepared("SELECT id FROM vendor_list WHERE code = ?", [$code]);
                if ($chkCode && $chkCode->num_rows > 0) {
                    $seq++;
                } else {
                    break;
                }
            }
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $status = ($ltype === 1 && isset($_POST['status'])) ? (int)$_POST['status'] : 1;
            $save = $this->conn->prepared(
                "INSERT INTO vendor_list (code, shop_type_id, shop_name, shop_owner, contact, username, password, status, delete_flag, date_created) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, datetime('now'))",
                [$code, $shop_type_id, $shop_name, $shop_owner, $contact, $username, $hash, $status]
            );
            $vid = $save ? $this->conn->insert_id : 0;
        } else {
            $status = ($ltype === 1 && isset($_POST['status'])) ? (int)$_POST['status'] : null;
            $params = [$shop_type_id, $shop_name, $shop_owner, $contact, $username];
            $sets = "shop_type_id = ?, shop_name = ?, shop_owner = ?, contact = ?, username = ?, date_updated = datetime('now')";
            if ($password !== '') {
                $sets .= ", password = ?";
                $params[] = password_hash($password, PASSWORD_BCRYPT);
            }
            if ($status !== null) {
                $sets .= ", status = ?";
                $params[] = $status;
            }
            $params[] = $id;
            $save = $this->conn->prepared("UPDATE vendor_list SET {$sets} WHERE id = ?", $params);
            $vid = $id;
        }

        if (!$save || $vid <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'An error occurred while saving the vendor account.']);
        }

        $msg = ($id === 0)
            ? (($ltype === 1) ? "Vendor's Account has been registered successfully." : "Your vendor account has been registered successfully.")
            : (($ltype === 2) ? "Your account details have been updated successfully." : "Vendor's Account Details have been updated successfully.");

        if ($id > 0 && $ltype === 2 && current_user_id() === $id) {
            $this->settings->set_userdata('shop_name', $shop_name);
            $this->settings->set_userdata('shop_owner', $shop_owner);
            $this->settings->set_userdata('contact', $contact);
            $this->settings->set_userdata('shop_type_id', $shop_type_id);
            $this->settings->set_userdata('username', $username);
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $avatar = $this->processAvatarUpload($_FILES['img'], 'vendors', $vid);
            if ($avatar !== null) {
                $this->conn->prepared("UPDATE vendor_list SET avatar = ? WHERE id = ?", [$avatar, $vid]);
                if ($id > 0 && $ltype === 2 && current_user_id() === $id) {
                    $this->settings->set_userdata('avatar', $avatar);
                }
            } else {
                $msg .= ' Note: Image upload failed or invalid image format.';
            }
        }

        $this->settings->set_flashdata('success', $msg);
        return json_encode(['status' => 'success', 'msg' => $msg]);
    }

    public function delete_vendor(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1]);

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid vendor ID.']);
        }
        $qry = $this->conn->prepared("UPDATE vendor_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?", [$id]);
        if ($qry) {
            $this->settings->set_flashdata('success', 'Vendor Details successfully deleted.');
            return json_encode(['status' => 'success']);
        }
        return json_encode(['status' => 'failed', 'msg' => 'An error occurred while deleting the vendor.']);
    }

    public function save_client(): string
    {
        header('Content-Type: application/json; charset=utf-8');

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : 0;
        $ltype = current_login_type();

        if ($id > 0) {
            if (!($ltype === 1 || ($ltype === 3 && current_user_id() === $id))) {
                http_response_code(403);
                return json_encode(['status' => 'failed', 'msg' => 'Unauthorized action.']);
            }
        }

        $firstname = trim((string)($_POST['firstname'] ?? ''));
        $middlename = trim((string)($_POST['middlename'] ?? ''));
        $lastname = trim((string)($_POST['lastname'] ?? ''));
        $gender = trim((string)($_POST['gender'] ?? 'Male'));
        $contact = trim((string)($_POST['contact'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $oldpassword = $_POST['oldpassword'] ?? null;

        if ($firstname === '' || $lastname === '' || $contact === '' || $address === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return json_encode(['status' => 'failed', 'msg' => 'Please enter valid required profile fields and email.']);
        }
        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            $gender = 'Male';
        }

        if ($id > 0 && $oldpassword !== null && $ltype !== 1) {
            $curRes = $this->conn->prepared("SELECT password FROM client_list WHERE id = ?", [$id]);
            $curRow = $curRes ? $curRes->fetch_assoc() : null;
            $chkOld = $curRow ? verify_password_with_legacy_upgrade((string)$oldpassword, (string)$curRow['password']) : ['valid' => false];
            if (!$chkOld['valid']) {
                return json_encode(['status' => 'failed', 'msg' => 'Incorrect Current Password.']);
            }
        }

        $dup = $this->conn->prepared(
            "SELECT id FROM client_list WHERE email = ? AND delete_flag = 0 AND id != ?",
            [$email, $id]
        );
        if ($dup && $dup->num_rows > 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Email already exists.']);
        }

        if ($id === 0) {
            if ($password === '') {
                return json_encode(['status' => 'failed', 'msg' => 'Password is required.']);
            }
            $prefix = date('Ym-');
            $seq = 1;
            while (true) {
                $code = $prefix . sprintf('%05d', $seq);
                $chkCode = $this->conn->prepared("SELECT id FROM client_list WHERE code = ?", [$code]);
                if ($chkCode && $chkCode->num_rows > 0) {
                    $seq++;
                } else {
                    break;
                }
            }
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $status = ($ltype === 1 && isset($_POST['status'])) ? (int)$_POST['status'] : 1;
            $save = $this->conn->prepared(
                "INSERT INTO client_list (code, firstname, middlename, lastname, gender, contact, address, email, password, status, delete_flag, date_created) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, datetime('now'))",
                [$code, $firstname, $middlename, $lastname, $gender, $contact, $address, $email, $hash, $status]
            );
            $cid = $save ? $this->conn->insert_id : 0;
        } else {
            $status = ($ltype === 1 && isset($_POST['status'])) ? (int)$_POST['status'] : null;
            $params = [$firstname, $middlename, $lastname, $gender, $contact, $address, $email];
            $sets = "firstname = ?, middlename = ?, lastname = ?, gender = ?, contact = ?, address = ?, email = ?, date_updated = datetime('now')";
            if ($password !== '') {
                $sets .= ", password = ?";
                $params[] = password_hash($password, PASSWORD_BCRYPT);
            }
            if ($status !== null) {
                $sets .= ", status = ?";
                $params[] = $status;
            }
            $params[] = $id;
            $save = $this->conn->prepared("UPDATE client_list SET {$sets} WHERE id = ?", $params);
            $cid = $id;
        }

        if (!$save || $cid <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'An error occurred while saving the client account.']);
        }

        $msg = ($id === 0)
            ? (($ltype === 1) ? "Client's Account has been registered successfully." : "Your account has been registered successfully.")
            : (($ltype === 3) ? "Your account details have been updated successfully." : "Client's Account Details have been updated successfully.");

        if ($id > 0 && $ltype === 3 && current_user_id() === $id) {
            $this->settings->set_userdata('firstname', $firstname);
            $this->settings->set_userdata('middlename', $middlename);
            $this->settings->set_userdata('lastname', $lastname);
            $this->settings->set_userdata('gender', $gender);
            $this->settings->set_userdata('contact', $contact);
            $this->settings->set_userdata('address', $address);
            $this->settings->set_userdata('email', $email);
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $avatar = $this->processAvatarUpload($_FILES['img'], 'clients', $cid);
            if ($avatar !== null) {
                $this->conn->prepared("UPDATE client_list SET avatar = ? WHERE id = ?", [$avatar, $cid]);
                if ($id > 0 && $ltype === 3 && current_user_id() === $id) {
                    $this->settings->set_userdata('avatar', $avatar);
                }
            } else {
                $msg .= ' Note: Image upload failed or invalid image format.';
            }
        }

        $this->settings->set_flashdata('success', $msg);
        return json_encode(['status' => 'success', 'msg' => $msg]);
    }

    public function delete_client(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        require_json_role([1]);

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            return json_encode(['status' => 'failed', 'msg' => 'Invalid client ID.']);
        }
        $qry = $this->conn->prepared("UPDATE client_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?", [$id]);
        if ($qry) {
            $this->settings->set_flashdata('success', 'Client Details successfully deleted.');
            return json_encode(['status' => 'success']);
        }
        return json_encode(['status' => 'failed', 'msg' => 'An error occurred while deleting the client.']);
    }
}

$users = new Users();
$action = !isset($_GET['f']) ? 'none' : strtolower((string)$_GET['f']);
switch ($action) {
    case 'save':
        echo $users->save_users();
        break;
    case 'delete':
        echo $users->delete_users();
        break;
    case 'save_vendor':
        echo $users->save_vendor();
        break;
    case 'delete_vendor':
        echo $users->delete_vendor();
        break;
    case 'save_client':
        echo $users->save_client();
        break;
    case 'delete_client':
        echo $users->delete_client();
        break;
    default:
        http_response_code(400);
        echo json_encode(['status' => 'failed', 'msg' => 'Unknown action.']);
        break;
}

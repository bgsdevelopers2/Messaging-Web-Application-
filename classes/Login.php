<?php
require_once '../config.php';

class Login extends DBConnection
{
    private SystemSettings $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function index(): string
    {
        return "<h1>Access Denied</h1> <a href='" . e(base_url) . "'>Go Back.</a>";
    }

    public function login(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            return json_encode(['status' => 'incorrect', 'msg' => 'Username and password are required.']);
        }

        $qry = $this->conn->prepared("SELECT * FROM users WHERE username = ? LIMIT 1", [$username]);
        if ($qry && $qry->num_rows > 0) {
            $data = $qry->fetch_assoc();
            $check = verify_password_with_legacy_upgrade($password, (string)$data['password']);
            if ($check['valid']) {
                if ($check['needs_rehash'] && $check['new_hash']) {
                    $this->conn->prepared("UPDATE users SET password = ? WHERE id = ?", [$check['new_hash'], (int)$data['id']]);
                }
                $this->conn->prepared("UPDATE users SET last_login = datetime('now') WHERE id = ?", [(int)$data['id']]);

                if (session_status() === PHP_SESSION_ACTIVE) {
                    @session_regenerate_id(true);
                }
                $_SESSION['userdata'] = [];
                foreach ($data as $k => $v) {
                    if ($k !== 'password') {
                        $this->settings->set_userdata($k, $v);
                    }
                }
                $this->settings->set_userdata('login_type', 1);
                return json_encode(['status' => 'success']);
            }
        }

        return json_encode(['status' => 'incorrect']);
    }

    public function logout(): void
    {
        if ($this->settings->sess_des()) {
            redirect('admin/login.php');
        }
    }

    public function login_vendor(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            return json_encode(['status' => 'failed', 'msg' => 'Username and password are required.']);
        }

        $qry = $this->conn->prepared(
            "SELECT * FROM vendor_list WHERE username = ? AND delete_flag = 0 LIMIT 1",
            [$username]
        );

        if ($qry && $qry->num_rows > 0) {
            $data = $qry->fetch_assoc();
            $check = verify_password_with_legacy_upgrade($password, (string)$data['password']);
            if ($check['valid']) {
                if ((int)$data['status'] !== 1) {
                    return json_encode(['status' => 'failed', 'msg' => 'Your Account has been blocked by the management.']);
                }
                if ($check['needs_rehash'] && $check['new_hash']) {
                    $this->conn->prepared("UPDATE vendor_list SET password = ? WHERE id = ?", [$check['new_hash'], (int)$data['id']]);
                }
                if (session_status() === PHP_SESSION_ACTIVE) {
                    @session_regenerate_id(true);
                }
                $_SESSION['userdata'] = [];
                foreach ($data as $k => $v) {
                    if ($k !== 'password') {
                        $this->settings->set_userdata($k, $v);
                    }
                }
                $this->settings->set_userdata('login_type', 2);
                return json_encode(['status' => 'success']);
            }
        }

        return json_encode(['status' => 'failed', 'msg' => 'Incorrect Username or Password.']);
    }

    public function logout_vendor(): void
    {
        if ($this->settings->sess_des()) {
            redirect('vendor/login.php');
        }
    }

    public function login_client(): string
    {
        header('Content-Type: application/json; charset=utf-8');
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            return json_encode(['status' => 'failed', 'msg' => 'Email and password are required.']);
        }

        $qry = $this->conn->prepared(
            "SELECT * FROM client_list WHERE email = ? AND delete_flag = 0 LIMIT 1",
            [$email]
        );

        if ($qry && $qry->num_rows > 0) {
            $data = $qry->fetch_assoc();
            $check = verify_password_with_legacy_upgrade($password, (string)$data['password']);
            if ($check['valid']) {
                if ((int)$data['status'] !== 1) {
                    return json_encode(['status' => 'failed', 'msg' => 'Your Account has been blocked by the management.']);
                }
                if ($check['needs_rehash'] && $check['new_hash']) {
                    $this->conn->prepared("UPDATE client_list SET password = ? WHERE id = ?", [$check['new_hash'], (int)$data['id']]);
                }
                if (session_status() === PHP_SESSION_ACTIVE) {
                    @session_regenerate_id(true);
                }
                $_SESSION['userdata'] = [];
                foreach ($data as $k => $v) {
                    if ($k !== 'password') {
                        $this->settings->set_userdata($k, $v);
                    }
                }
                $this->settings->set_userdata('login_type', 3);
                return json_encode(['status' => 'success']);
            }
        }

        return json_encode(['status' => 'failed', 'msg' => 'Incorrect Email or Password.']);
    }

    public function logout_client(): void
    {
        if ($this->settings->sess_des()) {
            redirect('');
        }
    }
}

$action = !isset($_GET['f']) ? 'none' : strtolower((string)$_GET['f']);
$auth = new Login();
switch ($action) {
    case 'login':
        echo $auth->login();
        break;
    case 'logout':
        $auth->logout();
        break;
    case 'login_client':
        echo $auth->login_client();
        break;
    case 'logout_client':
        $auth->logout_client();
        break;
    case 'login_vendor':
        echo $auth->login_vendor();
        break;
    case 'logout_vendor':
        $auth->logout_vendor();
        break;
    default:
        echo $auth->index();
        break;
}

<?php
if (!class_exists('DBConnection')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once __DIR__ . '/DBConnection.php';
}

class SystemSettings extends DBConnection
{
    public function __construct()
    {
        parent::__construct();
    }

    public function check_connection()
    {
        return $this->conn;
    }

    public function load_system_info(): void
    {
        $qry = $this->conn->query("SELECT meta_field, meta_value FROM system_info");
        if ($qry) {
            while ($row = $qry->fetch_assoc()) {
                $_SESSION['system_info'][$row['meta_field']] = $row['meta_value'];
            }
        }
    }

    public function update_system_info(): bool
    {
        $qry = $this->conn->query("SELECT meta_field, meta_value FROM system_info");
        if ($qry) {
            while ($row = $qry->fetch_assoc()) {
                $_SESSION['system_info'][$row['meta_field']] = $row['meta_value'];
            }
        }
        return true;
    }

    public function update_settings_info(): int
    {
        require_json_role([1], 1);

        $allowedFields = ['name', 'short_name', 'title'];
        foreach ($_POST as $key => $value) {
            if ($key === 'content' || is_array($value) || !in_array($key, $allowedFields, true)) {
                continue;
            }
            $cleanVal = trim((string)$value);
            $this->conn->prepared(
                "INSERT INTO system_info (meta_field, meta_value) VALUES (?, ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value",
                [$key, $cleanVal]
            );
        }

        if (isset($_POST['content']) && is_array($_POST['content'])) {
            $allowedContent = ['welcome', 'about'];
            foreach ($_POST['content'] as $k => $v) {
                if (in_array($k, $allowedContent, true)) {
                    file_put_contents(base_app . $k . '.html', (string)$v);
                }
            }
        }

        if (!is_dir(base_app . 'uploads')) {
            @mkdir(base_app . 'uploads', 0775, true);
        }

        if (isset($_FILES['img']) && !empty($_FILES['img']['tmp_name'])) {
            $savedLogo = save_uploaded_image($_FILES['img'], 'uploads/logo-' . time(), 200, 200);
            if ($savedLogo !== null) {
                $old = strip_query_string($this->info('logo') ?: '');
                $this->conn->prepared(
                    "INSERT INTO system_info (meta_field, meta_value) VALUES ('logo', ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value",
                    [$savedLogo]
                );
                if ($old !== '' && $old !== $savedLogo && is_file(base_app . $old)) {
                    @unlink(base_app . $old);
                }
            }
        }

        if (isset($_FILES['cover']) && !empty($_FILES['cover']['tmp_name'])) {
            $savedCover = save_uploaded_image($_FILES['cover'], 'uploads/cover-' . time(), 1280, 720);
            if ($savedCover !== null) {
                $old = strip_query_string($this->info('cover') ?: '');
                $this->conn->prepared(
                    "INSERT INTO system_info (meta_field, meta_value) VALUES ('cover', ?) ON CONFLICT(meta_field) DO UPDATE SET meta_value = excluded.meta_value",
                    [$savedCover]
                );
                if ($old !== '' && $old !== $savedCover && is_file(base_app . $old)) {
                    @unlink(base_app . $old);
                }
            }
        }

        $this->update_system_info();
        $this->set_flashdata('success', 'System Info Successfully Updated.');
        return 1;
    }

    public function set_userdata($field = '', $value = ''): void
    {
        if ($field !== '' && $value !== null) {
            $_SESSION['userdata'][$field] = $value;
        }
    }

    public function userdata($field = '')
    {
        if ($field !== '') {
            return $_SESSION['userdata'][$field] ?? null;
        }
        return false;
    }

    public function set_flashdata($flash = '', $value = ''): bool
    {
        if ($flash !== '' && $value !== '') {
            $_SESSION['flashdata'][$flash] = $value;
            return true;
        }
        return false;
    }

    public function chk_flashdata($flash = ''): bool
    {
        return isset($_SESSION['flashdata'][$flash]);
    }

    public function flashdata($flash = '')
    {
        if ($flash !== '' && isset($_SESSION['flashdata'][$flash])) {
            $_tmp = $_SESSION['flashdata'][$flash];
            unset($_SESSION['flashdata'][$flash]);
            return $_tmp;
        }
        return false;
    }

    public function sess_des(): bool
    {
        if (isset($_SESSION['userdata'])) {
            unset($_SESSION['userdata']);
        }
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE) {
            @session_regenerate_id(true);
        }
        return true;
    }

    public function info($field = '')
    {
        if ($field !== '') {
            return $_SESSION['system_info'][$field] ?? false;
        }
        return false;
    }

    public function set_info($field = '', $value = ''): void
    {
        if ($field !== '' && $value !== '') {
            $_SESSION['system_info'][$field] = $value;
        }
    }
}

$_settings = new SystemSettings();
$_settings->load_system_info();

if (isset($_GET['f']) && basename($_SERVER['SCRIPT_FILENAME'] ?? '') === 'SystemSettings.php') {
    $action = strtolower((string)$_GET['f']);
    if ($action === 'update_settings') {
        echo $_settings->update_settings_info();
    }
}

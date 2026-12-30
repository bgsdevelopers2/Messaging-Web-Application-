<?php
/**
 * Security, session, routing allowlist, output escaping, and upload validation helpers.
 */

if (!function_exists('is_https_request')) {
    function is_https_request(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        return false;
    }
}

if (!function_exists('secure_session_start')) {
    function secure_session_start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (PHP_SAPI !== 'cli' && !headers_sent()) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => is_https_request(),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        @session_start();
    }
}

if (!function_exists('detect_base_url')) {
    function detect_base_url(string $appRootPath): string
    {
        $appRoot = rtrim(str_replace('\\', '/', $appRootPath), '/');
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/') : '';

        $basePath = '/';
        if ($docRoot !== '' && str_starts_with(strtolower($appRoot), strtolower($docRoot))) {
            $rel = substr($appRoot, strlen($docRoot));
            $rel = trim($rel, '/');
            $basePath = $rel === '' ? '/' : '/' . $rel . '/';
        }

        $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? '');
        if ($host === '') {
            return $basePath;
        }
        // If X-Forwarded-Host contains multiple comma-separated hosts, pick first
        if (str_contains($host, ',')) {
            $host = trim(explode(',', $host)[0]);
        }
        $scheme = is_https_request() ? 'https' : 'http';
        return $scheme . '://' . $host . $basePath;
    }
}

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('resolve_allowed_page')) {
    /**
     * Strictly resolves ?page= against an explicit allowlist to prevent LFI / path traversal.
     *
     * @param string|null $requested
     * @param array<int, string> $allowedPages
     * @param string $default
     * @return string|null Returns null if requested page is not in allowlist
     */
    function resolve_allowed_page(?string $requested, array $allowedPages, string $default = 'home'): ?string
    {
        $page = trim((string)($requested ?? ''));
        if ($page === '') {
            return $default;
        }
        $page = trim($page, '/');
        if (str_contains($page, '..') || str_contains($page, "\0") || !preg_match('/^[a-zA-Z0-9_\/]+$/', $page)) {
            return null;
        }
        return in_array($page, $allowedPages, true) ? $page : null;
    }
}

if (!function_exists('current_login_type')) {
    function current_login_type(): int
    {
        return (int)($_SESSION['userdata']['login_type'] ?? 0);
    }
}

if (!function_exists('current_user_id')) {
    function current_user_id(): int
    {
        return (int)($_SESSION['userdata']['id'] ?? 0);
    }
}

if (!function_exists('current_admin_type')) {
    function current_admin_type(): int
    {
        return (int)($_SESSION['userdata']['type'] ?? 0);
    }
}

if (!function_exists('is_authenticated_role')) {
    function is_authenticated_role(array $allowedLoginTypes, ?int $requiredAdminType = null): bool
    {
        $uid = current_user_id();
        $ltype = current_login_type();
        if ($uid <= 0 || !in_array($ltype, $allowedLoginTypes, true)) {
            return false;
        }
        if ($requiredAdminType !== null && $ltype === 1 && current_admin_type() !== $requiredAdminType) {
            return false;
        }
        return true;
    }
}

if (!function_exists('require_json_role')) {
    function require_json_role(array $allowedLoginTypes, ?int $requiredAdminType = null): void
    {
        if (!is_authenticated_role($allowedLoginTypes, $requiredAdminType)) {
            $statusCode = current_user_id() > 0 ? 403 : 401;
            http_response_code($statusCode);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'status' => 'failed',
                'msg' => $statusCode === 401 ? 'Authentication required.' : 'Access denied.',
            ]);
            exit;
        }
    }
}

if (!function_exists('require_page_role')) {
    function require_page_role(array $allowedLoginTypes, string $loginRedirect, ?int $requiredAdminType = null): void
    {
        if (!is_authenticated_role($allowedLoginTypes, $requiredAdminType)) {
            if (current_user_id() > 0) {
                $ltype = current_login_type();
                $fallback = match ($ltype) {
                    1 => 'admin/',
                    2 => 'vendor/',
                    3 => '',
                    default => $loginRedirect,
                };
                safe_redirect($fallback);
            }
            safe_redirect($loginRedirect);
        }
    }
}

if (!function_exists('safe_redirect')) {
    function safe_redirect(string $relativeUrl = ''): void
    {
        $target = (defined('base_url') ? base_url : '/') . ltrim($relativeUrl, '/');
        if (!headers_sent()) {
            header('Location: ' . $target);
            exit;
        }
        echo '<script>location.href=' . json_encode($target) . ';</script>';
        exit;
    }
}

if (!function_exists('verify_password_with_legacy_upgrade')) {
    /**
     * Verifies password against bcrypt/argon hash (or legacy md5 hash if present).
     * Returns ['valid' => bool, 'needs_rehash' => bool, 'new_hash' => string|null].
     */
    function verify_password_with_legacy_upgrade(string $plain, string $storedHash): array
    {
        if ($storedHash === '') {
            return ['valid' => false, 'needs_rehash' => false, 'new_hash' => null];
        }

        if (str_starts_with($storedHash, '$2y$') || str_starts_with($storedHash, '$2a$') || str_starts_with($storedHash, '$argon2')) {
            if (!password_verify($plain, $storedHash)) {
                return ['valid' => false, 'needs_rehash' => false, 'new_hash' => null];
            }
            $rehash = password_needs_rehash($storedHash, PASSWORD_BCRYPT);
            return [
                'valid' => true,
                'needs_rehash' => $rehash,
                'new_hash' => $rehash ? password_hash($plain, PASSWORD_BCRYPT) : null,
            ];
        }

        if (preg_match('/^[a-f0-9]{32}$/i', $storedHash) && hash_equals(strtolower($storedHash), md5($plain))) {
            return [
                'valid' => true,
                'needs_rehash' => true,
                'new_hash' => password_hash($plain, PASSWORD_BCRYPT),
            ];
        }

        return ['valid' => false, 'needs_rehash' => false, 'new_hash' => null];
    }
}

if (!function_exists('validate_image_upload')) {
    /**
     * Validates an uploaded image file strictly (size, upload error, MIME type, image dimensions).
     *
     * @return array{valid: bool, mime?: string, width?: int, height?: int, error?: string}
     */
    function validate_image_upload(array $file, int $maxBytes = 5242880): array
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['valid' => false, 'error' => 'File upload failed.'];
        }
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['valid' => false, 'error' => 'Invalid uploaded file.'];
        }
        if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
            return ['valid' => false, 'error' => 'Image file must be under 5 MB.'];
        }

        $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
        $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : @mime_content_type($file['tmp_name']);
        if ($finfo) {
            finfo_close($finfo);
        }

        $allowed = ['image/png', 'image/jpeg'];
        if (!in_array($mime, $allowed, true)) {
            return ['valid' => false, 'error' => 'Only PNG and JPEG images are allowed.'];
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false || ($info[0] ?? 0) <= 0 || ($info[1] ?? 0) <= 0) {
            return ['valid' => false, 'error' => 'Uploaded file is not a valid image.'];
        }

        return [
            'valid' => true,
            'mime' => $mime,
            'width' => (int)$info[0],
            'height' => (int)$info[1],
        ];
    }
}

if (!function_exists('strip_query_string')) {
    function strip_query_string(?string $path): string
    {
        if ($path === null || $path === '') {
            return '';
        }
        $pos = strpos($path, '?');
        return $pos === false ? $path : substr($path, 0, $pos);
    }
}

if (!function_exists('save_uploaded_image')) {
    /**
     * Validates and saves an uploaded PNG/JPEG image. Uses GD resizing if available,
     * otherwise moves the validated file directly.
     *
     * @return string|null Relative path from base_app on success, null on failure
     */
    function save_uploaded_image(array $file, string $relBasePathNoExt, ?int $targetW = null, ?int $targetH = null): ?string
    {
        $check = validate_image_upload($file);
        if (!$check['valid']) {
            return null;
        }

        $relBasePathNoExt = ltrim($relBasePathNoExt, '/');
        $absDir = dirname((defined('base_app') ? base_app : dirname(__DIR__) . '/') . $relBasePathNoExt);
        if (!is_dir($absDir)) {
            @mkdir($absDir, 0775, true);
        }

        $appRoot = defined('base_app') ? base_app : dirname(__DIR__) . '/';
        if (function_exists('imagecreatetruecolor') && function_exists('imagepng')) {
            $w = $targetW ?? $check['width'];
            $h = $targetH ?? $check['height'];
            $gdImg = ($check['mime'] === 'image/png')
                ? @imagecreatefrompng($file['tmp_name'])
                : @imagecreatefromjpeg($file['tmp_name']);
            if ($gdImg) {
                $canvas = imagecreatetruecolor($w, $h);
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
                imagecopyresampled($canvas, $gdImg, 0, 0, 0, 0, $w, $h, $check['width'], $check['height']);
                $relPath = $relBasePathNoExt . '.png';
                $fullPath = $appRoot . $relPath;
                if (is_file($fullPath)) {
                    @unlink($fullPath);
                }
                $ok = imagepng($canvas, $fullPath);
                imagedestroy($gdImg);
                imagedestroy($canvas);
                if ($ok) {
                    return $relPath;
                }
            }
        }

        $ext = ($check['mime'] === 'image/png') ? 'png' : 'jpg';
        $relPath = $relBasePathNoExt . '.' . $ext;
        $fullPath = $appRoot . $relPath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
        return @move_uploaded_file($file['tmp_name'], $fullPath) ? $relPath : null;
    }
}

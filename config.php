<?php
ob_start();
require_once __DIR__ . '/initialize.php';

$tz = (string)env_get('APP_TIMEZONE', 'Asia/Manila');
@ini_set('date.timezone', $tz);
@date_default_timezone_set($tz);

secure_session_start();

require_once base_app . 'classes/DBConnection.php';
require_once base_app . 'classes/SystemSettings.php';

$db = new DBConnection();
$conn = $db->conn;

function redirect($url = '')
{
    safe_redirect((string)$url);
}

function validate_image($file)
{
    $raw = (string)$file;
    $clean = strip_query_string($raw);
    if ($clean !== '' && is_file(base_app . $clean)) {
        return base_url . ltrim($raw, '/');
    }
    return base_url . 'dist/img/no-image-available.png';
}

function isMobileDevice()
{
    $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '') {
        return false;
    }
    $aMobileUA = [
        '/iphone/i',
        '/ipod/i',
        '/ipad/i',
        '/android/i',
        '/blackberry/i',
        '/webos/i',
    ];
    foreach ($aMobileUA as $pattern) {
        if (preg_match($pattern, $ua)) {
            return true;
        }
    }
    return false;
}

function format_num($number = 0, $max_decimal = '')
{
    if (is_numeric($number)) {
        if ($max_decimal !== '' && is_numeric($max_decimal)) {
            return number_format((float)$number, (int)$max_decimal);
        }
        $ex = explode('.', (string)$number);
        $dec = isset($ex[1]) ? strlen($ex[1]) : 0;
        return number_format((float)$number, $dec);
    }
    return 'Invalid Number';
}

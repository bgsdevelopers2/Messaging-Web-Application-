<?php
if (!defined('base_app')) {
    define('base_app', str_replace('\\', '/', __DIR__) . '/');
}

require_once base_app . 'includes/env.php';
require_once base_app . 'includes/security.php';

if (!defined('base_url')) {
    define('base_url', detect_base_url(base_app));
}

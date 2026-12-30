<?php
$scriptName = basename($_SERVER['SCRIPT_NAME'] ?? '');
$isPublicAuthPage = in_array($scriptName, ['login.php', 'register.php'], true);

if (!$isPublicAuthPage) {
    require_page_role([2], 'vendor/login.php');
} elseif (is_authenticated_role([2])) {
    safe_redirect('vendor/');
}

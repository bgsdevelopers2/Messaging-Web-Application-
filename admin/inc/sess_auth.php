<?php
$scriptName = basename($_SERVER['SCRIPT_NAME'] ?? '');
$isPublicAuthPage = ($scriptName === 'login.php');

if (!$isPublicAuthPage) {
    require_page_role([1], 'admin/login.php');
} elseif (is_authenticated_role([1])) {
    safe_redirect('admin/');
}

<?php
// Authentication functions
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: admin/login.php');
        exit;
    }
}
?>

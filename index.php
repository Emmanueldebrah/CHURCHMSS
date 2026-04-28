<?php
require_once 'config.php';
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('leader/dashboard.php');
    }
} else {
    redirect('login.php');
}
?>

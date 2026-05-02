<?php
require_once __DIR__ . '/../lib/auth.php';
if (current_user()) {
    $path = current_user()['role'] === 'admin' ? '/public/admin/dashboard.php' : '/public/engineer/dashboard.php';
    header("Location: {$path}");
    exit;
}
header('Location: /public/login.php');

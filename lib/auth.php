<?php
session_start();
require_once __DIR__ . '/../config/database.php';

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: /public/login.php');
        exit;
    }
}

function require_role(array $roles) {
    require_login();
    $user = current_user();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        exit('Forbidden');
    }
}

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: /agri_business/public/login.php");
    exit;
}

function require_role($roles = []) {
    if (!in_array($_SESSION['user']['role'], $roles)) {
        die("Access Denied");
    }
}

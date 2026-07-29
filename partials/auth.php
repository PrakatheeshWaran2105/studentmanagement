<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

function isAdmin() {
    return isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
}

function isStudent() {
    return isset($_SESSION["role"]) && $_SESSION["role"] === "student";
}

function requireAdmin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: admin-login.php");
        exit;
    }
    if (!isAdmin()) {
        header("Location: student-dashboard.php");
        exit;
    }
}
?>
<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION["role"]) && $_SESSION["role"] === "student") {
    header("Location: student-dashboard.php");
} else {
    header("Location: dashboard.php");
}
exit;
?>
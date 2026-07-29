<?php

session_start();

require_once __DIR__ . "/config/database.php";

// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
    if (($_SESSION["role"] ?? "") === "admin") {
        header("Location: dashboard.php");
        exit;
    }

    if (($_SESSION["role"] ?? "") === "student") {
        header("Location: student-dashboard.php");
        exit;
    }
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("
            SELECT id, name, email, password, role, profile_image
            FROM users
            WHERE email = ? AND role = 'admin'
            LIMIT 1
        ");

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"] = $user["role"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["profile_image"] = $user["profile_image"] ?? "";

            header("Location: dashboard.php");
            exit;
        }

        $error = "Invalid admin email or password.";
    }
}
?>

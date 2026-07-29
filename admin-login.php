<?php
session_start();
require "config/database.php";

// Redirect if logged in
if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin") {
        header("Location: dashboard.php");
        exit;
    } elseif (isset($_SESSION["role"]) && $_SESSION["role"] === "student") {
        header("Location: student-dashboard.php");
        exit;
    }
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email && $password) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role"] = $user["role"] ?? "admin";
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["profile_image"] = $user["profile_image"] ?? "";
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid admin email or password";
        }
    } else {
        $error = "Please fill in all fields";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Workshop Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <span class="auth-badge admin">🔑 Secret Admin Portal</span>
                <h1>Administrator Login</h1>
                <p>Sign in with administrator credentials</p>
            </div>

            <!-- Admin Credentials Info Box -->
            <div class="alert info" style="font-size: 13px; margin-bottom: 20px;">
                🔑 <strong>Default Admin Credentials:</strong><br>
                Email: <code>admin@gmail.com</code><br>
                Password: <code>admin123</code>
            </div>

            <?php if ($error): ?>
                <div class="alert error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>Admin Email</label>
                    <input type="email" name="email" placeholder="admin@gmail.com" value="<?= htmlspecialchars($_POST['email'] ?? 'admin@gmail.com') ?>" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter admin password" required>
                </div>

                <button type="submit" class="full">Sign In to Admin Dashboard</button>
            </form>

            <div class="auth-footer" style="text-align: right;">
                <a href="register.php">Register New Admin →</a>
            </div>
        </div>
    </div>
</body>
</html>

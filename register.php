<?php
require "config/database.php";
$msg = "";
$type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";
    $role = "admin";

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $msg = "Please enter valid details and a password of at least 6 characters.";
        $type = "error";
    } elseif ($password !== $confirm) {
        $msg = "Passwords do not match.";
        $type = "error";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO users(name, email, password, role) VALUES(?, ?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            $msg = "Admin registration successful! You can login now.";
            $type = "success";
        } catch (PDOException $e) {
            $msg = "Email is already registered.";
            $type = "error";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Registration - Workshop Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <span class="auth-badge admin">🔑 Admin Portal</span>
                <h1>Create Admin Account</h1>
                <p>Register a new administrator user</p>
            </div>

            <?php if ($msg): ?>
                <div class="alert <?= $type ?>">
                    <?= $type === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <form method="post" id="registerForm">
                <div class="form-group">
                    <label>Full Name</label>
                    <input name="name" placeholder="John Doe" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="admin@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input id="password" type="password" name="password" minlength="6" placeholder="Min. 6 characters" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input id="confirm_password" type="password" name="confirm_password" minlength="6" placeholder="Re-enter password" required>
                </div>

                <button type="submit" class="full">Register Admin Account</button>
            </form>

            <div class="auth-footer" style="display: flex; justify-content: space-between;">
                <a href="login.php">← Student Login</a>
                <a href="admin-login.php">Admin Login →</a>
            </div>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
<?php
session_start();
require "config/database.php";

// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
    if (isset($_SESSION["role"]) && $_SESSION["role"] === "student") {
        header("Location: student-dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identifier = trim($_POST["identifier"] ?? "");
    $password   = $_POST["password"] ?? "";

    if ($identifier !== "" && $password !== "") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE email = ? OR student_code = ?");
        $stmt->execute([$identifier, $identifier]);
        $student = $stmt->fetch();

        if ($student && !empty($student["password"]) && password_verify($password, $student["password"])) {
            $_SESSION["user_id"]      = $student["id"];
            $_SESSION["role"]         = "student";
            $_SESSION["user_name"]    = $student["name"];
            $_SESSION["email"]        = $student["email"];
            $_SESSION["student_code"] = $student["student_code"];
            $_SESSION["profile_image"] = $student["profile_image"] ?? "";
            header("Location: student-dashboard.php");
            exit;
        } else {
            $error = "Invalid student code/email or password.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Login - Workshop Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <span class="auth-badge student">👨‍🎓 STUDENT LOGIN</span>
                <h1>Student Portal</h1>
                <p>Enter your student code or email to access your dashboard</p>
            </div>

            <?php if ($error): ?>
                <div class="alert error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>Student Code or Email</label>
                    <input type="text" name="identifier"
                           placeholder="e.g. STU1001 or student@example.com"
                           value="<?= htmlspecialchars($_POST['identifier'] ?? '') ?>"
                           required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="full btn-student">Sign In as Student</button>
            </form>

            <div class="auth-footer">
                New student?
                <a href="student-register.php" style="color: var(--student-primary); font-weight: 700;">
                    Create New Student Account →
                </a>
            </div>
        </div>
    </div>
</body>
</html>

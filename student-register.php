<?php
session_start();
require "config/database.php";

$msg = "";
$type = "";

// Generate a suggested default Student Code
$suggestedCode = "STU" . rand(1000, 9999);

// Fetch list of existing workshops to show in select list or allow custom
$existingWorkshops = [];
try {
    $wsQuery = $conn->query("SELECT DISTINCT workshop_name FROM students WHERE workshop_name IS NOT NULL AND workshop_name != ''");
    $existingWorkshops = $wsQuery->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["student_code"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $college = trim($_POST["college_name"] ?? "");
    $workshop = trim($_POST["workshop_name"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

    if (!$code || !$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$department || !$workshop) {
        $msg = "Please fill in all required fields marked with *";
        $type = "error";
    } elseif (strlen($password) < 6) {
        $msg = "Password must be at least 6 characters long.";
        $type = "error";
    } elseif ($password !== $confirm) {
        $msg = "Passwords do not match.";
        $type = "error";
    } else {
        // Photo upload handling
        $profileImagePath = null;
        if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES["profile_image"]["tmp_name"];
            $fileName = $_FILES["profile_image"]["name"];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ["jpg", "jpeg", "png", "webp", "gif"];

            if (in_array($fileExt, $allowed)) {
                $newFileName = "student_" . time() . "_" . rand(100, 999) . "." . $fileExt;
                $uploadDir = __DIR__ . "/uploads/";
                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $targetFile = $uploadDir . $newFileName;
                if (move_uploaded_file($fileTmp, $targetFile)) {
                    $profileImagePath = "uploads/" . $newFileName;
                }
            }
        }

        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO students(student_code, name, email, password, profile_image, phone, department, college_name, workshop_name, status) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$code, $name, $email, $hashedPassword, $profileImagePath, $phone, $department, $college, $workshop]);
            
            $msg = "Registration successful! You can now sign in to your student portal.";
            $type = "success";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), "student_code") !== false) {
                $msg = "Student Code '$code' is already registered. Please choose another code.";
            } elseif (strpos($e->getMessage(), "email") !== false) {
                $msg = "Email address '$email' is already registered. Please log in.";
            } else {
                $msg = "Registration failed: " . $e->getMessage();
            }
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
    <title>Student Registration - Workshop Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card" style="max-width: 580px;">
            <div class="auth-header">
                <span class="auth-badge student">👨‍🎓 New Student Registration</span>
                <h1>Create Student Account</h1>
                <p>Register for workshops and set up your student portal account</p>
            </div>

            <?php if ($msg): ?>
                <div class="alert <?= $type ?>">
                    <?= $type === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <form method="post" id="registerForm" enctype="multipart/form-data">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label>Profile Picture (Optional)</label>
                    <div class="file-upload-box" onclick="document.getElementById('regPhotoInput').click();">
                        📷 <span class="file-upload-label">Click to select photo</span>
                        <input type="file" name="profile_image" id="regPhotoInput" accept="image/*">
                    </div>
                </div>

                <div class="grid">
                    <div class="form-group">
                        <label>Student Code *</label>
                        <input name="student_code" value="<?= htmlspecialchars($_POST['student_code'] ?? $suggestedCode) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Full Name *</label>
                        <input name="name" placeholder="John Doe" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="student@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input name="phone" placeholder="+1 234 567 890" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Department *</label>
                        <input name="department" placeholder="e.g. Computer Science" value="<?= htmlspecialchars($_POST['department'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>College / Institution Name</label>
                        <input name="college_name" placeholder="e.g. Institute of Technology" value="<?= htmlspecialchars($_POST['college_name'] ?? '') ?>">
                    </div>

                    <div class="form-group" style="grid-column: span 2;">
                        <label>Workshop Name *</label>
                        <input name="workshop_name" placeholder="e.g. Fullstack Web Development" value="<?= htmlspecialchars($_POST['workshop_name'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password *</label>
                        <input id="password" type="password" name="password" minlength="6" placeholder="Min 6 characters" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <input id="confirm_password" type="password" name="confirm_password" minlength="6" placeholder="Re-enter password" required>
                    </div>
                </div>

                <button type="submit" class="full btn-student" style="margin-top: 10px;">Register Student Account</button>
            </form>

            <div class="auth-footer">
                Already registered? <a href="login.php" style="color: var(--student-primary); font-weight: 700;">Sign In to Student Portal →</a>
            </div>
        </div>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>

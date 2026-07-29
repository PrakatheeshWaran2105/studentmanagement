<?php
require "partials/auth.php";
requireAdmin();
require "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["student_code"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "student123";
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $college = trim($_POST["college_name"] ?? "");
    $workshop = trim($_POST["workshop_name"] ?? "");
    $date = $_POST["workshop_date"] ?: null;
    $status = $_POST["status"] ?? "pending";

    // Photo Upload handling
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
        $stmt = $conn->prepare("INSERT INTO students(student_code, name, email, password, profile_image, phone, department, college_name, workshop_name, workshop_date, status) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$code, $name, $email, $hashedPassword, $profileImagePath, $phone, $department, $college, $workshop, $date, $status]);
        
        header("Location: students.php?msg=added");
        exit;
    } catch (PDOException $e) {
        $error = "Student code or email already exists in the system.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Student - Admin Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php require "partials/sidebar.php"; ?>
        <main class="main">
            <div class="header">
                <div>
                    <h1>Add New Student</h1>
                    <p>Register a student for workshops and grant portal login access</p>
                </div>
            </div>

            <div class="card">
                <?php if ($error): ?>
                    <div class="alert error">⚠️ <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Student Photo (Optional)</label>
                        <div class="file-upload-box" onclick="document.getElementById('addPhotoInput').click();">
                            📷 <span class="file-upload-label">Click to select photo</span>
                            <input type="file" name="profile_image" id="addPhotoInput" accept="image/*">
                        </div>
                    </div>

                    <div class="grid">
                        <div class="form-group">
                            <label>Student Code *</label>
                            <input name="student_code" placeholder="e.g. STU1001" required>
                        </div>
                        <div class="form-group">
                            <label>Student Full Name *</label>
                            <input name="name" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" placeholder="student@example.com" required>
                        </div>
                        <div class="form-group">
                            <label>Login Password</label>
                            <input type="password" name="password" placeholder="Default: student123">
                        </div>
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input name="phone" placeholder="+1 234 567 890" required>
                        </div>
                        <div class="form-group">
                            <label>Department *</label>
                            <input name="department" placeholder="Computer Science" required>
                        </div>
                        <div class="form-group">
                            <label>College / Institution</label>
                            <input name="college_name" placeholder="Institute of Technology">
                        </div>
                        <div class="form-group">
                            <label>Workshop Name *</label>
                            <input name="workshop_name" placeholder="Web Development Workshop" required>
                        </div>
                        <div class="form-group">
                            <label>Workshop Date</label>
                            <input type="date" name="workshop_date">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="pending">Pending</option>
                                <option value="active" selected>Active</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a class="btn secondary" href="students.php">Cancel</a>
                        <button type="submit">Save Student & Create Account</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
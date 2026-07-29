<?php
require "partials/auth.php";
requireAdmin();
require "config/database.php";

$id = (int)($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: students.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $code = trim($_POST["student_code"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $college = trim($_POST["college_name"] ?? "");
    $workshop = trim($_POST["workshop_name"] ?? "");
    $date = $_POST["workshop_date"] ?: null;
    $status = $_POST["status"] ?? "pending";
    $newPassword = $_POST["new_password"] ?? "";

    // Admin Photo Upload for Student
    $profileImagePath = $student["profile_image"];
    if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES["profile_image"]["tmp_name"];
        $fileName = $_FILES["profile_image"]["name"];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "webp", "gif"];

        if (in_array($fileExt, $allowed)) {
            $newFileName = "student_" . $id . "_" . time() . "." . $fileExt;
            $uploadDir = __DIR__ . "/uploads/";
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $targetFile = $uploadDir . $newFileName;
            if (move_uploaded_file($fileTmp, $targetFile)) {
                $profileImagePath = "uploads/" . $newFileName;
            }
        } else {
            $error = "Invalid photo format. Use JPG, PNG, or WEBP.";
        }
    }

    if (!$error) {
        try {
            if (!empty($newPassword)) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $u = $conn->prepare("UPDATE students SET student_code=?, name=?, email=?, password=?, profile_image=?, phone=?, department=?, college_name=?, workshop_name=?, workshop_date=?, status=? WHERE id=?");
                $u->execute([$code, $name, $email, $hashedPassword, $profileImagePath, $phone, $department, $college, $workshop, $date, $status, $id]);
            } else {
                $u = $conn->prepare("UPDATE students SET student_code=?, name=?, email=?, profile_image=?, phone=?, department=?, college_name=?, workshop_name=?, workshop_date=?, status=? WHERE id=?");
                $u->execute([$code, $name, $email, $profileImagePath, $phone, $department, $college, $workshop, $date, $status, $id]);
            }

            header("Location: students.php?msg=updated");
            exit;
        } catch (PDOException $e) {
            $error = "Update failed: Student code or email may already be in use by another student.";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student - Admin Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php require "partials/sidebar.php"; ?>
        <main class="main">
            <div class="header">
                <div>
                    <h1>Edit Student Record (Admin Mode)</h1>
                    <p>Modify student credentials, workshop enrollment, and profile photo</p>
                </div>
            </div>

            <div class="card">
                <?php if ($error): ?>
                    <div class="alert error">⚠️ <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Student Photo</label>
                        <div class="file-upload-box" onclick="document.getElementById('editPhotoInput').click();">
                            📷 <span class="file-upload-label">Click to change student photo</span>
                            <input type="file" name="profile_image" id="editPhotoInput" accept="image/*">
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">
                                <?= !empty($student['profile_image']) ? 'Current photo: ' . htmlspecialchars($student['profile_image']) : 'No photo uploaded yet' ?>
                            </div>
                        </div>
                    </div>

                    <div class="grid">
                        <div class="form-group">
                            <label>Student Code *</label>
                            <input name="student_code" value="<?= htmlspecialchars($student['student_code']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Student Full Name *</label>
                            <input name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Reset Password (Leave blank to keep existing)</label>
                            <input type="password" name="new_password" placeholder="Enter new password">
                        </div>
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input name="phone" value="<?= htmlspecialchars($student['phone']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Department *</label>
                            <input name="department" value="<?= htmlspecialchars($student['department']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>College / Institution</label>
                            <input name="college_name" value="<?= htmlspecialchars($student['college_name'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Workshop Name *</label>
                            <input name="workshop_name" value="<?= htmlspecialchars($student['workshop_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Workshop Date</label>
                            <input type="date" name="workshop_date" value="<?= htmlspecialchars($student['workshop_date'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <?php foreach (['pending', 'active', 'completed'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $student['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a class="btn secondary" href="students.php">Cancel</a>
                        <button type="submit">Update Student Record</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
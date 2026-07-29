<?php
require "partials/auth.php";
require "config/database.php";

if (isAdmin()) {
    header("Location: admin-profile.php");
    exit;
}

$studentId = $_SESSION["user_id"];
$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $newPassword = $_POST["new_password"] ?? "";

    // Handle Profile Image Upload
    $profileImagePath = null;
    if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES["profile_image"]["tmp_name"];
        $fileName = $_FILES["profile_image"]["name"];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "webp", "gif"];

        if (in_array($fileExt, $allowed)) {
            $newFileName = "student_" . $studentId . "_" . time() . "." . $fileExt;
            $uploadDir = __DIR__ . "/uploads/";
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $targetFile = $uploadDir . $newFileName;
            if (move_uploaded_file($fileTmp, $targetFile)) {
                $profileImagePath = "uploads/" . $newFileName;
                $_SESSION["profile_image"] = $profileImagePath;
            }
        } else {
            $msg = "Invalid file type. Only JPG, PNG, WEBP, or GIF images are allowed.";
            $msgType = "error";
        }
    }

    if ($msgType !== "error") {
        try {
            if ($profileImagePath && !empty($newPassword)) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE students SET name = ?, phone = ?, password = ?, profile_image = ? WHERE id = ?");
                $stmt->execute([$name, $phone, $hashedPassword, $profileImagePath, $studentId]);
            } elseif ($profileImagePath) {
                $stmt = $conn->prepare("UPDATE students SET name = ?, phone = ?, profile_image = ? WHERE id = ?");
                $stmt->execute([$name, $phone, $profileImagePath, $studentId]);
            } elseif (!empty($newPassword)) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE students SET name = ?, phone = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $phone, $hashedPassword, $studentId]);
            } else {
                $stmt = $conn->prepare("UPDATE students SET name = ?, phone = ? WHERE id = ?");
                $stmt->execute([$name, $phone, $studentId]);
            }

            $_SESSION["user_name"] = $name;
            $msg = "Your profile and data have been updated successfully!";
            $msgType = "success";
        } catch (PDOException $e) {
            $msg = "Failed to update profile: " . $e->getMessage();
            $msgType = "error";
        }
    }
}

// Fetch fresh student record
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    echo "Student record not found.";
    exit;
}

$userInitial = strtoupper(substr($student["name"] ?? "S", 0, 1));
$imgSrc = !empty($student["profile_image"]) && file_exists(__DIR__ . "/" . $student["profile_image"]) ? $student["profile_image"] : "";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Profile & Photo - Workshop System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php require "partials/sidebar.php"; ?>
        <main class="main">
            <div class="header">
                <div>
                    <h1>Student Account Profile</h1>
                    <p>Update your personal information, profile photo, and password</p>
                </div>
            </div>

            <?php if ($msg): ?>
                <div class="alert <?= $msgType ?>">
                    <?= $msgType === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <div class="profile-grid">
                <!-- Left Sidebar Student Card -->
                <div class="profile-card-sidebar">
                    <div class="avatar-wrapper">
                        <?php if ($imgSrc): ?>
                            <div class="profile-large-avatar" style="background-image: url('<?= htmlspecialchars($imgSrc) ?>');"></div>
                        <?php else: ?>
                            <div class="profile-large-avatar student-sidebar-avatar"><?= $userInitial ?></div>
                        <?php endif; ?>
                    </div>
                    <h2 class="profile-name"><?= htmlspecialchars($student["name"]) ?></h2>
                    <span class="profile-role-tag student">Enrolled Student</span>

                    <div style="margin-top: 24px; text-align: left;">
                        <div class="profile-detail-item">
                            <span class="profile-detail-label">Student Code</span>
                            <span class="profile-detail-value"><?= htmlspecialchars($student["student_code"]) ?></span>
                        </div>
                        <div class="profile-detail-item">
                            <span class="profile-detail-label">Status</span>
                            <span class="status <?= htmlspecialchars($student["status"]) ?>">
                                <?= ucfirst($student["status"]) ?>
                            </span>
                        </div>
                        <div class="profile-detail-item">
                            <span class="profile-detail-label">Workshop</span>
                            <span class="profile-detail-value"><?= htmlspecialchars($student["workshop_name"]) ?></span>
                        </div>
                        <div class="profile-detail-item">
                            <span class="profile-detail-label">Department</span>
                            <span class="profile-detail-value"><?= htmlspecialchars($student["department"]) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right Student Edit Form -->
                <div class="card">
                    <h2 class="card-title" style="margin-bottom: 6px;">Edit Profile & Photo</h2>
                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px;">
                        Update your editable details below.
                    </p>

                    <form method="post" enctype="multipart/form-data">
                        <!-- Profile Image Upload Box -->
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label>Profile Picture / Photo</label>
                            <div class="file-upload-box" onclick="document.getElementById('profileImageInput').click();">
                                📷 <span class="file-upload-label">Click to select new profile photo</span>
                                <input type="file" name="profile_image" id="profileImageInput" accept="image/*" onchange="previewFileName(this)">
                                <div id="fileNameDisplay" style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">
                                    <?= $imgSrc ? 'Current photo uploaded' : 'JPEG, PNG, WEBP allowed' ?>
                                </div>
                            </div>
                        </div>

                        <div class="grid">
                            <!-- Editable by Student -->
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input name="phone" value="<?= htmlspecialchars($student['phone']) ?>" required>
                            </div>

                            <!-- Read Only Fields for Student -->
                            <div class="form-group">
                                <label>Student Code (Admin Controlled)</label>
                                <input class="read-only-input" value="<?= htmlspecialchars($student['student_code']) ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>Email Address (Admin Controlled)</label>
                                <input class="read-only-input" value="<?= htmlspecialchars($student['email']) ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>Department (Admin Controlled)</label>
                                <input class="read-only-input" value="<?= htmlspecialchars($student['department']) ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>College / Institution (Admin Controlled)</label>
                                <input class="read-only-input" value="<?= htmlspecialchars($student['college_name'] ?: 'N/A') ?>" readonly>
                            </div>

                            <div class="form-group" style="grid-column: span 2;">
                                <label>New Password (Leave empty to keep existing)</label>
                                <input type="password" name="new_password" placeholder="Enter new password (optional)">
                            </div>
                        </div>

                        <div class="alert info" style="margin-top: 10px;">
                            🔒 Note: Official enrollment details (Student Code, Email, Department, Workshop Name, Status) can only be altered by workshop administrators.
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-student">Save Profile & Photo</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function previewFileName(input) {
            const display = document.getElementById('fileNameDisplay');
            if (input.files && input.files[0]) {
                display.innerText = 'Selected: ' + input.files[0].name;
                display.style.color = '#0d9488';
                display.style.fontWeight = 'bold';
            }
        }
    </script>
</body>
</html>

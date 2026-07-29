<?php
require "partials/auth.php";
requireAdmin();
require "config/database.php";

$adminId = $_SESSION["user_id"];
$msg = "";
$msgType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $newPassword = $_POST["new_password"] ?? "";

    // Handle Profile Image Upload
    $profileImagePath = null;
    if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES["profile_image"]["tmp_name"];
        $fileName = $_FILES["profile_image"]["name"];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ["jpg", "jpeg", "png", "webp", "gif"];

        if (in_array($fileExt, $allowed)) {
            $newFileName = "admin_" . $adminId . "_" . time() . "." . $fileExt;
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
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ?, profile_image = ? WHERE id = ?");
                $stmt->execute([$name, $email, $hashedPassword, $profileImagePath, $adminId]);
            } elseif ($profileImagePath) {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, profile_image = ? WHERE id = ?");
                $stmt->execute([$name, $email, $profileImagePath, $adminId]);
            } elseif (!empty($newPassword)) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?");
                $stmt->execute([$name, $email, $hashedPassword, $adminId]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                $stmt->execute([$name, $email, $adminId]);
            }

            $_SESSION["user_name"] = $name;
            $_SESSION["email"] = $email;
            $msg = "Admin profile updated successfully!";
            $msgType = "success";
        } catch (PDOException $e) {
            $msg = "Email address is already in use by another user.";
            $msgType = "error";
        }
    }
}

// Fetch admin record
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$adminId]);
$admin = $stmt->fetch();

if (!$admin) {
    echo "Admin record not found.";
    exit;
}

$userInitial = strtoupper(substr($admin["name"] ?? "A", 0, 1));
$imgSrc = !empty($admin["profile_image"]) && file_exists(__DIR__ . "/" . $admin["profile_image"]) ? $admin["profile_image"] : "";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Profile - Workshop System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php require "partials/sidebar.php"; ?>
        <main class="main">
            <div class="header">
                <div>
                    <h1>Administrator Profile</h1>
                    <p>Manage your admin account credentials and avatar</p>
                </div>
            </div>

            <?php if ($msg): ?>
                <div class="alert <?= $msgType ?>">
                    <?= $msgType === 'success' ? '✅' : '⚠️' ?> <?= htmlspecialchars($msg) ?>
                </div>
            <?php endif; ?>

            <div class="profile-grid">
                <!-- Left Sidebar Admin Card -->
                <div class="profile-card-sidebar">
                    <div class="avatar-wrapper">
                        <?php if ($imgSrc): ?>
                            <div class="profile-large-avatar" style="background-image: url('<?= htmlspecialchars($imgSrc) ?>');"></div>
                        <?php else: ?>
                            <div class="profile-large-avatar admin-sidebar-avatar"><?= $userInitial ?></div>
                        <?php endif; ?>
                    </div>
                    <h2 class="profile-name"><?= htmlspecialchars($admin["name"]) ?></h2>
                    <span class="profile-role-tag admin">System Administrator</span>

                    <div style="margin-top: 24px; text-align: left;">
                        <div class="profile-detail-item">
                            <span class="profile-detail-label">Email</span>
                            <span class="profile-detail-value"><?= htmlspecialchars($admin["email"]) ?></span>
                        </div>
                        <div class="profile-detail-item">
                            <span class="profile-detail-label">Role Privilege</span>
                            <span class="profile-detail-value">Full Access</span>
                        </div>
                        <div class="profile-detail-item">
                            <span class="profile-detail-label">Created At</span>
                            <span class="profile-detail-value"><?= date("d M Y", strtotime($admin["created_at"])) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right Admin Edit Form -->
                <div class="card">
                    <h2 class="card-title" style="margin-bottom: 6px;">Edit Admin Profile</h2>
                    <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px;">
                        Update your administrator profile details.
                    </p>

                    <form method="post" enctype="multipart/form-data">
                        <!-- Profile Image Upload Box -->
                        <div class="form-group" style="margin-bottom: 20px;">
                            <label>Admin Profile Photo</label>
                            <div class="file-upload-box" onclick="document.getElementById('adminImageInput').click();">
                                📷 <span class="file-upload-label">Click to upload photo</span>
                                <input type="file" name="profile_image" id="adminImageInput" accept="image/*" onchange="previewAdminFile(this)">
                                <div id="adminFileDisplay" style="font-size: 12px; color: var(--text-muted); margin-top: 6px;">
                                    <?= $imgSrc ? 'Current photo uploaded' : 'JPEG, PNG, WEBP allowed' ?>
                                </div>
                            </div>
                        </div>

                        <div class="grid">
                            <div class="form-group">
                                <label>Admin Name *</label>
                                <input name="name" value="<?= htmlspecialchars($admin['name']) ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Email Address *</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required>
                            </div>

                            <div class="form-group" style="grid-column: span 2;">
                                <label>New Admin Password (Leave empty to keep existing)</label>
                                <input type="password" name="new_password" placeholder="Enter new password (optional)">
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit">Update Admin Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function previewAdminFile(input) {
            const display = document.getElementById('adminFileDisplay');
            if (input.files && input.files[0]) {
                display.innerText = 'Selected: ' + input.files[0].name;
                display.style.color = '#4f46e5';
                display.style.fontWeight = 'bold';
            }
        }
    </script>
</body>
</html>

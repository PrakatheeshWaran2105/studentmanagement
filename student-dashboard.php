<?php
require "partials/auth.php";
require "config/database.php";

if (!isStudent()) {
    if (isAdmin()) {
        header("Location: dashboard.php");
        exit;
    }
}

$studentId = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    echo "Student record not found.";
    exit;
}

$hasImg = !empty($student["profile_image"]) && file_exists(__DIR__ . "/" . $student["profile_image"]);
$initial = strtoupper(substr($student["name"], 0, 1));
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Student Portal - Workshop System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php require "partials/sidebar.php"; ?>
        <main class="main">
            <!-- Student Hero Banner -->
            <div class="hero-banner student-hero">
                <h2>Welcome, <?= htmlspecialchars($student["name"]) ?>! 👋</h2>
                <p>Track your registered workshop, check enrollment status, and update your student profile & photo.</p>
            </div>

            <!-- Student Overview Cards -->
            <div class="stats">
                <div class="stat">
                    <p>Student ID Code</p>
                    <h2><?= htmlspecialchars($student["student_code"]) ?></h2>
                    <div class="stat-icon">🆔</div>
                </div>
                <div class="stat">
                    <p>Enrollment Status</p>
                    <h2>
                        <span class="status <?= htmlspecialchars($student["status"]) ?>">
                            <?= ucfirst($student["status"]) ?>
                        </span>
                    </h2>
                    <div class="stat-icon">📌</div>
                </div>
                <div class="stat">
                    <p>My Department</p>
                    <h3 style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-top: 4px;">
                        <?= htmlspecialchars($student["department"]) ?>
                    </h3>
                    <div class="stat-icon">🏛️</div>
                </div>
                <div class="stat">
                    <p>Workshop Date</p>
                    <h3 style="font-size: 20px; font-weight: 800; color: var(--text-dark); margin-top: 4px;">
                        <?= htmlspecialchars($student["workshop_date"] ?: 'Date Pending') ?>
                    </h3>
                    <div class="stat-icon">📅</div>
                </div>
            </div>

            <!-- Registered Workshop Information (No student list table) -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">📖 My Workshop Information</h2>
                    <a href="student-profile.php" class="btn btn-student">Update Photo & Data →</a>
                </div>

                <div class="grid" style="margin-top: 10px;">
                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Workshop Title</span>
                        <span class="profile-detail-value" style="font-size: 16px; color: var(--student-primary);">
                            <?= htmlspecialchars($student["workshop_name"]) ?>
                        </span>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">College / Institution</span>
                        <span class="profile-detail-value"><?= htmlspecialchars($student["college_name"] ?: 'Not Specified') ?></span>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Registered Email</span>
                        <span class="profile-detail-value"><?= htmlspecialchars($student["email"]) ?></span>
                    </div>

                    <div class="profile-detail-item">
                        <span class="profile-detail-label">Phone Number</span>
                        <span class="profile-detail-value"><?= htmlspecialchars($student["phone"]) ?></span>
                    </div>
                </div>
            </div>

            <!-- Profile Summary Widget -->
            <div class="card">
                <div style="display: flex; align-items: center; gap: 18px;">
                    <?php if ($hasImg): ?>
                        <img src="<?= htmlspecialchars($student["profile_image"]) ?>" alt="Profile Photo" style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 3px solid var(--student-primary);">
                    <?php else: ?>
                        <div style="width: 70px; height: 70px; border-radius: 50%; background: var(--student-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: bold;">
                            <?= $initial ?>
                        </div>
                    <?php endif; ?>

                    <div>
                        <h3 style="font-size: 18px; font-weight: 800;"><?= htmlspecialchars($student["name"]) ?></h3>
                        <p style="color: var(--text-muted); font-size: 13px;">Student Code: <?= htmlspecialchars($student["student_code"]) ?> | <?= htmlspecialchars($student["department"]) ?></p>
                        <a href="student-profile.php" style="color: var(--student-primary); font-weight: 700; font-size: 13px; margin-top: 4px; display: inline-block;">Upload Profile Photo & Edit Phone →</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

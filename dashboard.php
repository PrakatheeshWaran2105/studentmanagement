<?php
require "partials/auth.php";
requireAdmin();
require "config/database.php";

$total = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
$active = $conn->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();
$completed = $conn->query("SELECT COUNT(*) FROM students WHERE status='completed'")->fetchColumn();
$workshops = $conn->query("SELECT COUNT(DISTINCT workshop_name) FROM students")->fetchColumn();
$recent = $conn->query("SELECT * FROM students ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Workshop System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php require "partials/sidebar.php"; ?>
        <main class="main">
            <!-- Hero Banner -->
            <div class="hero-banner admin-hero">
                <h2>System Administrator Dashboard</h2>
                <p>Manage workshop registrations, oversee student statuses, and edit portal access.</p>
            </div>

            <div class="stats">
                <div class="stat">
                    <p>Total Registered Students</p>
                    <h2><?= $total ?></h2>
                    <div class="stat-icon">👥</div>
                </div>
                <div class="stat">
                    <p>Active Students</p>
                    <h2><?= $active ?></h2>
                    <div class="stat-icon">⚡</div>
                </div>
                <div class="stat">
                    <p>Completed Workshops</p>
                    <h2><?= $completed ?></h2>
                    <div class="stat-icon">🎓</div>
                </div>
                <div class="stat">
                    <p>Total Workshops</p>
                    <h2><?= $workshops ?></h2>
                    <div class="stat-icon">📚</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Recent Student Registrations</h2>
                    <a href="students.php" style="color: var(--primary); font-weight: 700; font-size: 14px;">Manage All Students →</a>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Student Name</th>
                                <th>Department</th>
                                <th>Workshop</th>
                                <th>Status</th>
                                <th>Admin Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($recent) > 0): ?>
                                <?php foreach ($recent as $r): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($r["student_code"]) ?></strong></td>
                                        <td><?= htmlspecialchars($r["name"]) ?></td>
                                        <td><?= htmlspecialchars($r["department"]) ?></td>
                                        <td><?= htmlspecialchars($r["workshop_name"]) ?></td>
                                        <td>
                                            <span class="status <?= htmlspecialchars($r["status"]) ?>">
                                                <?= ucfirst($r["status"]) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a class="edit" href="edit-student.php?id=<?= $r["id"] ?>">Edit All</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 20px;">
                                        No student registrations found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php
require "partials/auth.php";
requireAdmin();
require "config/database.php";

$q = trim($_GET["search"] ?? "");

if ($q !== "") {
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_code LIKE ? OR name LIKE ? OR department LIKE ? OR workshop_name LIKE ? ORDER BY id DESC");
    $v = "%$q%";
    $stmt->execute([$v, $v, $v, $v]);
    $students = $stmt->fetchAll();
} else {
    $students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll();
}

$msg = $_GET["msg"] ?? "";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Students - Admin Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php require "partials/sidebar.php"; ?>
        <main class="main">
            <div class="header">
                <div>
                    <h1>Manage Workshop Students</h1>
                    <p>Full administrator control panel to manage, edit, or remove registered students</p>
                </div>
                <a class="btn" href="add-student.php">➕ Add New Student</a>
            </div>

            <div class="card">
                <?php if ($msg === "added"): ?>
                    <div class="alert success">✅ Student added successfully!</div>
                <?php elseif ($msg === "updated"): ?>
                    <div class="alert success">✅ Student updated successfully!</div>
                <?php elseif ($msg === "deleted"): ?>
                    <div class="alert success">🗑️ Student removed successfully!</div>
                <?php endif; ?>

                <form class="search" method="get">
                    <input name="search" value="<?= htmlspecialchars($q) ?>" placeholder="Search student code, name, department, or workshop...">
                    <button type="submit">Search</button>
                    <?php if ($q !== ""): ?>
                        <a class="btn secondary" href="students.php">Clear</a>
                    <?php endif; ?>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Student</th>
                                <th>Department & College</th>
                                <th>Workshop</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Admin Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($students) > 0): ?>
                                <?php foreach ($students as $r): ?>
                                    <?php 
                                    $hasImg = !empty($r["profile_image"]) && file_exists(__DIR__ . "/" . $r["profile_image"]);
                                    $initial = strtoupper(substr($r["name"], 0, 1));
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($r["student_code"]) ?></strong></td>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <?php if ($hasImg): ?>
                                                    <img src="<?= htmlspecialchars($r["profile_image"]) ?>" alt="Avatar" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                                                <?php else: ?>
                                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: #4f46e5; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px;">
                                                        <?= $initial ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <strong><?= htmlspecialchars($r["name"]) ?></strong><br>
                                                    <small style="color: var(--text-muted);"><?= htmlspecialchars($r["email"]) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($r["department"]) ?><br>
                                            <small style="color: var(--text-muted);"><?= htmlspecialchars($r["college_name"] ?: 'N/A') ?></small>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($r["workshop_name"]) ?><br>
                                            <small style="color: var(--text-muted);"><?= htmlspecialchars($r["workshop_date"] ?: 'TBA') ?></small>
                                        </td>
                                        <td><?= htmlspecialchars($r["phone"]) ?></td>
                                        <td>
                                            <span class="status <?= htmlspecialchars($r["status"]) ?>">
                                                <?= ucfirst($r["status"]) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="actions">
                                                <a class="edit" href="edit-student.php?id=<?= $r["id"] ?>">Edit All</a>
                                                <a class="delete" onclick="return confirmDelete()" href="delete-student.php?id=<?= $r["id"] ?>">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 30px;">
                                        No students found matching your criteria.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
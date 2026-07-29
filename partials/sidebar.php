<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['role'] ?? 'admin';
$userName = $_SESSION['user_name'] ?? 'User';
$userInitial = strtoupper(substr($userName, 0, 1));
$profileImage = $_SESSION['profile_image'] ?? '';
?>
<aside class="sidebar <?= $userRole === 'admin' ? 'admin-sidebar' : 'student-sidebar' ?>">
    <div class="logo">
        <span class="logo-badge"><?= $userRole === 'admin' ? '⚙️' : '🎓' ?></span>
        <span><?= $userRole === 'admin' ? 'Admin Portal' : 'Student Portal' ?></span>
    </div>
    
    <nav class="nav-section">
        <?php if ($userRole === 'admin'): ?>
            <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                📊 Overview Dashboard
            </a>
            <a href="students.php" class="<?= ($currentPage === 'students.php' || $currentPage === 'add-student.php' || $currentPage === 'edit-student.php') ? 'active' : '' ?>">
                👥 Manage Students
            </a>
            <a href="add-student.php" class="<?= $currentPage === 'add-student.php' ? 'active' : '' ?>">
                ➕ Add New Student
            </a>
            <a href="admin-profile.php" class="<?= $currentPage === 'admin-profile.php' ? 'active' : '' ?>">
                👤 Admin Profile
            </a>
        <?php else: ?>
            <a href="student-dashboard.php" class="<?= $currentPage === 'student-dashboard.php' ? 'active' : '' ?>">
                🎓 My Dashboard
            </a>
            <a href="student-profile.php" class="<?= $currentPage === 'student-profile.php' ? 'active' : '' ?>">
                👤 Student Profile & Photo
            </a>
        <?php endif; ?>

        <a href="logout.php" class="logout-btn-link" title="Logout">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
            <span>Logout</span>
        </a>
    </nav>
    
    <div class="sidebar-user">
        <div class="user-profile-summary">
            <?php if ($profileImage && file_exists(__DIR__ . "/../" . $profileImage)): ?>
                <div class="user-avatar" style="background-image: url('<?= htmlspecialchars($profileImage) ?>');"></div>
            <?php else: ?>
                <div class="user-avatar"><?= $userInitial ?></div>
            <?php endif; ?>
            <div class="user-info">
                <div class="user-name"><?= htmlspecialchars($userName) ?></div>
                <div class="user-role"><?= htmlspecialchars(ucfirst($userRole)) ?></div>
            </div>
        </div>

        <a href="logout.php" class="logout-icon-btn" title="Logout">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                <polyline points="16 17 21 12 16 7"></polyline>
                <line x1="21" y1="12" x2="9" y2="12"></line>
            </svg>
        </a>
    </div>
</aside>
<?php
require_once __DIR__ . "/../config/database.php";

echo "Updating database schema...\n";

try {
    // Add role column to users table if not exists
    $conn->exec("ALTER TABLE users ADD COLUMN role ENUM('admin', 'student') DEFAULT 'admin' AFTER password");
    echo "Added 'role' column to 'users' table.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "'role' column already exists in 'users'.\n";
    } else {
        echo "Users table update notice: " . $e->getMessage() . "\n";
    }
}

try {
    // Add password column to students table if not exists
    $conn->exec("ALTER TABLE students ADD COLUMN password VARCHAR(255) NULL AFTER email");
    echo "Added 'password' column to 'students' table.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "'password' column already exists in 'students'.\n";
    } else {
        echo "Students table update notice: " . $e->getMessage() . "\n";
    }
}

// Update existing students who don't have a password set to default password 'student123'
$defaultPassword = password_hash("student123", PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE students SET password = ? WHERE password IS NULL OR password = ''");
$stmt->execute([$defaultPassword]);
$count = $stmt->rowCount();
if ($count > 0) {
    echo "Updated $count students with default password 'student123'.\n";
}

echo "Database schema update completed successfully!\n";
?>

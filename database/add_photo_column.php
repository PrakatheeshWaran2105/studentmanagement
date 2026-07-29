<?php
require_once __DIR__ . "/../config/database.php";

echo "Adding profile_image columns...\n";

// Ensure uploads directory exists
$uploadDir = __DIR__ . "/../uploads";
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
    echo "Created 'uploads' directory.\n";
}

try {
    $conn->exec("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL AFTER role");
    echo "Added 'profile_image' column to 'users' table.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "'profile_image' column already exists in 'users'.\n";
    } else {
        echo "Users table notice: " . $e->getMessage() . "\n";
    }
}

try {
    $conn->exec("ALTER TABLE students ADD COLUMN profile_image VARCHAR(255) NULL AFTER password");
    echo "Added 'profile_image' column to 'students' table.\n";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "'profile_image' column already exists in 'students'.\n";
    } else {
        echo "Students table notice: " . $e->getMessage() . "\n";
    }
}

echo "Photo column update complete!\n";
?>

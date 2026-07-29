<?php
require_once __DIR__ . "/../config/database.php";

echo "Seeding default Admin credentials...\n";

$adminEmail = "admin@gmail.com";
$adminPassword = "admin123";
$adminName = "System Administrator";
$hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);

try {
    // Check if admin@gmail.com exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    $user = $stmt->fetch();

    if ($user) {
        // Update password and role
        $update = $conn->prepare("UPDATE users SET password = ?, role = 'admin', name = ? WHERE email = ?");
        $update->execute([$hashedPassword, $adminName, $adminEmail]);
        echo "Updated existing admin account ($adminEmail).\n";
    } else {
        // Insert new admin
        $insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
        $insert->execute([$adminName, $adminEmail, $hashedPassword]);
        echo "Created default admin account ($adminEmail).\n";
    }
} catch (PDOException $e) {
    echo "Admin seed error: " . $e->getMessage() . "\n";
}

echo "Admin seeding completed! Credentials -> Email: admin@gmail.com | Password: admin123\n";
?>

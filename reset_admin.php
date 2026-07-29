<?php
require_once __DIR__ . "/../config/database.php";
$newPassword = password_hash("admin123", PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = 'admin@gmail.com'");
$stmt->execute([$newPassword]);
echo "Admin password reset. Rows affected: " . $stmt->rowCount() . "\n";
// Verify it works
$check = $conn->prepare("SELECT password FROM users WHERE email = 'admin@gmail.com'");
$check->execute();
$row = $check->fetch();
if ($row && password_verify("admin123", $row["password"])) {
    echo "Verification: admin123 NOW WORKS for admin@gmail.com\n";
} else {
    echo "Verification FAILED\n";
}
?>

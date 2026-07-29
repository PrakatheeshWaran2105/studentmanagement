<?php
require "partials/auth.php";
requireAdmin();
require "config/database.php";

$id = (int)($_GET["id"] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: students.php?msg=deleted");
exit;
?>
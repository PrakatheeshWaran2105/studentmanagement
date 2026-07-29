<?php

try {
    $conn = new PDO(
        "mysql:host=" . getenv('DB_HOST') .
        ";port=" . getenv('DB_PORT') .
        ";dbname=" . getenv('DB_NAME') .
        ";charset=utf8mb4",
        getenv('DB_USER'),
        getenv('DB_PASSWORD')
    );

    echo "Database Connected Successfully";

} catch (PDOException $e) {
    die($e->getMessage());
}
?>

<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=user_system", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["error" => "MySQL connection error: " . $e->getMessage()]);
    exit;
}
?>

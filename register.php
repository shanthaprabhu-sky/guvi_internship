<?php
require 'dbmysql.php'; // MySQL PDO connection

$required = ['username', 'password', 'email', 'phone', 'dob', 'location'];
foreach ($required as $field) {
    if (!isset($_POST[$field])) {
        echo json_encode(["error" => "Missing required field: $field"]);
        exit;
    }
}

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$email = $_POST['email'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$location = $_POST['location'];

try {
    $stmt = $pdo->prepare("INSERT INTO users (username, password, email, phone, dob, location) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$username, $password, $email, $phone, $dob, $location]);
    echo json_encode(["success" => "Registration Success", "redirect" => "login.html"]);
} catch (PDOException $e) {
    echo json_encode(["error" => "Registration failed: " . $e->getMessage()]);
}
?>

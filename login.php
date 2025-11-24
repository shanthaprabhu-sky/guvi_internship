<?php
require 'dbmysql.php'; // MySQL PDO connection
require 'redis.php';  // Redis connection

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    echo json_encode(["error" => "Username and password required"]);
    exit;
}

$username = $_POST['username'];
$password = $_POST['password'];

try {
    $stmt = $pdo->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $token = bin2hex(random_bytes(16)); // Generate random token
        $redis->set("session:$token", $user['id'], 3600); // Expire in 1 hour
        echo json_encode(["success" => true, "token" => $token]);
    } else {
        echo json_encode(["success" => false, "message" => "Invalid username or password"]);
    }
} catch (Exception $e) {
    echo json_encode(["error" => "Login failed: " . $e->getMessage()]);
}
?>
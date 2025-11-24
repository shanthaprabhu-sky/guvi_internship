<?php
require 'redis.php';    // Redis connection
require 'dbmysql.php';  // MySQL connection

if (!isset($_POST['token'])) {
    echo json_encode(["error" => "Token required"]);
    exit;
}

$token = $_POST['token'];

try {
    $user_id = $redis->get("session:$token");
    if (!$user_id) {
        echo json_encode(["error" => "Session expired"]);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(["error" => "Session check failed: " . $e->getMessage()]);
    exit;
}

// Profile fetch
if (isset($_POST['fetch'])) {
    try {
        $stmt = $pdo->prepare("SELECT username, phone, dob, email, location FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            echo json_encode([
                'username' => $user['username'],
                'phone' => $user['phone'],
                'dob' => $user['dob'],
                'email' => $user['email'],
                'location' => $user['location']
            ]);
        } else {
            echo json_encode(["error" => "User not found"]);
        }
    } catch (Exception $e) {
        echo json_encode(["error" => "Profile fetch failed: " . $e->getMessage()]);
    }
    exit;
}

// Profile update
$required = ['username', 'phone', 'dob', 'email', 'location'];
foreach ($required as $field) {
    if (!isset($_POST[$field])) {
        echo json_encode(["error" => "Missing field: $field"]);
        exit;
    }
}

try {
    $stmt = $pdo->prepare("UPDATE users SET username = ?, phone = ?, dob = ?, email = ?, location = ? WHERE id = ?");
    $stmt->execute([$_POST['username'], $_POST['phone'], $_POST['dob'], $_POST['email'], $_POST['location'], $user_id]);
    echo json_encode(["success" => "Profile updated"]);
} catch (Exception $e) {
    echo json_encode(["error" => "Profile update failed: " . $e->getMessage()]);
}
?>

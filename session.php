<?php
require 'redis.php';

if (isset($_POST['logout']) && isset($_POST['token'])) {
    try {
        $redis->del("session:" . $_POST['token']);
        echo json_encode(["success" => "Logged out"]);
    } catch (Exception $e) {
        echo json_encode(["error" => "Logout failed: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["error" => "Invalid request"]);
}
?>

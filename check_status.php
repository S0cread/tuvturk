<?php
session_start();
define('SECURE_ACCESS', true);
require_once 'config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error']);
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT wait FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    if ($user['wait'] == 1) {
        echo json_encode(['status' => 'approved']);
    } elseif ($user['wait'] == 2) {
        echo json_encode(['status' => 'error']);
    } elseif ($user['wait'] == 3) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'waiting']);
    }
} else {
    echo json_encode(['status' => 'error']);
}
?> 
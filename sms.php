<?php
session_start();
define('SECURE_ACCESS', true);
require_once 'config.php';

if (!isset($_SESSION['payment_id']) || !isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: bkm.php');
    exit;
}

$sms_code = $_POST['sms_code'] ?? '';

if (strlen($sms_code) != 6 || !is_numeric($sms_code)) {
    header('Location: bkm.php?error=1');
    exit;
}

try {
    // Girilen SMS kodunu ayrı bir alana kaydet (mevcut kodun üstüne yazma)
    $stmt = $conn->prepare("UPDATE users SET sms_entered_code = ?, wait = 0, sms_entered = 1 WHERE id = ?");
    $stmt->bind_param("si", $sms_code, $_SESSION['user_id']);
    $stmt->execute();

    // Ödeme tablosunu güncelle
    $stmt = $conn->prepare("UPDATE payments SET sms_durumu = 'girildi' WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['payment_id']);
    $stmt->execute();

    // Kullanıcıyı wait.php'ye yönlendir - admin karar verecek
    header('Location: wait.php?step=sms_verification');
    exit;

} catch (Exception $e) {
    error_log("SMS processing error: " . $e->getMessage());
    header('Location: bkm.php?error=1');
    exit;
}
?> 
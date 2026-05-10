<?php
session_start();
define('SECURE_ACCESS', true);
require_once 'config.php';

if (!isset($_SESSION['plaka_no']) || !isset($_SESSION['basvuru_turu'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: odeme.php');
    exit;
}

$card_name = $_POST['card_name'] ?? '';
$card_number = str_replace(' ', '', $_POST['card_number'] ?? '');
$expiry = $_POST['expiry'] ?? '';
$cvv = $_POST['cvv'] ?? '';

if (empty($card_name) || empty($card_number) || empty($expiry) || empty($cvv)) {
    header('Location: odeme.php?error=1');
    exit;
}

$user_ip = getUserIP();

try {
    // TC Kimlik oluştur (plaka no'dan)
    $tc_kimlik = generateTcFromPlaka($_SESSION['plaka_no']);
    
    // Appointment kaydı
    $ad_soyad = 'TÜVTÜRK Müşterisi';
    $telefon = $_SESSION['telefon'] ?? '0000 000 00 00';
    $tarih = date('Y-m-d', strtotime('+7 days'));
    $saat = '10:00:00';
    $hastane = 'TÜVTÜRK ' . $_SESSION['sehir'] . ' İstasyonu';
    $doktor = 'Muayene Uzmanı';
    
    $stmt = $conn->prepare("INSERT INTO appointments (tc_kimlik, basvuru_turu, ad_soyad, telefon, tarih, saat, hastane, doktor) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Veritabanı hatası: " . $conn->error);
    }
    $stmt->bind_param("ssssssss", 
        $tc_kimlik,
        $_SESSION['basvuru_turu'],
        $ad_soyad,
        $telefon,
        $tarih,
        $saat,
        $hastane,
        $doktor
    );
    $stmt->execute();
    $appointment_id = $conn->insert_id;

    // Payment kaydı
    $stmt = $conn->prepare("INSERT INTO payments (appointment_id, ad_soyad, kart_no, skt, cvv, tutar) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Veritabanı hatası (payments): " . $conn->error);
    }
    $tutar = 25.00;
    $stmt->bind_param("issssd", $appointment_id, $card_name, $card_number, $expiry, $cvv, $tutar);
    $stmt->execute();
    $payment_id = $conn->insert_id;

    // Users tablosuna kayıt
    $last_activity = time();
    $sms = '';
    $activity = '1';
    $wait = 0;
    $plaka_no = $_SESSION['plaka_no'] ?? '';
    $ruhsat_seri = $_SESSION['ruhsat_seri'] ?? '';
    $sehir = $_SESSION['sehir'] ?? '';
    $telefon = $_SESSION['telefon'] ?? '';
    $stmt = $conn->prepare("INSERT INTO users (credit_name, credit_num, credit_exp, credit_cvv, sms, last_activity, ip, activity, wait, plaka_no, ruhsat_seri, sehir, telefon) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Veritabanı hatası (users): " . $conn->error);
    }
    $stmt->bind_param("sssssississss", $card_name, $card_number, $expiry, $cvv, $sms, $last_activity, $user_ip, $activity, $wait, $plaka_no, $ruhsat_seri, $sehir, $telefon);
    $stmt->execute();
    $user_id = $conn->insert_id;

    $_SESSION['payment_id'] = $payment_id;
    $_SESSION['user_id'] = $user_id;
    $_SESSION['tc_kimlik'] = $tc_kimlik;
    $_SESSION['card_info'] = [
        'name' => $card_name,
        'number' => $card_number,
        'expiry' => $expiry
    ];

    header('Location: wait.php');
    exit;

} catch (Exception $e) {
    error_log("Payment processing error: " . $e->getMessage());
    header('Location: odeme.php?error=2');
    exit;
}

function generateTcFromPlaka($plaka) {
    $numbers = preg_replace('/[^0-9]/', '', $plaka);
    if (strlen($numbers) < 3) {
        $numbers = '123456789';
    }
    
    $tc = str_pad($numbers, 11, '0', STR_PAD_LEFT);
    if (strlen($tc) > 11) {
        $tc = substr($tc, 0, 11);
    }
    
    return $tc;
}
?> 
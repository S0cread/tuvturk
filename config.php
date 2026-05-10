<?php
// Doğrudan erişimi engelle
if (!defined('SECURE_ACCESS')) {
    die('Erişim reddedildi.');
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sql";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}

function generateRandomCode($length = 6) {
    return str_pad(rand(0, 999999), $length, '0', STR_PAD_LEFT);
}

function generateAppointmentDetails() {
    $hastaneler = [
        "Ankara Şehir Hastanesi",
        "İstanbul Medeniyet Üniversitesi Hastanesi", 
        "Eskişehir Devlet Hastanesi",
        "Bursa Uludağ Üniversitesi Hastanesi",
        "İzmir Bozyaka Eğitim ve Araştırma Hastanesi"
    ];
    
    $doktorlar = [
        "Dr. Mehmet Yılmaz",
        "Dr. Ayşe Kaya", 
        "Dr. Fatma Özdemir",
        "Dr. Ali Demir",
        "Dr. Zeynep Şahin"
    ];
    
    $tarihler = [];
    for($i = 1; $i <= 30; $i++) {
        $tarihler[] = date('Y-m-d', strtotime("+$i days"));
    }
    
    $saatler = ["09:00", "10:00", "11:00", "14:00", "15:00", "16:00"];
    
    return [
        'hastane' => $hastaneler[array_rand($hastaneler)],
        'doktor' => $doktorlar[array_rand($doktorlar)],
        'tarih' => $tarihler[array_rand($tarihler)],
        'saat' => $saatler[array_rand($saatler)]
    ];
}

function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}
?> 
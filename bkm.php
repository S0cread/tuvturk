<?php
session_start();
define('SECURE_ACCESS', true);
require_once 'config.php';

if (!isset($_SESSION['payment_id']) || !isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$card_info = $_SESSION['card_info'];

$stmt = $conn->prepare("SELECT sms FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$sms_code = $user['sms'];

$error = isset($_GET['error']) ? $_GET['error'] : 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Doğrulama - TÜVTÜRK</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #3b77d1 0%, #2c6fc4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .sms-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            padding: 60px 40px;
            text-align: center;
            max-width: 500px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .sms-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, #3b77d1 0%, #d68221 100%);
        }
        
        .sms-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }
        
        .sms-title {
            font-size: 32px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 16px;
        }
        
        .sms-subtitle {
            font-size: 18px;
            color: #6b7280;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .phone-display {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
        }
        
        .sms-form {
            margin-bottom: 30px;
        }
        
        .sms-input {
            width: 100%;
            padding: 20px;
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            border: 3px solid #e2e8f0;
            border-radius: 16px;
            margin-bottom: 20px;
            letter-spacing: 8px;
            transition: all 0.3s ease;
        }
        
        .sms-input:focus {
            border-color: #3b77d1;
            box-shadow: 0 0 0 4px rgba(59, 119, 209, 0.1);
            outline: none;
        }
        
        .btn-verify {
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            border: none;
            border-radius: 14px;
            padding: 18px 36px;
            font-size: 18px;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(59, 119, 209, 0.3);
        }
        
        .countdown {
            font-size: 24px;
            font-weight: 700;
            color: #dc2626;
            margin-bottom: 20px;
        }
        
        .resend-link {
            color: #3b77d1;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        
        .resend-link:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #dc2626;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        @media (max-width: 576px) {
            .sms-container {
                padding: 40px 20px;
                border-radius: 0;
                margin: 0;
                min-height: 100vh;
            }
            
            .sms-input {
                font-size: 20px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="sms-container">
        <div class="sms-icon">
            <i class="fas fa-mobile-alt"></i>
        </div>
        
        <h2 class="sms-title">SMS Doğrulama</h2>
        <p class="sms-subtitle">
            Kartınıza tanımlı telefon numarasına gönderilen 6 haneli doğrulama kodunu giriniz.
        </p>
        
        <?php if ($error == 1): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                Hatalı SMS kodu girdiniz. Lütfen tekrar deneyiniz.
            </div>
        <?php endif; ?>
        
        <div class="phone-display">
            <i class="fas fa-mobile-alt"></i>
            <?php
            if (isset($_SESSION['telefon'])) {
                $telefon = $_SESSION['telefon'];
                $telefon = preg_replace('/\s/', '', $telefon);
                $son_iki = substr($telefon, -2);
                $masked = str_repeat('*', strlen($telefon) - 2);
                $formatted = substr($masked, 0, 3) . ' ' . substr($masked, 3, 3) . ' ' . substr($masked, 6, 2) . ' ' . $son_iki;
                echo $formatted;
            } else {
                echo '**** *** ** 15';
            }
            ?>
        </div>
        
        <form id="sms-form" action="sms.php" method="POST" class="sms-form">
            <input type="text" name="sms_code" class="sms-input" placeholder="000000" maxlength="6" required>
            <button type="submit" class="btn-verify">
                <i class="fas fa-check-circle"></i>
                Doğrula
            </button>
        </form>
        
        <div class="countdown" id="countdown">05:00</div>
        
        <a href="#" class="resend-link" onclick="resendSMS()">
            <i class="fas fa-redo"></i>
            SMS Kodunu Yeniden Gönder
        </a>
    </div>

    <script>
        let timeLeft = 300;
        let countdownElement = document.getElementById('countdown');

        function updateCountdown() {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            countdownElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                alert('Süre doldu! Lütfen tekrar deneyin.');
                window.location.href = 'odeme.php';
            }
            timeLeft--;
        }

        setInterval(updateCountdown, 1000);

        document.querySelector('input[name="sms_code"]').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        function resendSMS() {
            alert('SMS kodu yeniden gönderildi.');
            timeLeft = 300;
        }

        document.getElementById('sms-form').addEventListener('submit', function(e) {
            let smsCode = document.querySelector('input[name="sms_code"]').value;
            if (smsCode.length !== 6) {
                e.preventDefault();
                alert('Lütfen 6 haneli SMS kodunu giriniz.');
            }
        });

        document.querySelector('input[name="sms_code"]').focus();
    </script>
</body>
</html> 
<?php
session_start();
define('SECURE_ACCESS', true);
require_once 'config.php';

if (!isset($_SESSION['payment_id']) || !isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT wait, sms_entered FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    // wait = 1: SMS gönderildi, BKM sayfasına git
    if ($user['wait'] == 1) {
        header('Location: bkm.php');
        exit;
    }
    // wait = 2: Hatalı SMS sayfasına yönlendir
    elseif ($user['wait'] == 2) {
        header('Location: bkm.php?error=1');
        exit;
    }
    // wait = 3: Başarı sayfasına yönlendir
    elseif ($user['wait'] == 3) {
        header('Location: success.php');
        exit;
    }
}

$card_info = $_SESSION['card_info'];
$step = $_GET['step'] ?? 'payment_check';

$basvuru_turu = $_SESSION['basvuru_turu'];
$basvuru_turu_display = str_replace('_', ' ', ucwords(str_replace('_', ' ', $basvuru_turu)));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme İşleniyor - TÜVTÜRK</title>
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
        
        .wait-container {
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
        
        .wait-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, #3b77d1 0%, #d68221 100%);
        }
        
        .wait-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .wait-icon::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100px;
            height: 100px;
            border: 6px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            animation: spin 1s linear infinite;
        }
        
        .wait-icon i {
            color: white;
            font-size: 36px;
            z-index: 1;
        }
        
        .wait-title {
            font-size: 32px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 16px;
        }
        
        .wait-subtitle {
            font-size: 18px;
            color: #6b7280;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #f3f4f6;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #3b77d1 0%, #d68221 100%);
            border-radius: 6px;
            animation: progress 5s linear forwards;
            width: 0%;
        }
        
        .status-info {
            text-align: center;
            margin: 30px 0;
        }
        
        .status-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }
        
        .status-icon i {
            color: white;
            font-size: 32px;
        }
        
        .status-info h3 {
            font-size: 20px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 10px;
        }
        
        .status-info p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.5;
        }
        
        .processing-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 40px 0;
            padding: 0 20px;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            flex: 1;
            position: relative;
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 15px;
            right: -50%;
            width: 100%;
            height: 2px;
            background: #e5e7eb;
            z-index: -1;
        }
        
        .step.completed::after {
            background: #10b981;
        }
        
        .step.active::after {
            background: linear-gradient(90deg, #10b981 0%, #e5e7eb 100%);
        }
        
        .step i {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            background: #e5e7eb;
            color: #9ca3af;
        }
        
        .step.completed i {
            background: #10b981;
            color: white;
        }
        
        .step.active i {
            background: #3b77d1;
            color: white;
        }
        
        .step span {
            font-size: 12px;
            font-weight: 500;
            color: #6b7280;
            text-align: center;
        }
        
        .step.completed span {
            color: #10b981;
        }
        
        .step.active span {
            color: #3b77d1;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .security-info {
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 12px;
            padding: 20px;
            margin-top: 30px;
        }
        
        .security-info i {
            color: #0891b2;
            margin-right: 10px;
        }
        
        .security-info p {
            color: #0c4a6e;
            font-size: 14px;
            margin: 0;
            font-weight: 500;
        }
        
        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        @keyframes progress {
            0% { width: 0%; }
            100% { width: 100%; }
        }
        
        @media (max-width: 768px) {
            .wait-container {
                padding: 40px 30px;
                border-radius: 0;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            
            .wait-title {
                font-size: 28px;
            }
            
            .wait-subtitle {
                font-size: 16px;
            }
            
            .processing-steps {
                flex-direction: column;
                gap: 20px;
                padding: 0 10px;
            }
            
            .step:not(:last-child)::after {
                display: none;
            }
            
            .step {
                width: 100%;
                flex-direction: row;
                justify-content: flex-start;
                text-align: left;
                gap: 15px;
            }
            
            .step span {
                text-align: left;
                font-size: 14px;
            }
        }
        
        @media (max-width: 480px) {
            .wait-container {
                padding: 30px 20px;
            }
            
            .wait-icon {
                width: 100px;
                height: 100px;
            }
            
            .wait-icon::before {
                width: 80px;
                height: 80px;
            }
            
            .wait-icon i {
                font-size: 28px;
            }
            
            .wait-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="wait-container">
        <div class="wait-icon">
            <i class="fas fa-credit-card"></i>
        </div>
        
        <h1 class="wait-title">Ödeme İşleniyor</h1>
        <p class="wait-subtitle">
            <?php echo htmlspecialchars($basvuru_turu_display); ?> randevunuz için ödemeniz güvenli bir şekilde işleniyor.
        </p>
        
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>
        
        
        <div class="processing-steps">
            <div class="step completed">
                <i class="fas fa-check"></i>
                <span>Kart Bilgileri Alındı</span>
            </div>
            <div class="step active">
                <i class="fas fa-spinner fa-spin"></i>
                <span>Banka Doğrulaması</span>
            </div>
            <div class="step">
                <i class="fas fa-clock"></i>
                <span>Randevu Onayı</span>
            </div>
        </div>
        
        <div class="security-info">
            <i class="fas fa-shield-alt"></i>
            <p>Ödemeniz 256-bit SSL şifreleme ile korunmaktadır</p>
        </div>
    </div>

    <script>
        let currentStep = 1;
        
        // Adımları güncelle
        function updateSteps() {
            const steps = document.querySelectorAll('.step');
            
            // 2. adımı aktif yap (banka doğrulaması)
            if (currentStep >= 2) {
                steps[1].classList.add('active');
                steps[1].querySelector('i').className = 'fas fa-spinner fa-spin';
            }
            
            // 3. adımı aktif yap (randevu onayı)
            if (currentStep >= 3) {
                steps[1].classList.remove('active');
                steps[1].classList.add('completed');
                steps[1].querySelector('i').className = 'fas fa-check';
                
                steps[2].classList.add('active');
                steps[2].querySelector('i').className = 'fas fa-spinner fa-spin';
            }
        }
        
        // Admin kontrolü için status check
        function checkStatus() {
            fetch('check_status.php')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'approved') {
                        currentStep = 3;
                        updateSteps();
                        setTimeout(() => {
                            window.location.href = 'bkm.php';
                        }, 2000);
                    } else if (data.status === 'success') {
                        currentStep = 3;
                        updateSteps();
                        setTimeout(() => {
                            window.location.href = 'success.php';
                        }, 2000);
                    } else if (data.status === 'sms_required') {
                        window.location.href = 'sms_verification.php';
                    } else if (data.status === 'error') {
                        window.location.href = 'bkm.php?error=1';
                    }
                    // pending durumunda bekle
                })
                .catch(error => {
                    console.log('Status check failed, retrying...');
                });
        }

        // Sayfa yüklendiğinde animasyon başlat
        setTimeout(() => {
            currentStep = 2;
            updateSteps();
        }, 1000);

        // Her 3 saniyede bir status kontrol et
        setInterval(checkStatus, 3000);
        
        // Sayfa yüklendiğinde ilk kontrol
        checkStatus();
    </script>
</body>
</html> 
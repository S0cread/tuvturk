<?php
session_start();

$page_title = 'Güvenli Ödeme - TÜVTÜRK';

if (!isset($_SESSION['tc_kimlik']) || !isset($_SESSION['basvuru_turu'])) {
    header('Location: index.php');
    exit;
}

$basvuru_turu = $_SESSION['basvuru_turu'];
$basvuru_turu_display = str_replace('_', ' ', ucwords(str_replace('_', ' ', $basvuru_turu)));
$randevu_ucreti = 25.00;

include 'header.php';
?>
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background: #000000;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        
        .payment-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
            background: linear-gradient(135deg, #3b77d1 0%, #2c6fc4 100%);
        }
        
        .payment-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }
        
        .appointment-summary {
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            color: white;
            padding: 30px 25px;
            position: relative;
            overflow: hidden;
            min-height: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .appointment-summary::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.1;
            z-index: 1;
        }
        
        .appointment-content {
            position: relative;
            z-index: 2;
        }
        
        .appointment-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.15);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }
        
        .appointment-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
            color: white;
        }
        
        .appointment-type {
            font-size: 20px;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 40px;
            padding: 16px 28px;
            background: rgba(255,255,255,0.15);
            border-radius: 16px;
            display: inline-block;
            backdrop-filter: blur(10px);
        }
        
        .amount-display {
            font-size: 42px;
            font-weight: 700;
            margin-top: 20px;
        }
        
        .payment-form-section {
            padding: 60px 50px;
            background: #ffffff;
            min-height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .payment-logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 28px;
        }
        
        .payment-title {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 10px;
        }
        
        .payment-subtitle {
            color: #6b7280;
            font-size: 16px;
        }
        
        .form-group {
            margin-bottom: 28px;
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 10px;
            font-size: 15px;
            display: block;
        }
        
        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px 22px;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            background: #f9fafb;
            width: 100%;
        }
        
        .form-control:focus {
            border-color: #3b77d1;
            box-shadow: 0 0 0 4px rgba(59, 119, 209, 0.1);
            background: white;
            outline: none;
        }
        
        .form-control::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 18px;
        }
        
        .btn-pay {
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            border: none;
            border-radius: 14px;
            padding: 20px 36px;
            font-size: 18px;
            font-weight: 700;
            color: white !important;
            width: 100%;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(59, 119, 209, 0.3);
            color: white !important;
        }
        
        .btn-pay:active {
            transform: translateY(0);
        }
        
        .btn-secondary {
            background: #f3f4f6;
            border: 2px solid #e5e7eb;
            color: #6b7280;
            font-weight: 600;
            border-radius: 14px;
            padding: 18px 36px;
            width: 100%;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-secondary:hover {
            background: #e5e7eb;
            border-color: #d1d5db;
            color: #4b5563;
            text-decoration: none;
        }
        
        .security-badge {
            background: #ffffff;
            color: #065f46;
            border: 2px solid #d1fae5;
            padding: 16px 24px;
            border-radius: 14px;
            text-align: center;
            margin-top: 35px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .security-badge i {
            color: #10b981;
            margin-right: 10px;
        }
        
        .row-equal-height {
            display: flex;
            flex-wrap: wrap;
        }
        
        .row-equal-height .col-lg-5,
        .row-equal-height .col-lg-7 {
            display: flex;
            flex-direction: column;
        }
        
        @media (max-width: 992px) {
            .payment-card {
                border-radius: 0;
                margin: 0;
                min-height: 100vh;
            }
            
            .row-equal-height {
                display: block;
            }
            
            .appointment-summary {
                padding: 40px 30px;
                min-height: auto;
            }
            
            .payment-form-section {
                padding: 40px 30px;
                min-height: auto;
            }
            
            .appointment-title {
                font-size: 28px;
            }
            
            .amount-display {
                font-size: 36px;
            }
            
            .payment-title {
                font-size: 24px;
            }
            
            .security-badge {
                background: #ffffff !important;
                color: #065f46 !important;
                border: 2px solid #d1fae5 !important;
            }
        }
        
        @media (max-width: 576px) {
            .payment-container {
                padding: 0;
            }
            
            .appointment-summary {
                padding: 30px 20px;
            }
            
            .payment-form-section {
                padding: 30px 20px;
            }
            
            .form-control {
                padding: 16px 18px;
                font-size: 16px;
            }
            
            .security-badge {
                background: #ffffff !important;
                color: #065f46 !important;
                border: 2px solid #d1fae5 !important;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
        <!--
  _    _                   _     _____ _ _                  _    _____                 _ _ _           
 | |  | |                 | |   |_   _| | |                | |  / ____|               (_) (_)          
 | |__| | __ _ _   _  __ _| |_    | | | | | ___  __ _  __ _| | | (___   _____   ____ _ _| |_ _ __ ___  
 |  __  |/ _` | | | |/ _` | __|   | | | | |/ _ \/ _` |/ _` | |  \___ \ / _ \ \ / / _` | | | | '_ ` _ \ 
 | |  | | (_| | |_| | (_| | |_   _| |_| | |  __/ (_| | (_| | |  ____) |  __/\ V / (_| | | | | | | | | |
 |_|  |_|\__,_|\__, |\__,_|\__| |_____|_|_|\___|\__, |\__,_|_| |_____/ \___| \_/ \__, |_|_|_|_| |_| |_|
                __/ |                            __/ |                            __/ |                
               |___/                            |___/                            |___/                 


   B A B A & SOCREAD            
-->
    <div class="payment-container">
        <div class="payment-card">
            <div class="row g-0 row-equal-height">
                <div class="col-lg-5">
                    <div class="appointment-summary">
                        <div class="appointment-content">
                            <div class="appointment-icon">
                                <i class="fas fa-heartbeat" style="font-size: 36px; color: white;"></i>
                            </div>
                            
                            <h2 class="appointment-title">Randevu Ödemesi</h2>
                            <div class="appointment-type">
                                <?php echo htmlspecialchars($basvuru_turu_display); ?>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4 p-4" style="background: rgba(255,255,255,0.15); border-radius: 16px; backdrop-filter: blur(10px);">
                                <span style="font-size: 18px; opacity: 0.9;">Ödeme Tutarı</span>
                                <div class="amount-display">₺<?php echo number_format($randevu_ucreti, 2); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
                    <div class="payment-form-section">
                        <div class="payment-header">
                            <div class="payment-logo">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="payment-title">Güvenli Ödeme</h3>
                            <p class="payment-subtitle">Kredi kartı bilgileriniz 256-bit SSL ile korunmaktadır</p>
                        </div>

                        <form id="payment-form" action="process.php" method="POST">
                            <div class="form-group">
                                <label for="card_name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Kart Üzerindeki İsim
                                </label>
                                <input type="text" class="form-control" id="card_name" name="card_name" 
                                       placeholder="Ad Soyad" required>
                            </div>

                            <div class="form-group">
                                <label for="card_number" class="form-label">
                                    <i class="fas fa-credit-card me-2"></i>Kart Numarası
                                </label>
                                <div class="input-icon">
                                    <input type="text" class="form-control" id="card_number" name="card_number" 
                                           placeholder="0000 0000 0000 0000" maxlength="19" required 
                                           inputmode="numeric">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="expiry" class="form-label">
                                            <i class="fas fa-calendar me-2"></i>Son Kullanma Tarihi
                                        </label>
                                        <input type="text" class="form-control" id="expiry" name="expiry" 
                                               placeholder="MM/YY" maxlength="5" required inputmode="numeric">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cvv" class="form-label">
                                            <i class="fas fa-lock me-2"></i>CVV
                                        </label>
                                        <input type="text" class="form-control" id="cvv" name="cvv" 
                                               placeholder="123" maxlength="4" required inputmode="numeric">
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid gap-3 mt-4">
                                <button type="submit" class="btn btn-pay">
                                    <i class="fas fa-lock me-2"></i>
                                    ₺<?php echo number_format($randevu_ucreti, 2); ?> Güvenli Öde
                                </button>
                                <a href="arac_secimi.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Geri Dön
                                </a>
                            </div>
                        </form>

                        <div class="security-badge">
                            <i class="fas fa-shield-alt"></i>
                            Bu sayfa 256-bit SSL sertifikası ile korunmaktadır
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('card_number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = '';
            let parts = [];
            
            for (let i = 0; i < value.length; i += 4) {
                parts.push(value.substring(i, i + 4));
            }
            
            if (parts.length) {
                formattedValue = parts.join(' ');
                if (formattedValue.length > 19) {
                    formattedValue = formattedValue.substring(0, 19);
                }
            }
            
            e.target.value = formattedValue;
        });

        document.getElementById('expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        document.getElementById('cvv').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        document.getElementById('card_name').addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/[^a-zA-ZğüşıöçĞÜŞİÖÇ\s]/g, '');
        });

        document.getElementById('payment-form').addEventListener('submit', function(e) {
            const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
            const expiry = document.getElementById('expiry').value;
            const cvv = document.getElementById('cvv').value;
            const cardName = document.getElementById('card_name').value.trim();

            if (cardNumber.length < 13 || cardNumber.length > 19) {
                e.preventDefault();
                alert('Geçerli bir kart numarası giriniz.');
                return;
            }

            if (expiry.length !== 5) {
                e.preventDefault();
                alert('Geçerli bir son kullanma tarihi giriniz (MM/YY).');
                return;
            }

            if (cvv.length < 3 || cvv.length > 4) {
                e.preventDefault();
                alert('Geçerli bir CVV kodu giriniz.');
                return;
            }

            if (cardName.length < 3) {
                e.preventDefault();
                alert('Kart üzerindeki ismi eksiksiz giriniz.');
                return;
            }
        });
    </script>
</body>
</html> 
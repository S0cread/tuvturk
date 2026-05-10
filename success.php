<?php
session_start();
define('SECURE_ACCESS', true);
require_once 'config.php';

if (!isset($_SESSION['payment_id']) || !isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Veritabanından appointment bilgilerini al
$stmt = $conn->prepare("SELECT a.*, p.* FROM appointments a LEFT JOIN payments p ON a.id = p.appointment_id WHERE p.id = ?");
$stmt->bind_param("i", $_SESSION['payment_id']);
$stmt->execute();
$result = $stmt->get_result();
$appointment_data = $result->fetch_assoc();

$card_info = $_SESSION['card_info'];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme Başarılı - TÜVTÜRK</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background: #f8fafc;
            min-height: 100vh;
            margin: 0;
            padding: 20px 0;
        }
        
        .success-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 20px;
            min-height: calc(100vh - 40px);
            display: flex;
            align-items: center;
        }
        
        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            width: 100%;
        }
        
        .card-header {
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            padding: 40px 40px 30px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            color: white;
        }
        
        .mhrs-logo {
            max-height: 60px;
            margin-bottom: 20px;
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 36px;
            backdrop-filter: blur(10px);
        }
        
        .success-title {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }
        
        .success-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
            font-weight: 500;
        }
        
        .card-body {
            padding: 40px;
        }
        
        .appointment-details {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .details-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
        }
        
        .details-title i {
            color: #3b82f6;
            margin-right: 10px;
            font-size: 18px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        
        .detail-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }
        
        .detail-value {
            color: #1e293b;
            font-size: 15px;
            font-weight: 600;
            text-align: right;
        }
        
        .amount-value {
            color: #059669;
            font-size: 18px;
            font-weight: 700;
        }
        
        .appointment-number {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-family: 'SF Mono', Consolas, monospace;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        
        .alert-custom {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 30px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .alert-custom i {
            color: #16a34a;
            margin-right: 10px;
        }
        
        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .btn-custom {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            border: none;
            border-radius: 12px;
            padding: 14px 24px;
            font-size: 15px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
            color: white;
        }
        
        .btn-secondary-custom {
            background: #f8fafc;
            border: 2px solid #e5e7eb;
            color: #6b7280;
        }
        
        .btn-secondary-custom:hover {
            background: #e5e7eb;
            border-color: #d1d5db;
            color: #4b5563;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(107, 114, 128, 0.2);
        }
        
        .appointment-number-container {
            text-align: center;
            padding: 20px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        
        .appointment-number-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        @media (max-width: 576px) {
            .success-container {
                padding: 0 15px;
            }
            
            .card-header {
                padding: 30px 25px 20px;
            }
            
            .card-body {
                padding: 30px 25px;
            }
            
            .success-title {
                font-size: 24px;
            }
            
            .appointment-details {
                padding: 20px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }
            
            .detail-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-card">
            <div class="card-header">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                <h2 class="success-title">Ödeme Başarılı!</h2>
                <p class="success-subtitle">Araç muayene randevunuz başarıyla oluşturuldu</p>
            </div>
            
            <div class="card-body">
                <div class="appointment-details">
                    <h5 class="details-title">
                        <i class="fas fa-calendar-check"></i>
                        Randevu Bilgileri
                    </h5>
                    
                    <div class="detail-row">
                        <span class="detail-label">Müşteri Adı</span>
                        <span class="detail-value"><?php echo htmlspecialchars($appointment_data['ad_soyad']); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Plaka No</span>
                        <span class="detail-value"><?php echo htmlspecialchars($_SESSION['plaka_no'] ?? ''); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Araç Türü</span>
                        <span class="detail-value"><?php echo htmlspecialchars(str_replace('_', ' ', ucwords(str_replace('_', ' ', $appointment_data['basvuru_turu'])))); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">TÜVTÜRK İstasyonu</span>
                        <span class="detail-value"><?php echo htmlspecialchars($appointment_data['hastane']); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Muayene Uzmanı</span>
                        <span class="detail-value"><?php echo htmlspecialchars($appointment_data['doktor']); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Randevu Tarihi</span>
                        <span class="detail-value"><?php echo date('d.m.Y', strtotime($appointment_data['tarih'])); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Randevu Saati</span>
                        <span class="detail-value"><?php echo htmlspecialchars($appointment_data['saat']); ?></span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Ödenen Tutar</span>
                        <span class="detail-value amount-value">₺25,00</span>
                    </div>
                </div>
                
                <div class="alert-custom">
                    <i class="fas fa-mobile-alt"></i>
                    Araç muayene randevu bilgileriniz telefon numaranıza SMS olarak gönderilecektir.
                </div>
                
                <div class="action-buttons">
                    <button class="btn-custom" onclick="window.print()">
                        <i class="fas fa-print"></i>
                        Yazdır
                    </button>
                    <a href="index.php" class="btn-custom btn-secondary-custom">
                        <i class="fas fa-home"></i>
                        Ana Sayfa
                    </a>
                </div>
                
                <div class="appointment-number-container">
                    <div class="appointment-number-label">Randevu Numarası</div>
                    <div class="appointment-number">
                        RDV<?php echo str_pad($_SESSION['payment_id'], 6, '0', STR_PAD_LEFT); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
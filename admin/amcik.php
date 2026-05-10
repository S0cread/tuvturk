<?php
session_start();
define('SECURE_ACCESS', true);
require_once '../config.php';

if (!isAdminLoggedIn()) {
    header('Location: yarrak.php');
    exit;
}

$success_message = '';
if (isset($_POST['action'])) {
    if ($_POST['action'] == 'send_sms' && isset($_POST['user_id'])) {
        $user_id = intval($_POST['user_id']);
        $stmt = $conn->prepare("UPDATE users SET wait = 1 WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $success_message = 'SMS gönderme işlemi başarıyla tamamlandı!';
    }

    if ($_POST['action'] == 'ban_ip' && isset($_POST['user_id'])) {
        $user_id = intval($_POST['user_id']);
        $stmt = $conn->prepare("UPDATE users SET ip_ban = 1 WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $success_message = 'IP adresi başarıyla yasaklandı!';
    }

    if ($_POST['action'] == 'send_to_error' && isset($_POST['user_id'])) {
        $user_id = intval($_POST['user_id']);
        $stmt = $conn->prepare("UPDATE users SET wait = 2 WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $success_message = 'Kullanıcı hatalı SMS sayfasına yönlendirildi!';
    }

    if ($_POST['action'] == 'send_to_success' && isset($_POST['user_id'])) {
        $user_id = intval($_POST['user_id']);
        $stmt = $conn->prepare("UPDATE users SET wait = 3 WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $success_message = 'Kullanıcı başarı sayfasına yönlendirildi!';
    }

    if ($_POST['action'] == 'delete_log' && isset($_POST['user_id'])) {
        $user_id = intval($_POST['user_id']);
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $success_message = 'Log başarıyla silindi!';
    }
}

if (isset($_GET['success'])) {
    switch($_GET['success']) {
        case 'sms_sent': $success_message = 'SMS gönderme işlemi başarıyla tamamlandı!'; break;
        case 'ip_banned': $success_message = 'IP adresi başarıyla yasaklandı!'; break;
    }
}

$users_result = $conn->query("SELECT * FROM users ORDER BY id DESC");
$total_users = $users_result ? $users_result->num_rows : 0;

// Veritabanı kayıtları
$appointments_result = $conn->query("SELECT a.*, p.* FROM appointments a LEFT JOIN payments p ON a.id = p.appointment_id ORDER BY a.id DESC LIMIT 50");
$total_appointments = $appointments_result ? $appointments_result->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B A B A - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #000000;
            color: #ffffff;
            overflow-x: hidden;
            line-height: 1.5;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a1a1a 0%, #0d0d0d 100%);
            border-right: 1px solid rgba(255,255,255,0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            backdrop-filter: blur(20px);
        }
        
        .sidebar-header {
            padding: 32px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            text-align: center;
        }
        
        .logo {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.02em;
        }
        
        .logo-subtitle {
            font-size: 10px;
            color: rgba(255,255,255,0.5);
            font-weight: 600;
            margin-top: 6px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }
        
        .nav-menu {
            padding: 24px 16px;
        }
        
        .nav-item {
            margin-bottom: 4px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s ease;
            position: relative;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.9);
        }
        
        .nav-link.active {
            background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 122, 255, 0.4);
        }
        
        .nav-link i {
            width: 18px;
            margin-right: 12px;
            font-size: 14px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 280px;
            background: #000000;
        }
        
        .topbar {
            background: rgba(28, 28, 30, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            padding: 20px 32px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .topbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #007AFF;
            margin-bottom: 8px;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 13px;
            color: rgba(255,255,255,0.6);
            font-weight: 500;
        }
        
        .content-section {
            padding: 32px;
        }
        
        .data-table {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }
        
        .table-header {
            background: linear-gradient(135deg, #2d2d2d 0%, #3a3a3a 100%);
            padding: 24px 28px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .table-title {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            display: flex;
            align-items: center;
        }
        
        .table-title i {
            margin-right: 10px;
            color: #007AFF;
            font-size: 16px;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .modern-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .modern-table th {
            background: #2d2d2d;
            color: rgba(255,255,255,0.6);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 16px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .modern-table td {
            padding: 20px 24px;
            color: #ffffff;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            vertical-align: middle;
            min-height: 80px;
        }
        
        .modern-table tr:hover {
            background: rgba(255,255,255,0.02);
        }
        
        .credit-card {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border-radius: 12px;
            padding: 16px;
            width: 260px;
            height: 160px;
            position: relative;
            box-shadow: 0 6px 24px rgba(0,0,0,0.25);
            border: 1px solid rgba(255,255,255,0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            overflow: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        .credit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .credit-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.35);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }
        
        .card-type i {
            font-size: 24px;
            color: #ffffff;
            opacity: 0.9;
        }
        
        .card-chip {
            width: 32px;
            height: 24px;
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 1px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        
        .chip-line {
            width: 20px;
            height: 1.5px;
            background: rgba(0,0,0,0.3);
            border-radius: 1px;
        }
        
        .card-number {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: 1.5px;
            margin-bottom: 16px;
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .card-number:hover {
            color: #64d2ff;
        }
        
        .copy-icon {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0;
            transition: all 0.2s ease;
            font-size: 12px;
        }
        
        .card-number:hover .copy-icon,
        .card-name:hover .copy-icon,
        .card-exp:hover .copy-icon,
        .cvv-code:hover .copy-icon {
            opacity: 1;
        }
        
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        
        .card-holder {
            flex: 1;
        }
        
        .card-label {
            font-size: 7px;
            color: rgba(255,255,255,0.7);
            font-weight: 500;
            letter-spacing: 0.8px;
            margin-bottom: 3px;
            font-family: 'Inter', sans-serif;
        }
        
        .card-name {
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }
        
        .card-name:hover {
            color: #64d2ff;
        }
        
        .card-expiry {
            text-align: center;
            margin: 0 12px;
        }
        
        .card-exp {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }
        
        .card-exp:hover {
            color: #64d2ff;
        }
        
        .card-cvv {
            text-align: right;
        }
        
        .cvv-code {
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            background: rgba(0,0,0,0.2);
            padding: 3px 6px;
            border-radius: 3px;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }
        
        .cvv-code:hover {
            background: rgba(0,0,0,0.3);
            color: #64d2ff;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            display: inline-block;
            white-space: nowrap;
            box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        
        .status-waiting {
            background: rgba(255, 159, 10, 0.15);
            color: #ff9f0a;
            border: 1px solid rgba(255, 159, 10, 0.3);
        }
        
        .status-sent {
            background: rgba(52, 199, 89, 0.15);
            color: #34c759;
            border: 1px solid rgba(52, 199, 89, 0.3);
        }
        
        .status-banned {
            background: rgba(255, 69, 58, 0.15);
            color: #ff453a;
            border: 1px solid rgba(255, 69, 58, 0.3);
        }
        
        .sms-code {
            background: linear-gradient(135deg, #FF6B35 0%, #F7931E 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            font-family: 'SF Mono', Consolas, monospace;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: 2px;
            display: inline-block;
            box-shadow: 0 4px 16px rgba(255, 107, 53, 0.4);
            border: 2px solid rgba(255,255,255,0.3);
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        }
        
        .ip-address {
            font-family: 'SF Mono', Consolas, monospace;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            background: linear-gradient(135deg, #8E8E93 0%, #AEAEB2 100%);
            padding: 6px 12px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(142, 142, 147, 0.3);
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-action {
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            border: 1px solid rgba(255,255,255,0.1);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #34c759 0%, #30d158 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(52, 199, 89, 0.4);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ff453a 0%, #ff6961 100%);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 69, 58, 0.4);
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ff9f0a 0%, #ffb83a 100%);
            color: white;
        }
        
        .btn-warning:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 159, 10, 0.4);
            color: white;
        }
        
        .btn-info {
            background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%);
            color: white;
        }
        
        .btn-info:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 122, 255, 0.4);
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #8e8e93 0%, #aeaeb2 100%);
            color: white;
        }
        
        .btn-secondary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(142, 142, 147, 0.4);
            color: white;
        }
        
        .alert {
            background: linear-gradient(135deg, #34c759 0%, #30d158 100%);
            border: 1px solid rgba(52, 199, 89, 0.3);
            color: white;
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .time-ago {
            color: rgba(255,255,255,0.5);
            font-size: 11px;
        }
        
        .empty-state {
            text-align: center;
            padding: 48px;
            color: rgba(255,255,255,0.5);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .content-section {
                padding: 20px;
            }
            
            .topbar {
                padding: 16px 20px;
            }
            
            .page-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo">B A B A</div>
                <div class="logo-subtitle">Admin Dashboard</div>
            </div>
            
            <nav class="nav-menu">
                <div class="nav-item">
                    <a href="amcik.php" class="nav-link active">
                        <i class="fas fa-users"></i>
                        Kullanıcılar
                    </a>
                </div>
                <div class="nav-item">
                    <a href="payments.php" class="nav-link">
                        <i class="fas fa-credit-card"></i>
                        Ödemeler
                    </a>
                </div>
                <div class="nav-item">
                    <a href="sik.php" class="nav-link">
                        <i class="fas fa-cog"></i>
                        Ayarlar
                    </a>
                </div>
                <div class="nav-item">
                    <a href="bosal.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                        Çıkış
                    </a>
                </div>
            </nav>
        </div>
        
        <div class="main-content">
            <div class="topbar">
                <div class="topbar-content">
                    <h1 class="page-title">Kullanıcı Yönetimi</h1>
                </div>
            </div>
            
            <div class="content-section">
                <?php if ($success_message): ?>
                <div class="alert">
                    <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                    <?php echo $success_message; ?>
                </div>
                <?php endif; ?>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $total_users; ?></div>
                        <div class="stat-label">Toplam Kullanıcı</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="online-count">0</div>
                        <div class="stat-label">Aktif Oturum</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="waiting-count">0</div>
                        <div class="stat-label">Beklemede</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="banned-count">0</div>
                        <div class="stat-label">Yasaklı IP</div>
                    </div>
                </div>

                <div class="data-table">
                    <div class="table-header">
                        <div class="table-title">
                            <i class="fas fa-list"></i>
                            Kullanıcı Listesi
                        </div>
                    </div>
                    <div class="table-container">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Araç Bilgileri</th>
                                    <th>Kart Bilgileri</th>
                                    <th>SMS Kodu</th>
                                    <th>Durum</th>
                                    <th>IP Adres</th>
                                    <th>Son Aktivite</th>
                                    <th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($users_result && $users_result->num_rows > 0): ?>
                                    <?php while ($user = $users_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <strong style="color: #007AFF;">#<?php echo $user['id']; ?></strong>
                                        </td>
                                        <td>
                                            <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                                                <div>
                                                    <small style="color: rgba(255,255,255,0.5);">Plaka:</small><br>
                                                    <strong style="color: #fff;"><?php echo htmlspecialchars($user['plaka_no'] ?? '-'); ?></strong>
                                                </div>
                                                <div>
                                                    <small style="color: rgba(255,255,255,0.5);">Ruhsat:</small><br>
                                                    <strong style="color: #fff;"><?php echo htmlspecialchars($user['ruhsat_seri'] ?? '-'); ?></strong>
                                                </div>
                                                <div>
                                                    <small style="color: rgba(255,255,255,0.5);">Şehir:</small><br>
                                                    <span style="color: #34c759;"><?php echo htmlspecialchars($user['sehir'] ?? '-'); ?></span>
                                                </div>
                                                <div>
                                                    <small style="color: rgba(255,255,255,0.5);">Telefon:</small><br>
                                                    <span style="color: #007AFF;"><?php echo htmlspecialchars($user['telefon'] ?? '-'); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="credit-card">
                                <div class="card-header">
                                    <div class="card-type">
                                        <i class="fab fa-cc-visa"></i>
                                    </div>
                                    <div class="card-chip">
                                        <div class="chip-line"></div>
                                        <div class="chip-line"></div>
                                        <div class="chip-line"></div>
                                        <div class="chip-line"></div>
                                    </div>
                                </div>
                                <div class="card-number" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_num']); ?>', this)">
                                    <?php echo chunk_split(htmlspecialchars($user['credit_num']), 4, ' '); ?>
                                    <i class="fas fa-copy copy-icon"></i>
                                </div>
                                <div class="card-footer">
                                    <div class="card-holder">
                                        <div class="card-label">CARD HOLDER</div>
                                        <div class="card-name" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_name']); ?>', this)">
                                            <?php echo strtoupper(htmlspecialchars($user['credit_name'])); ?>
                                            <i class="fas fa-copy copy-icon"></i>
                                        </div>
                                    </div>
                                    <div class="card-expiry">
                                        <div class="card-label">VALID THRU</div>
                                        <div class="card-exp" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_exp']); ?>', this)">
                                            <?php echo htmlspecialchars($user['credit_exp']); ?>
                                            <i class="fas fa-copy copy-icon"></i>
                                        </div>
                                    </div>
                                    <div class="card-cvv">
                                        <div class="card-label">CVV</div>
                                        <div class="cvv-code" onclick="copyToClipboard('<?php echo htmlspecialchars($user['credit_cvv']); ?>', this)">
                                            <?php echo htmlspecialchars($user['credit_cvv']); ?>
                                            <i class="fas fa-copy copy-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                                                                <td>
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <?php if ($user['sms']): ?>
                                    <div>
                                        <small style="color: rgba(255,255,255,0.6); font-size: 10px;">GÖNDERILEN:</small><br>
                                        <span class="sms-code"><?php echo $user['sms']; ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (isset($user['sms_entered_code']) && $user['sms_entered_code']): ?>
                                    <div>
                                        <small style="color: rgba(255,255,255,0.6); font-size: 10px;">GİRİLEN:</small><br>
                                        <span class="sms-code" style="background: linear-gradient(135deg, #FF3B30 0%, #FF6961 100%);">
                                            <?php echo $user['sms_entered_code']; ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!$user['sms'] && (!isset($user['sms_entered_code']) || !$user['sms_entered_code'])): ?>
                                    <span style="color: rgba(255,255,255,0.4);">Yok</span>
                                <?php endif; ?>
                            </div>
                        </td>
                                        <td>
                                            <div style="display: flex; flex-direction: column; gap: 3px; align-items: flex-start;">
                                                <?php if ($user['wait'] == 1): ?>
                                                    <span class="status-badge status-sent">SMS Gönderildi</span>
                                                <?php elseif ($user['wait'] == 2): ?>
                                                    <span class="status-badge status-banned">Hatalı SMS</span>
                                                <?php elseif ($user['wait'] == 3): ?>
                                                    <span class="status-badge status-sent">Başarılı</span>
                                                <?php else: ?>
                                                    <span class="status-badge status-waiting">Beklemede</span>
                                                <?php endif; ?>
                                                
                                                <?php if ($user['sms_entered'] == 1): ?>
                                                    <span class="status-badge status-sent">SMS Girildi</span>
                                                <?php endif; ?>
                                                
                                                <?php if ($user['ip_ban'] == 1): ?>
                                                    <span class="status-badge status-banned">IP Yasaklı</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="ip-address"><?php echo htmlspecialchars($user['ip']); ?></span>
                                        </td>
                                        <td>
                                            <div class="time-ago">
                                                <?php echo date('d.m.Y H:i', $user['last_activity']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if ($user['wait'] == 0 && $user['ip_ban'] == 0): ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="send_sms">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn-action btn-success" title="SMS Gönder">
                                                            <i class="fas fa-sms"></i>
                                                            SMS
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($user['sms_entered'] == 1): ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="send_to_error">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn-action btn-warning" title="Hatalı SMS'e Gönder">
                                                            <i class="fas fa-exclamation-triangle"></i>
                                                            Hatalı
                                                        </button>
                                                    </form>
                                                    
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="send_to_success">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn-action btn-info" title="Başarı Sayfasına Gönder">
                                                            <i class="fas fa-check"></i>
                                                            Başarı
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <?php if ($user['ip_ban'] == 0): ?>
                                                    <form method="POST" style="display: inline;">
                                                        <input type="hidden" name="action" value="ban_ip">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn-action btn-danger" title="IP Yasakla"
                                                                onclick="return confirm('IP adresini yasaklamak istediğinize emin misiniz?')">
                                                            <i class="fas fa-ban"></i>
                                                            Ban
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete_log">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn-action btn-secondary" title="Log Sil"
                                                            onclick="return confirm('Bu kaydı silmek istediğinize emin misiniz?')">
                                                        <i class="fas fa-trash"></i>
                                                        Sil
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="empty-state">
                                            <i class="fas fa-users" style="font-size: 48px; margin-bottom: 16px; opacity: 0.3;"></i><br>
                                            Henüz kullanıcı bulunmamaktadır.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function refreshTable() {
            fetch('ajax_refresh.php')
                .then(response => response.text())
                .then(data => {
                    document.querySelector('.table-container').innerHTML = data;
                    updateStats();
                })
                .catch(error => console.error('Error:', error));
        }

        setInterval(refreshTable, 5000);

        function updateStats() {
            const rows = document.querySelectorAll('tbody tr');
            let waitingCount = 0;
            let bannedCount = 0;
            let onlineCount = 0;
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length > 1) {
                    const statusCell = cells[3];
                    if (statusCell.textContent.includes('Beklemede')) waitingCount++;
                    if (statusCell.textContent.includes('IP Yasaklı')) bannedCount++;
                    onlineCount++;
                }
            });
            
            document.getElementById('online-count').textContent = onlineCount;
            document.getElementById('waiting-count').textContent = waitingCount;
            document.getElementById('banned-count').textContent = bannedCount;
        }

        function copyToClipboard(text, element) {
            navigator.clipboard.writeText(text).then(function() {
                const originalText = element.innerHTML;
                element.innerHTML = '<i class="fas fa-check"></i> Kopyalandı!';
                element.style.background = 'linear-gradient(135deg, #34c759 0%, #30d158 100%)';
                setTimeout(() => {
                    element.innerHTML = originalText;
                    element.style.background = '';
                }, 1500);
            });
        }

        document.addEventListener('DOMContentLoaded', updateStats);
    </script>
</body>
</html> 
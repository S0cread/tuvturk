<?php
session_start();
define('SECURE_ACCESS', true);
require_once '../config.php';

if (!isAdminLoggedIn()) {
    header('Location: yarrak.php');
    exit;
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error_message = 'Tüm alanları doldurunuz.';
        } elseif ($new_password !== $confirm_password) {
            $error_message = 'Yeni şifreler eşleşmiyor.';
        } elseif (strlen($new_password) < 6) {
            $error_message = 'Şifre en az 6 karakter olmalıdır.';
        } else {
            $admin_id = $_SESSION['admin_id'];
            $stmt = $conn->prepare("SELECT password FROM admin_users WHERE id = ?");
            $stmt->bind_param("i", $admin_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            
            if (password_verify($current_password, $admin['password'])) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                $stmt->bind_param("si", $hashed_password, $admin_id);
                $stmt->execute();
                $success_message = 'Şifreniz başarıyla değiştirildi!';
            } else {
                $error_message = 'Mevcut şifre hatalı.';
            }
        }
    }
    
    if (isset($_POST['add_admin'])) {
        $new_username = $_POST['new_username'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $new_email = $_POST['new_email'] ?? '';
        
        if (empty($new_username) || empty($new_password) || empty($new_email)) {
            $error_message = 'Tüm alanları doldurunuz.';
        } elseif (strlen($new_password) < 6) {
            $error_message = 'Şifre en az 6 karakter olmalıdır.';
        } else {
            $stmt = $conn->prepare("SELECT id FROM admin_users WHERE username = ?");
            $stmt->bind_param("s", $new_username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $error_message = 'Bu kullanıcı adı zaten kullanılıyor.';
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO admin_users (username, password, email) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $new_username, $hashed_password, $new_email);
                $stmt->execute();
                $success_message = 'Yeni admin hesabı başarıyla oluşturuldu!';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B A B A - Ayarlar</title>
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
        
        .content-section {
            padding: 32px;
        }
        
        .settings-card {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 40px;
            max-width: 600px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 10px;
            font-size: 14px;
            display: block;
        }
        
        .form-control {
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 16px 20px;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.05);
            width: 100%;
            color: #ffffff;
        }
        
        .form-control:focus {
            border-color: #007AFF;
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
            background: rgba(255,255,255,0.08);
            outline: none;
        }
        
        .form-control::placeholder {
            color: rgba(255,255,255,0.4);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%);
            border: none;
            border-radius: 12px;
            padding: 16px 32px;
            font-size: 16px;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 122, 255, 0.4);
        }
        
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #34c759 0%, #30d158 100%);
            border: 1px solid rgba(52, 199, 89, 0.3);
            color: white;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #ff453a 0%, #ff6961 100%);
            border: 1px solid rgba(255, 69, 58, 0.3);
            color: white;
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
            
            .settings-card {
                padding: 24px;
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
                    <a href="amcik.php" class="nav-link">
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
                    <a href="sik.php" class="nav-link active">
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
                    <h1 class="page-title">Ayarlar</h1>
                </div>
            </div>
            
            <div class="content-section">
                <div class="settings-card" style="margin-bottom: 32px;">
                    <h2 style="font-size: 24px; font-weight: 700; margin-bottom: 8px; color: #ffffff;">Şifre Değiştir</h2>
                    <p style="color: rgba(255,255,255,0.6); margin-bottom: 32px; font-size: 14px;">Admin hesabı şifrenizi değiştirin</p>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label for="current_password" class="form-label">Mevcut Şifre</label>
                            <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Mevcut şifrenizi girin" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password" class="form-label">Yeni Şifre</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Yeni şifrenizi girin" required minlength="6">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password" class="form-label">Yeni Şifre (Tekrar)</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Yeni şifrenizi tekrar girin" required minlength="6">
                        </div>
                        
                        <button type="submit" name="change_password" class="btn-primary">
                            <i class="fas fa-key" style="margin-right: 8px;"></i>
                            Şifreyi Değiştir
                        </button>
                    </form>
                </div>
                
                <div class="settings-card">
                    <h2 style="font-size: 24px; font-weight: 700; margin-bottom: 8px; color: #ffffff;">Yeni Admin Hesabı Oluştur</h2>
                    <p style="color: rgba(255,255,255,0.6); margin-bottom: 32px; font-size: 14px;">Yeni admin kullanıcısı ekleyin</p>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label for="new_username" class="form-label">Kullanıcı Adı</label>
                            <input type="text" id="new_username" name="new_username" class="form-control" placeholder="Kullanıcı adı girin" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_email" class="form-label">E-posta</label>
                            <input type="email" id="new_email" name="new_email" class="form-control" placeholder="E-posta adresi girin" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_admin_password" class="form-label">Şifre</label>
                            <input type="password" id="new_admin_password" name="new_password" class="form-control" placeholder="Şifre girin" required minlength="6">
                        </div>
                        
                        <button type="submit" name="add_admin" class="btn-primary">
                            <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                            Admin Hesabı Oluştur
                        </button>
                    </form>
                </div>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success" style="margin-top: 24px;">
                        <i class="fas fa-check-circle" style="margin-right: 8px;"></i>
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-error" style="margin-top: 24px;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 8px;"></i>
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>

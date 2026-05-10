<?php
session_start();
define('SECURE_ACCESS', true);
require_once '../config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: amcik.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Sabit admin girişi (hash'li)
    $admin_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; // admin123
    if ($username === 'admin' && password_verify($password, $admin_hash)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = 1;
        header('Location: amcik.php');
        exit;
    }
    
    // Veritabanındaki admin kullanıcıları kontrol et
    $stmt = $conn->prepare("SELECT id, password FROM admin_users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            header('Location: amcik.php');
            exit;
        }
    }
    
    $error = 'Geçersiz kullanıcı adı veya şifre!';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B A B A - Admin Giriş</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1.5;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #007AFF 0%, #5856D6 50%, #AF52DE 100%);
            opacity: 0.1;
            z-index: -1;
        }
        
        .login-container {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
            backdrop-filter: blur(20px);
            position: relative;
            overflow: hidden;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }
        
        .logo-subtitle {
            font-size: 12px;
            color: rgba(255,255,255,0.6);
            font-weight: 500;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 32px;
        }
        
        .welcome-text {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 8px;
            letter-spacing: -0.02em;
        }
        
        .welcome-subtitle {
            font-size: 14px;
            color: rgba(255,255,255,0.6);
            font-weight: 500;
        }
        
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        
        .form-group {
            position: relative;
        }
        
        .form-label {
            font-weight: 600;
            color: rgba(255,255,255,0.8);
            margin-bottom: 8px;
            font-size: 14px;
            display: block;
        }
        
        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            background: rgba(255,255,255,0.05);
            color: #ffffff;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .form-control:focus {
            outline: none;
            border-color: #007AFF;
            background: rgba(255,255,255,0.08);
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        }
        
        .form-control::placeholder {
            color: rgba(255,255,255,0.4);
            font-weight: 400;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.4);
            font-size: 16px;
        }
        
        .form-control.with-icon {
            padding-left: 48px;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%);
            border: none;
            border-radius: 12px;
            padding: 18px 32px;
            font-size: 16px;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 16px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 122, 255, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .error-message {
            background: linear-gradient(135deg, #ff453a 0%, #ff6961 100%);
            color: white;
            padding: 16px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid rgba(255, 69, 58, 0.3);
        }
        
        .security-notice {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            padding: 16px 20px;
            border-radius: 12px;
            margin-top: 32px;
            text-align: center;
            font-size: 12px;
            color: rgba(255,255,255,0.6);
            font-weight: 500;
        }
        
        .security-notice i {
            color: #34c759;
            margin-right: 8px;
        }
        
        @media (max-width: 576px) {
            .login-container {
                margin: 20px;
                padding: 32px 24px;
                border-radius: 20px;
            }
            
            .logo {
                font-size: 28px;
            }
            
            .welcome-text {
                font-size: 20px;
            }
            
            .form-control {
                padding: 14px 18px;
                font-size: 16px;
            }
            
            .form-control.with-icon {
                padding-left: 44px;
            }
            
            .btn-login {
                padding: 16px 28px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">B A B A</div>
            <div class="logo-subtitle">Admin Dashboard</div>
            <h1 class="welcome-text">Hoş Geldiniz</h1>
            <p class="welcome-subtitle">Lütfen giriş bilgilerinizi giriniz</p>
        </div>

        <?php if ($error): ?>
        <div class="error-message">
            <i class="fas fa-exclamation-triangle"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="POST" class="login-form">
            <div class="form-group">
                <label for="username" class="form-label">
                    <i class="fas fa-user" style="margin-right: 6px;"></i>Kullanıcı Adı
                </label>
                <div style="position: relative;">
                    <i class="input-icon fas fa-user"></i>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           class="form-control with-icon" 
                           placeholder="Kullanıcı adınızı giriniz"
                           required 
                           autocomplete="username">
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock" style="margin-right: 6px;"></i>Şifre
                </label>
                <div style="position: relative;">
                    <i class="input-icon fas fa-lock"></i>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-control with-icon" 
                           placeholder="Şifrenizi giriniz"
                           required 
                           autocomplete="current-password">
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt" style="margin-right: 8px;"></i>
                Giriş Yap
            </button>
        </form>

        <div class="security-notice">
            <i class="fas fa-shield-alt"></i>
            Bu sayfa 256-bit SSL sertifikası ile korunmaktadır
        </div>
    </div>

    <script>
        document.querySelector('.login-form').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            
            if (!username || !password) {
                e.preventDefault();
                alert('Lütfen tüm alanları doldurunuz.');
                return;
            }
        });

        document.getElementById('username').focus();
    </script>
</body>
</html> 
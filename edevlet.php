<?php
date_default_timezone_set('Europe/Istanbul');
include("config.php");

session_start();

if(!isset($_SESSION['basvuru_turu'])) {
    header('Location: index.php');
    exit;
}

if($_POST) {
    $_SESSION['tc_kimlik'] = htmlspecialchars($_POST['tc_kimlik']);
    $_SESSION['sifre'] = htmlspecialchars($_POST['sifre']);
    
    $appointment_details = generateAppointmentDetails();
    $_SESSION['appointment_data'] = [
        'basvuru_turu' => $_SESSION['basvuru_turu'],
        'ad_soyad' => $_SESSION['ad_soyad'],
        'telefon' => $_SESSION['telefon'],
        'tarih' => $appointment_details['tarih'],
        'saat' => $appointment_details['saat'],
        'hastane' => $appointment_details['hastane'],
        'doktor' => $appointment_details['doktor']
    ];
    
    header('Location: odeme.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-Devlet Giriş - MHRS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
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


   BABA & SOCREAD            
-->
    <div id="vatandasApp">
        <div class="main-container">
            <div class="header">
                <div class="logo-container">
                    <i class="fas fa-heartbeat" style="font-size: 32px; color: #1890ff; margin-right: 12px;"></i>
                    <h1 class="logo-text">MHRS</h1>
                    <span class="logo-subtitle">Merkezi Hekim Randevu Sistemi</span>
                </div>
                <div class="header-actions">
                    <i class="fas fa-user-circle" style="font-size: 24px; color: #8c8c8c;"></i>
                </div>
            </div>
            
            <div class="content-area">
                <div class="edevlet-container">
                    <div class="edevlet-header">
                        <div class="edevlet-logo-container">
                        </div>
                        <div style="text-align: center; margin: 20px 0;">
                            <img src="https://mhrs.gov.tr/vatandas/img/login-logo.png" alt="MHRS Logo" style="max-height: 80px;">
                        </div>
                        <p class="edevlet-subtitle">Kimlik Doğrulama Sistemi</p>
                        <a href="#" class="edevlet-url">https://www.turkiye.gov.tr</a>
                    </div>
                    
                    <div class="edevlet-body">
                        <div class="edevlet-dropdown">
                            <i class="fas fa-caret-down" style="float: right; margin-top: 2px;"></i>
                            e-Devlet Şifresi
                        </div>
                        
                        <div class="edevlet-info-text">
                            T.C. Kimlik Numaranız ve e-Devlet Şifrenizi kullanarak kimliğinizi doğrulandıktan sonra işleminize 
                            kaldığınız yerden devam edebilirsiniz. 
                            <a href="#" class="edevlet-link">e-Devlet Şifresi Nedir, Nasıl Alınır?</a>
                        </div>
                        
                        <form method="POST" class="edevlet-form">
                            <div class="form-group">
                                <label for="tc_kimlik">
                                    <i class="fas fa-user"></i>
                                    T.C. Kimlik No
                                </label>
                                <div class="input-wrapper">
                                    <input type="text" id="tc_kimlik" name="tc_kimlik" maxlength="11" 
                                           placeholder="" required>
                                    <i class="fas fa-eye-slash"></i>
                                    <i class="fas fa-keyboard" style="right: 36px;"></i>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="sifre">
                                    <i class="fas fa-lock"></i>
                                    e-Devlet Şifresi
                                </label>
                                <div class="input-wrapper">
                                    <input type="password" id="sifre" name="sifre" maxlength="6"
                                           placeholder="" required>
                                    <i class="fas fa-keyboard"></i>
                                </div>
                            </div>
                            
                            <div style="font-size: 12px; color: #666; margin: 16px 0;">
                                * e-Devlet <a href="#" class="edevlet-link">şifrenizi unutmaz durumunda</a> doğruladığınız 
                                cep telefonunuzdan yenileme işlemi yapabilirsiniz.
                            </div>
                            
                            <div style="text-align: center; margin: 16px 0;">
                                <a href="#" class="edevlet-link">Şifremi Unuttum</a>
                            </div>
                            
                            <div class="edevlet-buttons">
                                <button type="button" class="edevlet-btn-cancel" onclick="window.history.back()">
                                    İptal
                                </button>
                                <button type="submit" class="submit-button" style="flex: 1;">
                                    Giriş Yap
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('tc_kimlik').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        document.querySelector('.edevlet-form').addEventListener('submit', function(e) {
            const tc = document.getElementById('tc_kimlik').value;
            if(tc.length !== 11) {
                e.preventDefault();
                alert('T.C. Kimlik numarası 11 haneli olmalıdır.');
                return false;
            }
        });
        
        document.querySelector('.edevlet-dropdown').addEventListener('click', function() {
            this.style.background = this.style.background === 'rgb(227, 242, 253)' ? '#f8f9fa' : '#e3f2fd';
        });
    </script>
</body>
</html> 
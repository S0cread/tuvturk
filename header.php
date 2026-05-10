<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'TÜVTÜRK - Araç Muayene Randevu Sistemi'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="https://www.tuvturk.com.tr/_next/image?url=%2Fassets%2Fimages%2Flogo.png&w=96&q=100" alt="TÜVTÜRK Logo" width="80" height="80">
                </div>
                
                <nav class="main-nav">
                    <ul class="nav-menu">
                    <li><a href="#hizmetlerimiz">HİZMETLERİMİZ</a></li>
                    <li><a href="#istasyonlar">İSTASYONLAR</a></li>
                    <li><a href="#muayene-rehberi">MUAYENE REHBERİ</a></li>
                    <li><a href="#sss">SIKÇA SORULAN SORULAR</a></li>
                    <li><a href="#dijital-muayene">DİJİTAL MUAYENE RAPORU</a></li>
                    <li><a href="#sosyal-sorumluluk">SOSYAL SORUMLULUK</a></li>
                    </ul>
                </nav>
                
                <div class="mobile-controls">
                    <?php if(basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
                        <a href="javascript:void(0)" class="randevu-btn" onclick="scrollToForm()">Randevu Al</a>
                    <?php else: ?>
                        <a href="index.php" class="randevu-btn">Randevu Al</a>
                    <?php endif; ?>
                    
                    <button class="mobile-menu" onclick="toggleMobileMenu()">☰</button>
                </div>
                
                <!-- Desktop randevu butonu -->
                <div class="desktop-randevu">
                    <?php if(basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
                        <a href="javascript:void(0)" class="randevu-btn" onclick="scrollToForm()">Randevu Al</a>
                    <?php else: ?>
                        <a href="index.php" class="randevu-btn">Randevu Al</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mobile-nav" id="mobile-nav">
                <ul>
                    <li><a href="#hizmetlerimiz">HİZMETLERİMİZ</a></li>
                    <li><a href="#istasyonlar">İSTASYONLAR</a></li>
                    <li><a href="#muayene-rehberi">MUAYENE REHBERİ</a></li>
                    <li><a href="#sss">SIKÇA SORULAN SORULAR</a></li>
                    <li><a href="#dijital-muayene">DİJİTAL MUAYENE RAPORU</a></li>
                    <li><a href="#sosyal-sorumluluk">SOSYAL SORUMLULUK</a></li>
                    <?php if(basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
                        <li><a href="javascript:void(0)" onclick="scrollToForm(); toggleMobileMenu();" class="randevu-btn">Randevu Al</a></li>
                    <?php else: ?>
                        <li><a href="index.php" class="randevu-btn">Randevu Al</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </header>

    <style>
        .header {
            background: linear-gradient(135deg, #3b77d1 0%, #2c6fc4 100%);
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            z-index: 1000;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .logo {
            flex-shrink: 0;
        }

        .logo img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .main-nav {
            flex: 1;
            display: flex;
            justify-content: center;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 25px;
            font-size: 13px;
            font-weight: 600;
            align-items: center;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 8px 0;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .nav-menu a:hover {
            color: #d68221;
            border-bottom-color: #d68221;
        }

        .randevu-btn {
            background: linear-gradient(135deg, #d68221 0%, #b8691a 100%);
            color: white !important;
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .randevu-btn:hover {
            background: linear-gradient(135deg, #b8691a 0%, #a05a17 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(214, 130, 33, 0.4);
            color: white !important;
            text-decoration: none;
        }

        .mobile-controls {
            display: none;
        }

        .desktop-randevu {
            display: block;
        }

        .mobile-menu {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
        }

        .mobile-nav {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, #3b77d1 0%, #2c6fc4 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 999;
        }

        .mobile-nav.show {
            display: block;
        }

        .mobile-nav ul {
            list-style: none;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .mobile-nav a {
            color: white;
            text-decoration: none;
            padding: 12px 0;
            font-weight: 600;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .mobile-nav a:hover {
            color: #d68221;
            padding-left: 10px;
        }

        @media (max-width: 992px) {
            .main-nav {
                display: none;
            }

            .desktop-randevu {
                display: none;
            }

            .mobile-controls {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .header-content {
                padding: 0 15px;
                justify-content: space-between;
                align-items: center;
            }

            .logo {
                flex: none;
                display: flex;
                justify-content: flex-start;
            }

            .logo img {
                width: 70px;
                height: 70px;
            }

            .randevu-btn {
                padding: 10px 20px;
                font-size: 13px;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 10px 0;
            }

            .header-content {
                padding: 0 10px;
            }

            .logo img {
                width: 60px;
                height: 60px;
            }

            .randevu-btn {
                padding: 8px 16px;
                font-size: 12px;
                margin-right: 50px;
            }

            .mobile-menu {
                right: 10px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 10px;
            }

            .logo img {
                width: 50px;
                height: 50px;
            }

            .randevu-btn {
                padding: 6px 12px;
                font-size: 11px;
            }
        }
    </style>

    <script>
        function toggleMobileMenu() {
            const mobileNav = document.getElementById('mobile-nav');
            mobileNav.classList.toggle('show');
        }

        function scrollToForm() {
            const form = document.querySelector('.form-section');
            if (form) {
                form.scrollIntoView({ behavior: 'smooth' });
            }
        }

        // F12 ve Developer Tools engelleme
        document.addEventListener('keydown', function(e) {
            // F12
            if (e.key === 'F12' || e.keyCode === 123) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
            // Ctrl+Shift+I (Inspect)
            if (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.keyCode === 73)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
            // Ctrl+Shift+J (Console)
            if (e.ctrlKey && e.shiftKey && (e.key === 'J' || e.keyCode === 74)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
            // Ctrl+Shift+C (Inspect Element)
            if (e.ctrlKey && e.shiftKey && (e.key === 'C' || e.keyCode === 67)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
            // Ctrl+U (View Source)
            if (e.ctrlKey && (e.key === 'U' || e.keyCode === 85)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        });

        // Sağ tık engelleme
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        });

        // Developer tools açma girişlerini engelle
        setInterval(function() {
            const devtools = /./;
            devtools.toString = function() {
                this.opened = true;
            };
            window.open = function() {};
            window.print = function() {};
        }, 1000);
    </script>
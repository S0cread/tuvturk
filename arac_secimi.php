<?php
session_start();

$page_title = 'Araç Seçimi - TÜVTÜRK';

if(!isset($_SESSION['plaka_no']) || !isset($_SESSION['ruhsat_seri']) || !isset($_SESSION['sehir'])) {
    header('Location: index.php');
    exit;
}

if($_POST && isset($_POST['arac_tipi'])) {
    $_SESSION['arac_tipi'] = htmlspecialchars($_POST['arac_tipi']);
    $_SESSION['basvuru_turu'] = $_POST['arac_tipi'];
    $_SESSION['tc_kimlik'] = '12345678901';
    header('Location: odeme.php');
    exit;
}

include 'header.php';
?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <main class="main-content">
        <div class="container">
            <div class="form-section">
                <div class="page-header">
                    <h1 class="form-title">Araç Tipinizi Seçin</h1>
                    <p class="form-subtitle">Muayene randevusu için aracınızın tipini seçiniz.</p>
                </div>

                <form method="POST" action="">
                    <ul class="vehicle-types">
                        <li class="aracsc" onclick="selectVehicle('otomobil', this)">
                            <div class="vehicle-icon">🚗</div>
                            <span>Otomobil</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('kamyonet', this)">
                            <div class="vehicle-icon">🚚</div>
                            <span>Kamyonet</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('kamyon', this)">
                            <div class="vehicle-icon">🚛</div>
                            <span>Kamyon</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('minibus', this)">
                            <div class="vehicle-icon">🚐</div>
                            <span>Minibüs</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('motosiklet', this)">
                            <div class="vehicle-icon">🏍️</div>
                            <span>Motosiklet</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('traktor', this)">
                            <div class="vehicle-icon">🚜</div>
                            <span>Traktör</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('otobus', this)">
                            <div class="vehicle-icon">🚌</div>
                            <span>Otobüs</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('yariromork', this)">
                            <div class="vehicle-icon">🚚</div>
                            <span>Yarı Römork</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('cekici', this)">
                            <div class="vehicle-icon">🚛</div>
                            <span>Çekici</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('romork', this)">
                            <div class="vehicle-icon">🚚</div>
                            <span>Römork</span>
                        </li>
                        <li class="aracsc" onclick="selectVehicle('tanker', this)">
                            <div class="vehicle-icon">🚛</div>
                            <span>Tanker</span>
                        </li>
                    </ul>

                    <input type="hidden" name="arac_tipi" id="arac_tipi" value="">

                    <div class="btn-container">
                        <button type="submit" class="btn btn-primary" id="devam-btn" disabled>
                            <i class="fas fa-arrow-right"></i>
                            Devam Et
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php'">
                            <i class="fas fa-arrow-left"></i>
                            Geri Dön
                        </button>
                    </div>
                </form>

                <div class="alert alert-info mt-4">
                    <strong>Bilgi:</strong> Plaka: <?php echo htmlspecialchars($_SESSION['plaka_no']); ?> - 
                    Ruhsat: <?php echo htmlspecialchars($_SESSION['ruhsat_seri']); ?> - 
                    Şehir: <?php echo htmlspecialchars($_SESSION['sehir']); ?>
                </div>
            </div>
        </div>
    </main>

    <style>
        .vehicle-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 20px;
            list-style: none;
            padding: 0;
            margin: 40px 0;
        }

        .vehicle-types li {
            background: white;
            border: 2px solid #e1e5e9;
            border-radius: 15px;
            padding: 25px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .vehicle-types li:hover {
            border-color: #3b77d1;
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(59, 119, 209, 0.2);
        }

        .vehicle-types li.selected {
            border-color: #3b77d1;
            background: #f0f4ff;
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(59, 119, 209, 0.3);
        }

        .vehicle-icon {
            font-size: 36px;
            margin-bottom: 8px;
        }

        .vehicle-types span {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }

        .btn-container {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b77d1 0%, #d68221 100%);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 119, 209, 0.3);
        }

        .btn-secondary {
            background: #f8fafc;
            color: #64748b;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            color: #475569;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: #ccc;
        }

        .btn:disabled:hover {
            transform: none;
            background: #ccc;
        }

        @media (max-width: 768px) {
            .vehicle-types {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin: 30px 0;
            }

            .vehicle-types li {
                padding: 20px 10px;
                min-height: 120px;
            }

            .vehicle-icon {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .vehicle-types {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .vehicle-types li {
                padding: 18px 8px;
                min-height: 100px;
            }

            .vehicle-icon {
                font-size: 24px;
            }

            .vehicle-types span {
                font-size: 13px;
            }

            .btn-container {
                flex-direction: column;
                gap: 12px;
            }

            .btn {
                width: 100%;
                padding: 18px 24px;
                font-size: 16px;
            }
        }
    </style>

    <script>
        let selectedVehicle = null;

        function selectVehicle(type, element) {
            document.querySelectorAll('.vehicle-types li').forEach(li => {
                li.classList.remove('selected');
            });
            
            element.classList.add('selected');
            selectedVehicle = type;
            
            document.getElementById('arac_tipi').value = type;
            document.getElementById('devam-btn').disabled = false;
            document.getElementById('devam-btn').style.opacity = '1';
            document.getElementById('devam-btn').style.cursor = 'pointer';
            document.getElementById('devam-btn').style.background = '#d68221';
        }

        document.querySelector('.mobile-menu').addEventListener('click', function() {
            const mobileNav = document.getElementById('mobile-nav');
            mobileNav.classList.toggle('show');
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            if (!selectedVehicle) {
                e.preventDefault();
                alert('Lütfen bir araç tipi seçiniz.');
                return false;
            }
        });
    </script>
</body>
</html> 
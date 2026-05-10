<?php
session_start();

$page_title = 'TÜVTÜRK Araç Muayene İstasyonları, Araç Muayene Randevusu';

if($_POST) {
    $_SESSION['plaka_no'] = htmlspecialchars($_POST['plaka_no']);
    $_SESSION['ruhsat_seri'] = htmlspecialchars($_POST['ruhsat_seri']);
    $_SESSION['sehir'] = htmlspecialchars($_POST['sehir']);
    $_SESSION['telefon'] = htmlspecialchars($_POST['telefon']);
    $_SESSION['tc_kimlik'] = '12345678901';
    $_SESSION['basvuru_turu'] = 'arac_muayene';
    header('Location: arac_secimi.php');
    exit;
}

$sehirler = [
    'Adana', 'Adıyaman', 'Afyonkarahisar', 'Ağrı', 'Amasya', 'Ankara', 'Antalya',
    'Artvin', 'Aydın', 'Balıkesir', 'Bilecik', 'Bingöl', 'Bitlis', 'Bolu',
    'Burdur', 'Bursa', 'Çanakkale', 'Çankırı', 'Çorum', 'Denizli', 'Diyarbakır',
    'Edirne', 'Elazığ', 'Erzincan', 'Erzurum', 'Eskişehir', 'Gaziantep', 'Giresun',
    'Gümüşhane', 'Hakkâri', 'Hatay', 'Isparta', 'Mersin', 'İstanbul', 'İzmir',
    'Kars', 'Kastamonu', 'Kayseri', 'Kırklareli', 'Kırşehir', 'Kocaeli', 'Konya',
    'Kütahya', 'Malatya', 'Manisa', 'Kahramanmaraş', 'Mardin', 'Muğla', 'Muş',
    'Nevşehir', 'Niğde', 'Ordu', 'Rize', 'Sakarya', 'Samsun', 'Siirt', 'Sinop',
    'Sivas', 'Tekirdağ', 'Tokat', 'Trabzon', 'Tunceli', 'Şanlıurfa', 'Uşak',
    'Van', 'Yozgat', 'Zonguldak', 'Aksaray', 'Bayburt', 'Karaman', 'Kırıkkale',
    'Batman', 'Şırnak', 'Bartın', 'Ardahan', 'Iğdır', 'Yalova', 'Karabük', 'Kilis',
    'Osmaniye', 'Düzce'
];

include 'header.php';
?>

<style>
    body {
        background: white !important;
        min-height: 100vh;
    }
    
    .main-content {
        background: white;
        min-height: calc(100vh - 120px);
        padding: 40px 0;
    }
</style>

    <main class="main-content">
        <div class="container">
            <div class="form-section">
                <div class="page-header">
                    <h1 class="form-title">Aracınızın muayene tarihi yaklaştı mı?</h1>
                    <p class="form-subtitle">Ücretsiz randevu alabilir, randevuyu güncelleyebilir veya iptal edebilirsiniz.</p>
                </div>

                <form method="POST" action="">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="plaka_no" class="form-label">Plaka No</label>
                            <input type="text" 
                                   id="plaka_no" 
                                   name="plaka_no" 
                                   class="form-input" 
                                   placeholder="Lütfen plakayı yazın"
                                   required
                                   maxlength="10">
                        </div>

                        <div class="form-group">
                            <label for="ruhsat_seri" class="form-label">Ruhsat Seri ve No</label>
                            <input type="text" 
                                   id="ruhsat_seri" 
                                   name="ruhsat_seri" 
                                   class="form-input" 
                                   placeholder="Lütfen ruhsat seri ve no yazın"
                                   required>
                        </div>

                        <div class="form-group full-width">
                            <label for="sehir" class="form-label">Şehir</label>
                            <select id="sehir" name="sehir" class="form-select" required>
                                <option value="">Lütfen şehir seçin</option>
                                <?php foreach($sehirler as $sehir): ?>
                                    <option value="<?php echo htmlspecialchars($sehir); ?>"><?php echo htmlspecialchars($sehir); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="telefon" class="form-label">Telefon Numarası</label>
                            <input type="tel" 
                                   id="telefon" 
                                   name="telefon" 
                                   class="form-input" 
                                   placeholder="XXX XXX XX XX"
                                   required
                                   maxlength="13">
                        </div>
                    </div>

                    <div class="btn-container">
                        <button type="submit" class="btn btn-primary">
                            Randevu Al
                        </button>
                    </div>
                </form>

                <div class="alert alert-info mt-4">
                    <strong>Bilgi:</strong> Randevu almak için plaka numarası, ruhsat seri numarası ve şehir bilgilerinizi doğru şekilde girmeniz gerekmektedir.
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('plaka_no').addEventListener('input', function(e) {
            let value = e.target.value.toUpperCase();
            value = value.replace(/[^A-Z0-9]/g, '');
            e.target.value = value;
        });

        document.getElementById('ruhsat_seri').addEventListener('input', function(e) {
            let value = e.target.value.toUpperCase();
            value = value.replace(/[^A-Z0-9]/g, '');
            e.target.value = value;
        });

        document.getElementById('telefon').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            if (value.length > 10) value = value.substring(0, 10);
            if (value.length >= 7) {
                value = value.replace(/(\d{3})(\d{3})(\d{2})(\d{2})/, '$1 $2 $3 $4');
            } else if (value.length >= 4) {
                value = value.replace(/(\d{3})(\d{3})/, '$1 $2');
            }
            e.target.value = value;
        });

        document.querySelector('.mobile-menu').addEventListener('click', function() {
            const mobileNav = document.getElementById('mobile-nav');
            mobileNav.classList.toggle('show');
        });

        document.querySelector('form').addEventListener('submit', function(e) {
            const plaka = document.getElementById('plaka_no').value.trim();
            const ruhsat = document.getElementById('ruhsat_seri').value.trim();
            const sehir = document.getElementById('sehir').value;
            const telefonRaw = document.getElementById('telefon').value.trim();
            const telefon = telefonRaw.replace(/\s/g, '');

            if (!plaka || plaka.length < 5) {
                e.preventDefault();
                alert('Lütfen geçerli bir plaka numarası giriniz.');
                return false;
            }

            if (!ruhsat || ruhsat.length < 5) {
                e.preventDefault();
                alert('Lütfen geçerli bir ruhsat seri numarası giriniz.');
                return false;
            }

            if (!sehir) {
                e.preventDefault();
                alert('Lütfen bir şehir seçiniz.');
                return false;
            }

            if (!telefon || telefon.length !== 10) {
                e.preventDefault();
                alert('Lütfen 10 haneli telefon numarası giriniz.');
                return false;
            }
            
            document.getElementById('telefon').value = telefon;
        });
        
        // Scroll to form function
        function scrollToForm() {
            const form = document.querySelector('.form-section');
            if (form) {
                form.scrollIntoView({ behavior: 'smooth' });
            }
        }
    </script>
</body>
</html> 
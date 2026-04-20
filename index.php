<?php
session_start();

// 1. GÜVENLİK KONTROLÜ
if (!isset($_SESSION['oturum'])) {
    header("Location: login.php");
    exit;
}

// 2. BAĞLANTI
include 'baglanti.php';

// --- 3. ADIM: AKILLI TARİH AYARLARI ---
$suan_yil = isset($_GET['yil']) ? $_GET['yil'] : date('Y');
$suan_ay  = isset($_GET['ay']) ? $_GET['ay'] : date('m');

$gun_sayisi = cal_days_in_month(CAL_GREGORIAN, $suan_ay, $suan_yil);

$aylar = [
    '01' => 'Ocak', '02' => 'Şubat', '03' => 'Mart', '04' => 'Nisan',
    '05' => 'Mayıs', '06' => 'Haziran', '07' => 'Temmuz', '08' => 'Ağustos',
    '09' => 'Eylül', '10' => 'Ekim', '11' => 'Kasım', '12' => 'Aralık'
];
$ay_adi = $aylar[sprintf('%02d', $suan_ay)];

$prev_ay = ($suan_ay == 1) ? 12 : $suan_ay - 1;
$prev_yil = ($suan_ay == 1) ? $suan_yil - 1 : $suan_yil;
$next_ay = ($suan_ay == 12) ? 1 : $suan_ay + 1;
$next_yil = ($suan_ay == 12) ? $suan_yil + 1 : $suan_yil;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kişisel Ajanda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); font-family: 'Segoe UI', sans-serif; padding-top: 30px; }
        .main-card { border: none; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: white; padding: 30px; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
        .day-box { aspect-ratio: 1; border-radius: 12px; border: 2px solid #f1f3f5; display: flex; align-items: center; justify-content: center; cursor: pointer; background: white; transition: 0.2s; font-weight: 700; color: #adb5bd; }
        .day-box:hover { background-color: #e7f1ff; color: #0d6efd; transform: translateY(-2px); }
        .day-box.active { background: #0d6efd; color: white; border-color: #0d6efd; box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3); }
        .nav-bar { background: #f8f9fa; padding: 10px; border-radius: 15px; margin-bottom: 20px; }
    </style>
</head>
<body>

   <nav class="navbar shadow-sm mb-4" style="background: #ffffff; border-bottom: 2px solid #f1f3f5;">
    <div class="container-fluid px-4 py-2">
        <div class="d-flex align-items-center">
            <div style="background: #0d6efd; color: white; width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; box-shadow: 0 4px 10px rgba(13, 110, 253, 0.2);">
                <i class="bi bi-person-fill"></i>
            </div>
            <div class="ms-3">
                <p class="mb-0 text-muted small" style="line-height: 1.2;">Hoş geldin,</p>
                <h5 class="mb-0 fw-bold" style="color: #0d6efd; letter-spacing: 0.5px;">
                    <?php 
    $isim = $_SESSION['kullanici_ad'];
    // Manuel olarak küçük i'leri büyük İ'ye çeviriyoruz
    $isim = str_replace('i', 'İ', $isim);
    // Hepsini büyük harf yapıyoruz
    echo strtoupper($isim);
?>
                </h5>
            </div>
        </div>

        <a href="cikis.php" class="btn shadow-sm px-4 text-white fw-bold" 
           style="background-color: #0d6efd; border-radius: 10px; border: none; transition: 0.3s;">
            <i class="bi bi-power me-2"></i> Güvenli Çıkış
        </a>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="main-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-4" 
     style="background: #f8fbff; border: 1px solid #e1e9ff;">
    
    <a href="?ay=<?php echo $prev_ay; ?>&yil=<?php echo $prev_yil; ?>" 
       class="btn btn-white border shadow-sm rounded-circle d-flex align-items-center justify-content-center" 
       style="width: 40px; height: 40px; color: #0d6efd;">
        <i class="bi bi-chevron-left"></i>
    </a>

    <h4 class="mb-0 fw-bold" style="color: #0d6efd; letter-spacing: 1px;">
        <?php echo $ay_adi . " " . $suan_yil; ?>
    </h4>

    <a href="?ay=<?php echo $next_ay; ?>&yil=<?php echo $next_yil; ?>" 
       class="btn btn-white border shadow-sm rounded-circle d-flex align-items-center justify-content-center" 
       style="width: 40px; height: 40px; color: #0d6efd;">
        <i class="bi bi-chevron-right"></i>
    </a>
</div>

                <div class="calendar-grid mb-4">
                    <?php 
                    for($i=1; $i<=$gun_sayisi; $i++): 
                        $tarih_format = $suan_yil . "-" . sprintf('%02d', $suan_ay) . "-" . sprintf('%02d', $i);
                        $sorgu = $db->prepare("SELECT COUNT(*) FROM gorevler WHERE tarih = :tarih");
                        $sorgu->execute(['tarih' => $tarih_format]);
                        $not_sayisi = $sorgu->fetchColumn();
                        $active_class = ($i == date('d') && $suan_ay == date('m')) ? 'active' : '';
                    ?>
                        <div class="day-box <?php echo $active_class; ?>" id="day-<?php echo $i; ?>" 
                             onclick="fetchTasks('<?php echo $tarih_format; ?>', <?php echo $i; ?>)"
                             style="position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <span><?php echo $i; ?></span>
                            <?php if ($not_sayisi > 0): ?>
                                <div style="width: 5px; height: 5px; background-color: #0d6efd; border-radius: 50%; margin-top: 2px;"></div>
                            <?php endif; ?>
                        </div>
                    <?php endfor; ?>
                </div>

                
            </div>
        </div>

        <div class="col-lg-7">
            <div class="main-card shadow-sm" id="task-list-area" style="min-height:  400px;">
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-cursor-fill display-5"></i>
                    <p class="mt-3">Görüntülemek için takvimden bir güne tıklayın.</p>
                </div>
            </div>
            <hr class="my-4">

                <h6 class="fw-bold mb-3 text-secondary">Hızlı Görev Ekle</h6>
<form action="islem.php" method="POST" class="row g-2">
    <div class="col-7">
        <input type="text" name="baslik" class="form-control form-control-sm" placeholder="Ne yapacaksın?" required>
    </div>
    
    <div class="col-5">
        <input type="date" name="tarih" id="gorev-tarihi" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>" required>
    </div>

    <div class="col-12 mt-2">
        <button type="submit" name="gorev_ekle" class="btn btn-primary w-100 btn-sm fw-bold">Listeye Ekle</button>
    </div>
</form>
        </div>
    </div> 
    </div> 
 <script>
// 1. Takvime tıklandığında görevleri getiren fonksiyon
function fetchTasks(tarih, gunNo) {
    // Aktif gün görselini değiştir
    document.querySelectorAll('.day-box').forEach(el => el.classList.remove('active'));
    let selectedDay = document.getElementById('day-' + gunNo);
    if(selectedDay) selectedDay.classList.add('active');
    
    // Gizli tarih inputunu güncelle
    let tInput = document.getElementById('gorev-tarihi');
    if(tInput) tInput.value = tarih;
    
    // Yükleniyor simgesi göster
    const listArea = document.getElementById('task-list-area');
    if(listArea) {
        listArea.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>';
        
        // Verileri çek
        fetch('islem.php?tarih=' + tarih)
            .then(response => response.text())
            .then(data => { 
                listArea.innerHTML = data; 
            })
            .catch(err => {
                console.error("Hata:", err);
                listArea.innerHTML = "Veri yüklenirken hata oluştu!";
            });
    }
}

function duzenleModu(element, id) {
    let pEtiketi = element.querySelector('.card-text');
    if(!pEtiketi) return;
    let mevcutMetin = pEtiketi.innerText;
    
    // BURADAKİ TIRNAK İŞARETİNE DİKKAT: ` (Backtick)
    element.innerHTML = `
        <div class="card-body p-4">
            <form onsubmit="ajaxGuncelle(event, this, ${id})">
                <textarea name="guncel_baslik" class="form-control mb-2" rows="3">${mevcutMetin}</textarea>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary">Kaydet</button>
                    <button type="button" onclick="location.reload()" class="btn btn-sm btn-secondary">İptal</button>
                </div>
            </form>
        </div>
    `;
    element.onclick = null;
}
     
    // Veriyi arka planda  gönderen sihirli fonksiyon (AJAX)

function ajaxGuncelle(e, form, id) {
    e.preventDefault();
    
    const yeniBaslik = form.guncel_baslik.value;
    const formData = new FormData();
    formData.append('ajax_id', id);
    formData.append('ajax_baslik', yeniBaslik);

    fetch('islem.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        const kart = form.closest('.card');
        kart.innerHTML = `
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="card-title fw-bold m-0 text-primary">
                        <i class="bi bi-pin-fill me-1"></i> Ajanda Notu
                    </h6>
                </div>
                <p class="card-text" style="color: #0d47a1; font-size: 1.05rem; font-weight: 500;">${yeniBaslik}</p>
            </div>
        `;
        kart.onclick = function() { duzenleModu(this, id); };
    });
}
</script>
</body>
</html>
<
<?php
include 'baglanti.php';
if (isset($_POST['not_guncelle'])) {
    $id = $_POST['id'];
    $baslik = $_POST['guncel_baslik'];

    $sorgu = $db->prepare("UPDATE gorevler SET baslik = ? WHERE id = ?");
    $guncelle = $sorgu->execute([$baslik, $id]);

    if ($guncelle) {
        header("Location: index.php?durum=ok");
    }
    exit;
}

// --- 1. KISIM: YENİ GÖREV EKLEME ---
if (isset($_POST['gorev_ekle'])) {
    $baslik = $_POST['baslik'];
    $tarih  = $_POST['tarih'];

    $ekle = $db->prepare("INSERT INTO gorevler (baslik, tarih) VALUES (:baslik, :tarih)");
    $sonuc = $ekle->execute(['baslik' => $baslik, 'tarih' => $tarih]);

    if ($sonuc) {
        header("Location: index.php?durum=ok");
        exit;
    }
}

// --- 2. KISIM: GÖREVLERİ BEBEK MAVİSİ KARTLARLA GETİRME ---
if (isset($_GET['tarih'])) {
    $tarih = $_GET['tarih'];
    $sorgu = $db->prepare("SELECT * FROM gorevler WHERE tarih = :tarih");
    $sorgu->execute(['tarih' => $tarih]);
    $gorevler = $sorgu->fetchAll(PDO::FETCH_ASSOC);

    echo "<h5 class='fw-bold mb-4 text-dark border-bottom pb-2'><i class='bi bi-bookmark-star text-primary me-2'></i> Günlük Notlarım</h5>";

    if ($gorevler) {
        echo "<div class='row g-3'>"; 
        foreach ($gorevler as $g) {
            echo "
            <div class='col-md-6'>
              <div class='card shadow-sm border-0 h-100' 
                   onclick='duzenleModu(this, " . $g['id'] . ")' 
                   style='background-color: #e3f2fd; border-left: 5px solid #2196f3 !important; border-radius: 15px; cursor: pointer;'>
                    <div class='card-body p-4'>
                        <div class='d-flex justify-content-between align-items-start mb-2'>
                            <h6 class='card-title fw-bold m-0 text-primary'>
                                <i class='bi bi-pin-fill me-1'></i> Ajanda Notu
                            </h6>
                            <small class='text-muted'>".date('H:i', strtotime($tarih))."</small>
                        </div>
                        <p class='card-text' style='color: #0d47a1; font-size: 1.05rem; font-weight: 500;'>
                            " . htmlspecialchars($g['baslik']) . "
                        </p>
                    </div>
                </div>
            </div>";
        }
        echo "</div>";
    } else {
        echo "<div class='alert alert-light text-center py-5' style='border: 2px dashed #dee2e6; border-radius: 15px;'>
                <i class='bi bi-pencil-square display-5 text-muted'></i>
                <p class='mt-3 text-secondary text-center'>Bu güne ait bir not bulunamadı.</p>
              </div>";
    }
}
?>
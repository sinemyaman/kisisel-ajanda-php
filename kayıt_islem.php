<?php
include 'baglanti.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad = isset($_POST['kullanici_ad']) ? trim($_POST['kullanici_ad']) : null;
    $sifre = isset($_POST['sifre']) ? trim($_POST['sifre']) : null;

    if (!empty($ad) && !empty($sifre)) {
        try {
            // 1. ADIM: Bu kullanıcı adı zaten var mı diye kontrol et
            $kontrol = $db->prepare("SELECT * FROM kullanicilar WHERE kullanici_ad = ?");
            $kontrol->execute([$ad]);
            
            if ($kontrol->rowCount() > 0) {
                // Eğer 0'dan büyükse, bu isimde biri vardır!
                echo "<script>alert('Bu kullanıcı adı zaten alınmış! Lütfen başka bir isim deneyin.'); window.history.back();</script>";
            } else {
                // 2. ADIM: Yoksa kaydı gerçekleştir
                $sorgu = $db->prepare("INSERT INTO kullanicilar (kullanici_ad, sifre) VALUES (?, ?)");
                $ekle = $sorgu->execute([$ad, $sifre]);

                if ($ekle) {
                    echo "<script>alert('Harika! Kaydın başarıyla oluşturuldu.'); window.location.href='login.php';</script>";
                }
            }
        } catch (PDOException $e) {
            echo "Veritabanı Hatası: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('Lütfen tüm alanları doldurun!'); window.history.back();</script>";
    }
}
?>

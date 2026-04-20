<?php
session_start();
include 'baglanti.php'; // Veritabanı bağlantı dosyanın adını kontrol et (db.php ise öyle yaz)

if(isset($_POST['giris_yap'])){
    $ad = $_POST['kullanici_ad'];
    $sifre = $_POST['sifre'];

    $sorgu = $db->prepare("SELECT * FROM kullanicilar WHERE kullanici_ad = ? AND sifre = ?");
    $sorgu->execute([$ad, $sifre]);
    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if($kullanici){
        $_SESSION['oturum'] = true;
        $_SESSION['kullanici_id'] = $kullanici['id'];
        $_SESSION['kullanici_ad'] = $kullanici['kullanici_ad'];
        
        header("Location: index.php"); 
        exit;
    } else {
        header("Location: login.php?hata=1");
        exit;
    }
}
?>
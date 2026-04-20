<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=ajanda_db;charset=utf8", "root", "");
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>
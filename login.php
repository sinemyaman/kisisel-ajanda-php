
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ajanda - Giriş Yap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { border-radius: 15px; width: 100%; max-width: 400px; background: white; padding: 20px; }
    </style>
</head>
<body>

<div class="card login-card shadow-sm">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Hoş Geldiniz</h3>
        <p class="text-muted small">Lütfen bilgilerinizi girerek erişin.</p>
    </div>
<div class="text-center mt-3">
    <p class="small text-muted">Hesabın yok mu? <a href="kayit.php" class="text-primary fw-bold text-decoration-none">Hemen Kayıt Ol</a></p>
</div>
    <?php if(isset($_GET['hata'])): ?>
        <div class="alert alert-danger py-2 small text-center">
            Kullanıcı adı veya şifre hatalı!
        </div>
    <?php endif; ?>

    <form action="kontrol.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Kullanıcı Adı</label>
            <input type="text" name="kullanici_ad" class="form-control" placeholder="Örn: sinem" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Şifre</label>
            <input type="password" name="sifre" class="form-control" placeholder="••••••" required>
        </div>
        <div class="d-grid">
            <button type="submit" name="giris_yap" class="btn btn-primary fw-bold">Giriş yap</button>
        </div>
    </form>
</div>

</body>
</html>

<html lang="tr">
    <head>
        <meta charset="UTF-8">
        <title>Kayıt ol - kişisel Ajanda </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background-color: #f8f9fa; }
            .register-card { width: 400px; border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
            .btn-primary { background-color: #0d6efd; border: none; padding: 12px; border-radius: 10px; font-weight: 600;}
        </style>
    </head>
</body class="d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card reighster-card p-4">
        <h2 class="text-center  fw-bold mb-2">Kayıt ol</h2>
        <p class="text-center text-muted small mb-4">Yeni bir hesapnoluşturarak ajandayı kullanmaya başla.</p>
      
        <form action="kayıt_islem.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Kullanıcı_adı"</label>
                <input type="text" name="kullanici_ad" class="form-control" placeholder="Kullanıcı adını seç" required style="background-color: #eff6ff;">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Şifre</label>
                <input type="password" name="sifre" class="form-control" placeholder="Güçlü bir şifre belirle" required style="background-color: #eff6ff;">
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">Hesabımı Oluştur</button>
            <div class="text- center">
                <a href="login.php" class="text-decoration-none small">Zaten bir hesabın var mı? Giriş yap.</a>
            </div>
        </form>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Kayıt Ol</h4>
                    </div>
                    <div class="card-body">
                        
                        <form action="<?php echo site_url('auth/process_register'); ?>" method="post">
                            
                            <div class="mb-3">
                                <label>Ad Soyad</label>
                                <input type="text" name="name" class="form-control" placeholder="Örn: Ali Yılmaz" required>
                            </div>

                            <div class="mb-3">
                                <label>Email Adresi</label>
                                <input type="email" name="email" class="form-control" placeholder="ornek@okul.com" required>
                            </div>

                            <div class="mb-3">
                                <label>Şifre</label>
                                <input type="password" name="password" class="form-control" placeholder="******" required>
                            </div>

                            <div class="mb-3">
                                <label>Rol Seçiniz</label>
                                <select name="role" class="form-select">
                                    <option value="student">Öğrenci</option>
                                    <option value="admin">Yetkili Personel</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">Kayıt İşlemini Tamamla</button>
                            </div>
                        </form>

                    </div>
                    <div class="card-footer text-center">
                        <small>Zaten hesabın var mı? <a href="<?php echo site_url('auth/index'); ?>">Giriş Yap</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - PERSIB Platforms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #001e5f; color: white; font-family: 'Roboto', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-box { width: 100%; max-width: 400px; padding: 20px; }
        .login-title { font-family: 'Oswald', sans-serif; text-transform: uppercase; font-size: 2rem; }
        .form-control { background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 12px; border-radius: 4px; }
        .form-control:focus { background: rgba(0,0,0,0.3); color: white; border-color: white; box-shadow: none; }
        .btn-login { background: white; color: #001e5f; font-weight: bold; text-transform: uppercase; border: none; width: 100%; padding: 12px; margin-top: 20px; }
    </style>
</head>
<body>
<div class="login-box">
    <img src="<?= base_url('assets/img/logo-persib.png') ?>" width="70" class="mb-4">
    <h1 class="login-title">Masuk Ke Akun Persib Kamu</h1>
    <p class="text-white-50 mb-4">Masukkan alamat email & passwordmu untuk masuk aplikasi</p>

    <?php if(session()->getFlashdata('msg')): ?>
        <div class="alert alert-info border-0 py-2 small"><?= session()->getFlashdata('msg') ?></div>
    <?php endif; ?>

    <form action="<?= site_url('auth/check') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="small fw-bold mb-2">Alamat Email/Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukan alamat email kamu" required>
        </div>
        <div class="mb-3">
            <label class="small fw-bold mb-2">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukan password kamu" required>
        </div>
        <div class="d-flex justify-content-between small fw-bold">
            <div class="form-check"><input type="checkbox" class="form-check-input"> Ingat saya</div>
            <a href="#" class="text-white text-decoration-none">Lupa Password?</a>
        </div>
        <button type="submit" class="btn btn-login">Masuk</button>
    </form>
    <p class="text-center mt-4 small fw-bold">Belum punya akun? <a href="<?= site_url('register') ?>" class="text-white">Daftar Sekarang</a></p>
</div>
</body>
</html>
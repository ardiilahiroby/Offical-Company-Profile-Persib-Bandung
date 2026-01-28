<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - PERSIB Platforms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body { background-color: #001e5f; color: white; font-family: 'Roboto', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .form-control { background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.3); color: white; padding: 12px; }
        .btn-reg { background: white; color: #001e5f; font-weight: bold; text-transform: uppercase; width: 100%; padding: 12px; }
    </style>
</head>
<body>
<div style="width: 100%; max-width: 400px; padding: 20px;">
    <h1 style="font-family: 'Oswald';" class="text-uppercase mb-4">Daftar Akun Baru</h1>
    <form action="<?= site_url('auth/saveRegister') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="small fw-bold mb-2">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
        </div>
        <div class="mb-3">
            <label class="small fw-bold mb-2">Email / Username</label>
            <input type="text" name="username" class="form-control" placeholder="Contoh: maung@email.com" required>
        </div>
        <div class="mb-4">
            <label class="small fw-bold mb-2">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
        </div>
        <button type="submit" class="btn btn-reg">Daftar</button>
    </form>
    <p class="text-center mt-4 small">Sudah punya akun? <a href="<?= site_url('login') ?>" class="text-white fw-bold">Masuk Sekarang</a></p>
</div>
</body>
</html>
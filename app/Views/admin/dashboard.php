<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel PERSIB' ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body { font-family: 'Oswald', sans-serif; background-color: #121212; }
        .sidebar { width: 260px; min-height: 100vh; background-color: #000; border-right: 1px solid #333; position: fixed; z-index: 100; }
        .main-content { margin-left: 260px; width: calc(100% - 260px); min-height: 100vh; }
        .nav-link { color: #888; padding: 12px 20px; transition: 0.3s; border-radius: 5px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background-color: #001e5f; color: #fff !important; }
        .admin-header { background-color: #1a1a1a; border-bottom: 1px solid #333; padding: 15px 30px; }
        .btn-view-site { background-color: #333; border: 1px solid #444; color: #fff; margin-bottom: 20px; text-align: center; }
        .btn-view-site:hover { background-color: #444; color: #0dcaf0; }
    </style>
</head>
<body class="text-white">

    <div class="d-flex">
        <div class="sidebar p-4">
            <div class="text-center mb-4">
                <img src="<?= base_url('assets/img/logo-persib.png') ?>" width="60" alt="Logo">
                <h5 class="mt-3 fw-bold text-uppercase">Admin Persib</h5>
                <p class="small text-muted">Halo, <?= session()->get('nama_lengkap') ?></p>
            </div>
            
            <a href="<?= base_url('/') ?>" class="nav-link btn-view-site shadow-sm">
                <i class="bi bi-globe me-2"></i> LIHAT FRONTEND
            </a>

            <hr class="border-secondary">

            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a href="<?= base_url('admin/berita') ?>" class="nav-link <?= ($page == 'berita') ? 'active' : '' ?>">
                        <i class="bi bi-newspaper me-2"></i> Kelola Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/jadwal') ?>" class="nav-link <?= ($page == 'jadwal') ? 'active' : '' ?>">
                        <i class="bi bi-calendar-event me-2"></i> Kelola Jadwal
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/sejarah') ?>" class="nav-link <?= ($page == 'sejarah') ? 'active' : '' ?>">
                        <i class="bi bi-clock-history me-2"></i> Kelola Sejarah
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/klasemen') ?>" class="nav-link <?= ($page == 'klasemen') ? 'active' : '' ?>">
                        <i class="bi bi-table me-2"></i> Kelola Klasemen
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/mitra') ?>" class="nav-link <?= ($page == 'mitra') ? 'active' : '' ?>">
                        <i class="bi bi-people me-2"></i> Kelola Mitra
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('admin/galeri') ?>" class="nav-link <?= ($page == 'galeri') ? 'active' : '' ?>">
                        <i class="bi bi-images me-2"></i> Kelola Galeri
                    </a>
                </li>
                <li class="nav-item mt-5">
                    <a href="javascript:void(0)" id="btnLogOutAdmin" class="nav-link text-danger fw-bold border border-danger">
                        <i class="bi bi-box-arrow-left me-2"></i> KELUAR
                    </a>
                </li>
            </ul>
        </div>

        <div class="main-content">
            <header class="admin-header d-flex justify-content-between align-items-center">
                <h4 class="m-0 text-uppercase">Kelola <?= ucfirst($page ?? 'Dashboard') ?></h4>
                <div class="small text-muted">Sesi: <?= date('d M Y') ?></div>
            </header>

            <div class="p-5">
                <?php 
                    try {
                        echo view('admin/' . $page);
                    } catch (\Exception $e) {
                        echo "<div class='alert alert-warning'>File view <b>admin/{$page}.php</b> belum dibuat.</div>";
                    }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Pop-up Notifikasi Sukses (Login/Simpan/Hapus)
        <?php if(session()->getFlashdata('msg')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Informasi',
                text: '<?= session()->getFlashdata('msg') ?>',
                background: '#1a1a1a',
                color: '#fff',
                confirmButtonColor: '#001e5f'
            });
        <?php endif; ?>

        // 2. Pop-up Konfirmasi Logout
        document.getElementById('btnLogOutAdmin').addEventListener('click', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Sesi admin akan berakhir. Anda yakin?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#001e5f',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                background: '#1a1a1a',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "<?= base_url('logout') ?>";
                }
            });
        });
    </script>
</body>
</html>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="py-5 text-white" style="background-color: #000066;">
    <div class="container py-4">
        <h2 class="text-uppercase fw-900 m-0 d-flex align-items-center" style="letter-spacing: 2px; font-family: 'Montserrat', sans-serif;">
            <span class="bg-info me-3" style="width: 6px; height: 40px; display: inline-block;"></span>
            MITRA PERSIB
        </h2>
    </div>
</section>

<section class="py-5" style="background-color: #050505; min-height: 60vh;">
    <div class="container py-4">
        
        <div class="row justify-content-center g-4 align-items-center">
            <?php if(!empty($mitra)): foreach($mitra as $m): ?>
                <div class="col-6 col-md-3 col-lg-2 text-center py-3">
                    <a href="<?= $m['link_web'] ?: '#' ?>" target="_blank" title="<?= $m['nama_perusahaan'] ?>">
                        <img src="<?= base_url('uploads/mitra/'.$m['logo_perusahaan']) ?>" 
                             class="img-fluid sponsor-logo-colored" 
                             alt="<?= $m['nama_perusahaan'] ?>"
                             onerror="this.src='<?= base_url('assets/img/default-sponsor.png') ?>'">
                    </a>
                </div>
            <?php endforeach; else: ?>
                <div class="col-12 text-center">
                    <p class="text-white-50">Belum ada data mitra.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-5 pt-5 text-center">
            <p class="text-white-50 small mb-3">Ingin menjadi bagian dari keluarga besar Persib Bandung?</p>
            <a href="<?= site_url('persib/kontak') ?>" class="btn btn-outline-info rounded-0 fw-bold text-uppercase px-4 py-2" style="font-size: 12px; letter-spacing: 1px;">
                Jalin Kerjasama
            </a>
        </div>
    </div>
</section>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&display=swap');

    .fw-900 { font-weight: 900; }

    /* Logo dengan warna asli dan transisi halus */
    .sponsor-logo-colored {
        max-height: 80px; /* Ukuran proporsional sesuai gambar referensi */
        width: auto;
        filter: none; /* Menghapus filter brightness/invert agar warna asli muncul */
        opacity: 1;
        transition: transform 0.3s ease;
        object-fit: contain;
    }

    .sponsor-logo-colored:hover {
        transform: scale(1.1); /* Efek zoom sedikit saat kursor di atas logo */
    }

    /* Background hitam pekat sesuai dashboard mitra */
    body {
        background-color: #050505;
    }

    .container {
        max-width: 1100px;
    }
</style>

<?= $this->endSection() ?>
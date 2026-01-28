<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="py-5 bg-black border-bottom border-primary border-3">
    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-black text-white text-uppercase" style="font-family: 'Montserrat'; font-weight: 900;">
                    <span class="text-primary">|</span> Galeri <span class="text-white-50">Foto</span>
                </h1>
                <p class="text-white-50">Koleksi foto resmi PERSIB Bandung.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-black min-vh-100">
    <div class="container">
        <?php if(!empty($galeri)): ?>
            <div class="row g-4">
                <?php foreach($galeri as $g): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card bg-dark border-secondary h-100 overflow-hidden group-hover-effect">
                        
                        <?php 
                            // Logika Warna Background Dinamis
                            $bgColor = 'bg-black'; // Default hitam
                            $fitStyle = 'object-fit-cover'; // Default cover

                            if ($g['kategori'] == 'Tim') {
                                $bgColor = 'bg-white'; // Tim background Putih
                                $fitStyle = 'object-fit-contain p-4';
                            } elseif ($g['kategori'] == 'Mitra') {
                                $bgColor = 'bg-primary-light'; // Mitra background Biru Cerah
                                $fitStyle = 'object-fit-contain p-4';
                            }
                        ?>

                        <div class="ratio ratio-1x1 overflow-hidden <?= $bgColor ?> d-flex align-items-center justify-content-center">
                            <img src="<?= base_url('assets/img/galeri/' . $g['nama_file']) ?>" 
                                 class="card-img-top img-zoom <?= $fitStyle ?>" 
                                 alt="<?= esc($g['nama_gambar']) ?>">
                        </div>

                        <div class="card-body p-3">
                            <span class="badge bg-primary mb-2" style="font-size: 10px;"><?= strtoupper($g['kategori']) ?></span>
                            <h6 class="text-white mb-0 text-truncate" title="<?= esc($g['nama_gambar']) ?>">
                                <?= esc($g['nama_gambar']) ?>
                            </h6>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
    .fw-black { font-weight: 900; }
    
    /* Warna Background Kustom */
    .bg-white { background-color: #ffffff !important; }
    .bg-primary-light { background-color: #007bff !important; } /* Biru Cerah Bootstrap */
    .bg-black { background-color: #000000 !important; }

    .group-hover-effect {
        transition: transform 0.3s ease, border-color 0.3s ease;
        border-radius: 10px;
    }
    
    .group-hover-effect:hover {
        border-color: #0037fdff !important;
        transform: translateY(-10px);
    }

    .img-zoom {
        transition: transform 0.5s ease;
        width: 100%;
        height: 100%;
    }

    .group-hover-effect:hover .img-zoom {
        transform: scale(1.1);
    }

    .object-fit-cover { object-fit: cover; }
    .object-fit-contain { object-fit: contain; }
</style>

<?= $this->endSection() ?>
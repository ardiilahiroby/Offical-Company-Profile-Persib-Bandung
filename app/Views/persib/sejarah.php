<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="py-5 text-white text-center position-relative" style="background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('<?= base_url('assets/img/hero-bg.jpeg') ?>') center/cover;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold text-uppercase mb-2 shadow-sm" style="letter-spacing: 3px;">Sejarah Klub</h1>
        <p class="text-primary fw-bold text-uppercase small" style="letter-spacing: 2px;">Menelusuri Jejak Kejayaan Maung Bandung Sejak 1933</p>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <?php if (!empty($sejarah)): ?>
                <?php foreach ($sejarah as $index => $s): ?>
                <div class="mb-5 animate-fade-in">
                    <h2 class="text-white fw-bold mb-4 border-start border-primary border-4 ps-3 text-uppercase">
                        <?= esc($s['judul_sejarah']) ?>
                    </h2>
                    
                    <?php if ($s['gambar_sejarah']): ?>
                        <div class="mb-4 position-relative">
                            <img src="<?= base_url('uploads/sejarah/' . $s['gambar_sejarah']) ?>" 
                                 class="img-fluid rounded-0 shadow-lg border border-secondary p-1 bg-dark" 
                                 style="width: 100%; max-height: 500px; object-fit: cover;"
                                 alt="<?= esc($s['judul_sejarah']) ?>">
                            <div class="position-absolute bottom-0 start-0 m-3 d-none d-md-block">
                                <span class="badge bg-primary text-uppercase px-3 py-2">Dokumentasi Sejarah</span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="lh-lg text-white-50 fs-5" style="text-align: justify; letter-spacing: 0.5px;">
                        <?= nl2br(esc($s['konten_sejarah'])) ?>
                    </div>
                </div>
                
                <?php if ($index < count($sejarah) - 1): ?>
                    <div class="d-flex justify-content-center my-5">
                        <div class="vr bg-primary opacity-50" style="height: 50px; width: 2px;"></div>
                    </div>
                <?php endif; ?>
                
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-book text-secondary display-1 opacity-25"></i>
                    <p class="text-muted mt-3 italic">Data sejarah belum tersedia atau sedang dalam proses penyusunan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Memberikan efek halus saat halaman dimuat */
    .animate-fade-in {
        animation: fadeIn 1s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    /* Memperbaiki tampilan teks narasi */
    .text-white-50 {
        color: rgba(255, 255, 255, 0.75) !important;
    }
    .fs-5 {
        font-size: 1.15rem !important;
    }
</style>

<?= $this->endSection() ?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="py-5 text-white text-center position-relative" style="background: linear-gradient(45deg, rgba(0,26,51,0.9), rgba(0,51,102,0.9)), url('<?= base_url('assets/img/hero-bg.jpeg') ?>') center/cover;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold text-uppercase mb-2 shadow-sm" style="letter-spacing: 2px;">Kontak Kami</h1>
        <p class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Terhubung dengan Maung Bandung</p>
    </div>
</section>

<div class="container py-5 mt-4">
    <div class="row g-5">
        <div class="col-lg-5">
            <h2 class="fw-bold text-uppercase mb-4 border-start border-primary border-4 ps-3 text-white">Hubungi Kami</h2>
            <p class="text-white-50 mb-5 fs-5">Punya pertanyaan, kritik, atau ketertarikan untuk bekerjasama? Silakan hubungi kantor resmi atau media sosial kami.</p>
            
            <div class="d-flex mb-4">
                <div class="bg-primary p-3 rounded-0 me-3 shadow" style="height: fit-content;"><i class="bi bi-geo-alt-fill text-white fs-4"></i></div>
                <div>
                    <h6 class="fw-bold text-white text-uppercase">Alamat Kantor</h6>
                    <p class="text-white-50 small">Griya Persib, Jl. Sulanjana No.17, Tamansari, Bandung, Jawa Barat 40116.</p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-primary p-3 rounded-0 me-3 shadow" style="height: fit-content;"><i class="bi bi-envelope-fill text-white fs-4"></i></div>
                <div>
                    <h6 class="fw-bold text-white text-uppercase">Email Resmi</h6>
                    <p class="text-white-50 small">info@persib.co.id</p>
                </div>
            </div>

            <div class="d-flex mb-5">
                <div class="bg-primary p-3 rounded-0 me-3 shadow" style="height: fit-content;"><i class="bi bi-telephone-fill text-white fs-4"></i></div>
                <div>
                    <h6 class="fw-bold text-white text-uppercase">Telepon</h6>
                    <p class="text-white-50 small">(022) 4222662</p>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="rounded-0 overflow-hidden shadow-lg" style="height: 450px; border: 4px solid #001e5f;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.91612443044!2d107.60832367448332!3d-6.900642467527633!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e646271a396b%3A0xc3b573a0a382103a!2sGriya%20Persib!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary { background-color: #0d6efd !important; }
    .btn-outline-primary:hover { background-color: #0d6efd; color: white; }
    iframe { filter: contrast(1.1); }
</style>

<?= $this->endSection() ?>
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div id="heroPersib" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <?php if(!empty($berita)): foreach($berita as $key => $b): ?>
            <button type="button" data-bs-target="#heroPersib" data-bs-slide-to="<?= $key ?>" class="<?= $key == 0 ? 'active' : '' ?>"></button>
        <?php endforeach; endif; ?>
    </div>

    <div class="carousel-inner">
        <?php if(!empty($berita)): foreach($berita as $key => $b): ?>
        <div class="carousel-item <?= $key == 0 ? 'active' : '' ?>" data-bs-interval="5000">
            <div class="hero-slider-bg" style="background: linear-gradient(to top, rgba(0,0,0,1) 0%, rgba(0,0,0,0.3) 50%, transparent 100%), url('<?= base_url('uploads/berita/' . ($b['gambar'] ?: 'default.jpg')) ?>') center/cover no-repeat;">
                <div class="container h-100 d-flex align-items-end pb-5">
                    <div class="col-md-8 mb-5 animate__animated animate__fadeInLeft">
                        <span class="badge bg-primary text-uppercase mb-3 px-3 py-2 fw-bold" style="letter-spacing: 2px;">Berita Terbaru</span>
                        <h1 class="display-2 fw-black text-uppercase text-white mb-3 shadow-text" style="font-family: 'Montserrat'; font-weight: 900; line-height: 1.1;">
                            <?= esc($b['judul']) ?>
                        </h1>
                        <p class="text-white-50 lead mb-4 d-none d-md-block w-75">
                            <?= substr(strip_tags($b['isi_berita']), 0, 160) ?>...
                        </p>
                        <a href="<?= base_url('persib/view_news/' . $b['id']) ?>" class="btn btn-primary rounded-0 px-5 py-3 fw-bold shadow-lg">
                            BACA SELENGKAPNYA <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
            <div class="carousel-item active">
                <div class="hero-slider-bg" style="background: #0a1340; display: flex; align-items: center; justify-content: center;">
                    <h2 class="text-white-50">Belum ada berita terbaru.</h2>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<section class="py-5 bg-black">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <h2 class="text-uppercase fw-900 m-0 text-white" style="letter-spacing: 1px;">
                <span class="text-primary">|</span> JADWAL & HASIL
            </h2>
            <a href="<?= base_url('persib/jadwal') ?>" class="text-primary text-decoration-none small fw-bold text-uppercase">Lihat Semua <i class="bi bi-chevron-right"></i></a>
        </div>
        
        <div class="row g-3 flex-nowrap overflow-auto custom-scroll pb-4">
            <?php if(!empty($jadwal)): foreach($jadwal as $j): ?>
            <div class="col-11 col-sm-6 col-md-4 col-lg-3">
                <div class="match-box p-4 border-bottom <?= !empty($j['skor']) ? 'border-success' : 'border-primary' ?> border-3 h-100">
                    <div class="match-category mb-3 text-uppercase">
                        <?= !empty($j['skor']) ? 'Final Result' : 'Upcoming Match' ?>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-start mb-3 text-center">
                        <div style="width: 85px;">
                            <div class="team-logo-wrapper">
                                <img src="<?= base_url('assets/img/logo-persib.png') ?>" class="match-logo" alt="Persib">
                            </div>
                            <div class="text-white fw-bold mt-2" style="font-size: 10px; letter-spacing: 1px;">PERSIB</div>
                        </div>
                        
                        <div class="vs-container">
                            <?php if (!empty($j['skor'])): ?>
                                <div class="fw-bold text-white fs-4" style="letter-spacing: 2px; line-height: 1;"><?= $j['skor'] ?></div>
                                <span class="badge bg-success mt-1" style="font-size: 8px;">FT</span>
                            <?php else: ?>
                                <div class="vs-label">VS</div>
                            <?php endif; ?>
                        </div>

                        <div style="width: 85px;">
                            <div class="team-logo-wrapper">
                                <img src="<?= base_url('uploads/tim/'.$j['logo_lawan']) ?>" class="match-logo" onerror="this.src='<?= base_url('assets/img/default-club.png') ?>'">
                            </div>
                            <div class="text-white fw-bold mt-2 text-truncate" style="font-size: 10px; letter-spacing: 1px;">
                                <?= strtoupper(esc($j['lawan'])) ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="match-info pt-3 border-top border-secondary border-opacity-25 text-center">
                        <div class="small text-white-50 mb-1" style="font-size: 11px;">
                            <i class="bi bi-calendar3 me-1 text-primary"></i> <?= date('d M Y', strtotime($j['tanggal'])) ?>
                        </div>
                        <div class="small fw-bold text-info mb-1" style="font-size: 11px;">
                            <i class="bi bi-clock me-1"></i> 
                            <?= (date('H:i', strtotime($j['tanggal'])) != '00:00') ? date('H:i', strtotime($j['tanggal'])) . ' WIB' : 'TBA' ?>
                        </div>
                        <div class="text-primary fw-bold text-truncate" style="font-size: 9px;">
                            <i class="bi bi-geo-alt-fill me-1"></i> <?= strtoupper(esc($j['stadion'])) ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-black">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h4 class="text-uppercase fw-bold mb-4 text-white"><span class="text-primary">|</span> KLASEMEN</h4>
                <div class="table-responsive mb-3">
                    <table class="table table-dark table-hover border-secondary align-middle custom-table">
                        <thead class="bg-primary text-white text-uppercase small">
                            <tr>
                                <th class="py-3 px-3">POS</th>
                                <th>KLUB</th>
                                <th class="text-center">M</th>
                                <th class="text-center">PTS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($klasemen)): $pos=1; foreach(array_slice($klasemen, 0, 5) as $k): ?>
                            <tr class="<?= (strpos(strtoupper($k['nama_klub']), 'PERSIB') !== false) ? 'table-active border-start border-primary border-4' : '' ?>">
                                <td class="py-3 px-3 fw-bold"><?= $pos++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= base_url('uploads/tim/'.$k['logo_klub']) ?>" width="25" class="me-3" onerror="this.src='<?= base_url('assets/img/default-club.png') ?>'">
                                        <span class="small fw-bold text-uppercase"><?= $k['nama_klub'] ?></span>
                                    </div>
                                </td>
                                <td class="text-center"><?= $k['main'] ?></td>
                                <td class="text-center fw-bold text-primary"><?= $k['poin'] ?></td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="<?= base_url('persib/klasemen') ?>" class="btn btn-outline-primary btn-sm w-100 rounded-0 py-2 fw-bold text-uppercase" style="letter-spacing: 1px;">
                        Lihat Semua Klasemen <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7">
                <h4 class="text-uppercase fw-bold mb-4 text-white text-md-start"><span class="text-primary">|</span> MITRA PERSIB</h4>
                <div class="bg-dark p-5 border border-secondary shadow-sm h-100 d-flex align-items-center">
                    <div class="row g-4 justify-content-center align-items-center w-100">
                        <?php if(!empty($mitra)): foreach($mitra as $m): ?>
                            <div class="col-4 col-md-3 text-center">
                                <a href="<?= $m['link_web'] ?: '#' ?>" target="_blank">
                                    <img src="<?= base_url('uploads/mitra/'.$m['logo_perusahaan']) ?>" 
                                         class="img-fluid sponsor-logo-home" 
                                         title="<?= $m['nama_perusahaan'] ?>"
                                         onerror="this.src='<?= base_url('assets/img/logo-persib.png') ?>'">
                                </a>
                            </div>                        
                        <?php endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Hero Section */
    .hero-slider-bg { height: 85vh; width: 100%; position: relative; }
    .shadow-text { text-shadow: 2px 4px 12px rgba(0,0,0,0.9); }
    .fw-900 { font-weight: 900; }
    
    /* JADWAL LOGO WRAPPER */
    .team-logo-wrapper {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
        padding: 8px;
    }

    .match-logo {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .vs-container {
        height: 55px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 40px;
    }

    .vs-label {
        font-family: 'Montserrat';
        font-weight: 900;
        color: #0d6efd;
        font-size: 1.2rem;
    }

    /* Card Jadwal Styling */
    .match-box { background-color: #121212; border: 1px solid #222; transition: 0.3s; }
    .match-box:hover { border-color: #0d6efd; transform: translateY(-5px); }
    .match-category { display: inline-block; background: #252525; color: #fff; font-size: 8px; padding: 2px 10px; font-weight: bold; letter-spacing: 1px; }

    /* Klasemen Styling */
    .custom-table tr:hover { background-color: rgba(13, 110, 253, 0.1) !important; }
    .table-active { background-color: rgba(13, 110, 253, 0.15) !important; }

    /* Sponsor Styling */
    .sponsor-logo-home { 
        filter: none; 
        opacity: 1; 
        transition: 0.4s; 
        max-height: 50px; 
        width: auto;
        object-fit: contain;
    }
    .sponsor-logo-home:hover { 
        transform: scale(1.1); 
    }
    
    /* Scrollbar Horizontal Custom */
    .custom-scroll::-webkit-scrollbar { height: 4px; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #0d6efd; border-radius: 10px; }
    .custom-scroll::-webkit-scrollbar-track { background: #1a1a1a; }
</style>

<?= $this->endSection() ?>
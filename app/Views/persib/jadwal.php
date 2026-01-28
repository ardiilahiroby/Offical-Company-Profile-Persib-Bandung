<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="py-5 text-white text-center position-relative" style="background: linear-gradient(45deg, rgba(0,26,51,0.9), rgba(0,51,102,0.9)), url('<?= base_url('assets/img/hero-bg.jpeg') ?>') center/cover;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold text-uppercase mb-2 shadow-sm" style="letter-spacing: 2px; font-family: 'Montserrat', sans-serif;">Jadwal & Hasil Pertandingan</h1>
        <p class="text-primary fw-bold text-uppercase small" style="letter-spacing: 2px;">Super League Indonesia 2025/2026</p>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            
            <?php 
            if (!empty($jadwal)): 
                $currentMonth = '';
                foreach ($jadwal as $match): 
                    $matchMonth = date('F Y', strtotime($match['tanggal']));
                    
                    // Jika bulan berganti, buat header bulan baru
                    if ($currentMonth != $matchMonth): 
                        if ($currentMonth != '') echo '</div>'; // Tutup row bulan sebelumnya
                        $currentMonth = $matchMonth;
            ?>
                <div class="d-flex align-items-center mt-5 mb-4">
                    <h4 class="text-uppercase fw-bold m-0 border-start border-primary border-4 ps-3 text-white" style="font-family: 'Montserrat', sans-serif;">
                        <?= $matchMonth ?>
                    </h4>
                    <div class="flex-grow-1 ms-4 border-bottom border-secondary opacity-25"></div>
                </div>
                
                <div class="row g-4"> 
            <?php endif; ?>

                <div class="col-md-6 col-lg-3">
                    <div class="match-card <?= !empty($match['skor']) ? 'border-success-subtle' : '' ?>">
                        <div class="matchday-badge">
                            <?= !empty($match['skor']) ? 'FINAL RESULT' : 'MATCHDAY' ?>
                        </div>
                        
                        <div class="match-teams mb-1">
                            <div class="text-center">
                                <img src="<?= base_url('assets/img/logo-persib.png') ?>" alt="Persib" class="match-logo mb-1">
                                <div class="text-white fw-bold" style="font-size: 10px;">PERSIB</div>
                            </div>
                            
                            <div class="match-score-area">
                                <?php if (!empty($match['skor'])): ?>
                                    <div class="score-display"><?= $match['skor'] ?></div>
                                    <span class="badge bg-success" style="font-size: 8px;">FT</span>
                                <?php else: ?>
                                    <div class="match-vs">VS</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="text-center">
                                <img src="<?= base_url('uploads/tim/' . $match['logo_lawan']) ?>" 
                                     alt="<?= esc($match['lawan']) ?>" 
                                     class="match-logo mb-1"
                                     onerror="this.src='<?= base_url('assets/img/default-club.png') ?>'">
                                <div class="text-white fw-bold text-truncate" style="font-size: 10px; max-width: 60px;">
                                    <?= strtoupper(esc($match['lawan'])) ?>
                                </div>
                            </div>
                        </div>

                        <div class="match-meta">
                            <div class="mb-1 small">
                                <i class="bi bi-calendar3 text-secondary me-1"></i> <?= date('d M Y', strtotime($match['tanggal'])) ?>
                            </div>
                            
                            <div class="mb-2 small fw-bold text-info">
                                <i class="bi bi-clock me-1"></i> <?= date('H:i', strtotime($match['tanggal'])) ?> WIB
                            </div>

                            <div class="text-primary fw-bold small">
                                <i class="bi bi-geo-alt-fill me-1"></i> <?= esc($match['stadion']) ?>
                            </div>
                        </div>
                        
                        <div class="mt-3 pt-2 border-top border-secondary opacity-50">
                             <small class="text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 1px;">
                                <?= $match['kandang_tandang'] == 1 ? 'Home Match' : 'Away Match' ?>
                             </small>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
                </div> <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x display-1 text-secondary opacity-25"></i>
                    <h5 class="text-muted mt-3">Belum ada jadwal pertandingan resmi.</h5>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<style>
    .match-card {
        background: #1a1a1a;
        border: 1px solid #333;
        border-radius: 4px;
        padding: 25px 20px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .border-success-subtle { border-color: rgba(25, 135, 84, 0.5) !important; }

    .match-card:hover {
        border-color: #0d6efd;
        transform: translateY(-8px);
        background-color: #1f1f1f;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .matchday-badge {
        background: #252525;
        color: #aaa;
        font-size: 9px;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 2px;
        display: inline-block;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }

    .match-teams {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .match-logo {
        width: 45px;
        height: 45px;
        object-fit: contain;
    }

    .match-score-area { min-width: 50px; padding-top: 5px; }
    
    .score-display {
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        font-size: 1.4rem;
        color: #fff;
        line-height: 1;
    }

    .match-vs {
        color: #0d6efd;
        font-family: 'Montserrat', sans-serif;
        font-weight: 900;
        font-size: 1rem;
    }

    .match-meta {
        border-top: 1px solid #222;
        padding-top: 15px;
        color: #777;
        margin-top: auto;
    }
</style>

<?= $this->endSection() ?>
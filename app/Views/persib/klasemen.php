<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<section class="py-5 text-white text-center position-relative" style="background: linear-gradient(45deg, rgba(0,26,51,0.9), rgba(0,51,102,0.9)), url('<?= base_url('assets/img/hero-bg.jpeg') ?>') center/cover;">
    <div class="container py-5">
        <h1 class="display-4 fw-bold text-uppercase mb-2 shadow-sm" style="letter-spacing: 2px;">Klasemen Liga</h1>
        <p class="text-primary fw-bold text-uppercase small" style="letter-spacing: 1px;">Musim 2025/2026 - Update Terbaru</p>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            
            <div class="card bg-dark border-secondary shadow-lg rounded-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead style="background-color: #001e5f;">
                            <tr class="text-uppercase small text-white-50">
                                <th class="py-4 px-4 text-center" width="70">Pos</th>
                                <th class="py-4">Klub</th>
                                <th class="py-4 text-center">Main</th>
                                <th class="py-4 text-center">M</th>
                                <th class="py-4 text-center">S</th>
                                <th class="py-4 text-center">K</th>
                                <th class="py-4 text-center fw-bold text-white px-4">Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($klasemen)): ?>
                                <?php $pos = 1; foreach($klasemen as $k): 
                                    // Logika deteksi tim PERSIB untuk Highlight
                                    $isPersib = (strpos(strtolower($k['nama_klub']), 'persib') !== false);
                                ?>
                                <tr class="<?= $isPersib ? 'persib-row' : '' ?>">
                                    <td class="py-3 px-4 text-center fw-bold">
                                        <div class="pos-number <?= $pos <= 4 ? 'top-zone' : ($pos >= 16 ? 'bottom-zone' : '') ?>">
                                            <?= $pos++ ?>
                                        </div>
                                    </td>
                                    <td class="py-3 fw-bold">
                                        <div class="d-flex align-items-center">
                                            <img src="<?= base_url('uploads/tim/'.$k['logo_klub']) ?>" 
                                                 width="35" class="me-3 team-logo"
                                                 onerror="this.src='<?= base_url('assets/img/default-club.png') ?>'">
                                            <span class="text-uppercase" style="letter-spacing: 0.5px;"><?= esc($k['nama_klub']) ?></span>
                                            <?php if($isPersib): ?>
                                                <span class="ms-2 badge bg-primary small" style="font-size: 10px;">KITA</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center"><?= $k['main'] ?></td>
                                    <td class="py-3 text-center text-success fw-bold"><?= $k['menang'] ?></td>
                                    <td class="py-3 text-center text-warning fw-bold"><?= $k['seri'] ?></td>
                                    <td class="py-3 text-center text-danger fw-bold"><?= $k['kalah'] ?></td>
                                    <td class="py-3 px-4 text-center fw-black fs-5 text-primary bg-black bg-opacity-25"><?= $k['poin'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted small italic">Data klasemen belum diperbarui.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-4 small text-white-50">
                <div class="d-flex align-items-center"><span class="zone-indicator bg-success me-2"></span> Zona Liga Champions Asia</div>
                <div class="d-flex align-items-center"><span class="zone-indicator bg-danger me-2"></span> Zona Degradasi</div>
                <div class="ms-auto">M: Menang | S: Seri | K: Kalah</div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Highlight khusus untuk baris Persib */
    .persib-row {
        background-color: rgba(13, 110, 253, 0.15) !important;
        border-left: 5px solid #0d6efd !important;
    }
    .persib-row td {
        color: #fff !important;
    }
    
    /* Font Weight Tebal untuk Poin */
    .fw-black { font-weight: 900; }
    
    /* Indikator Zona */
    .pos-number {
        width: 30px;
        height: 30px;
        line-height: 30px;
        margin: 0 auto;
        border-radius: 4px;
    }
    .top-zone { background-color: rgba(40, 167, 69, 0.2); color: #28a745; border: 1px solid #28a745; }
    .bottom-zone { background-color: rgba(220, 53, 69, 0.2); color: #dc3545; border: 1px solid #dc3545; }
    
    .zone-indicator {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        display: inline-block;
    }

    /* Efek Logo */
    .team-logo {
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
    }
    
    /* Table Hover Reset */
    .table-hover tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }
</style>

<?= $this->endSection() ?>
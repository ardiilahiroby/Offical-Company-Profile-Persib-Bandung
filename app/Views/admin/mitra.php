<div class="container-fluid">
    <h3 class="fw-bold text-uppercase border-start border-primary border-4 ps-3 mb-4 text-white">Kelola Mitra & Sponsor</h3>

    <div class="card bg-dark border-secondary shadow mb-5">
        <div class="card-header bg-primary text-white border-0">
            <h5 class="m-0 text-uppercase fw-bold"><i class="bi bi-hand-thumbs-up-fill me-2"></i> Tambah Mitra Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/saveMitra') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row text-white-50">
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold mb-1">NAMA PERUSAHAAN</label>
                        <input type="text" name="nama_perusahaan" class="form-control bg-black text-white border-secondary" placeholder="Contoh: PT. Indofood" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold mb-1">KATEGORI SPONSOR</label>
                        <select name="kategori" class="form-select bg-black text-white border-secondary">
                            <option value="Utama">Utama</option>
                            <option value="Pendukung">Pendukung</option>
                            <option value="Media">Media</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold mb-1">LINK WEBSITE (OPSIONAL)</label>
                        <input type="url" name="link_web" class="form-control bg-black text-white border-secondary" placeholder="https://example.com">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="small fw-bold mb-1">LOGO PERUSAHAAN</label>
                        <input type="file" name="logo_perusahaan" class="form-control bg-black text-white border-secondary" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success fw-bold text-uppercase w-100 py-2 mt-2 shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Publikasikan Mitra
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($list)): foreach ($list as $m): ?>
            <div class="col-md-3 mb-4">
                <div class="card bg-dark border-secondary h-100 shadow-sm text-center p-3">
                    <span class="badge bg-primary mb-2 mx-auto"><?= $m['kategori'] ?></span>
                    <div class="bg-white rounded p-3 mb-3 d-flex align-items-center justify-content-center" style="height: 120px;">
                        <img src="<?= base_url('uploads/mitra/' . $m['logo_perusahaan']) ?>" class="img-fluid" style="max-height: 100px;" onerror="this.src='<?= base_url('assets/img/default-logo.png') ?>'">
                    </div>
                    <h6 class="fw-bold text-white mb-1 text-uppercase small"><?= $m['nama_perusahaan'] ?></h6>
                    <p class="text-muted mb-3 small text-truncate"><?= $m['link_web'] ?: '-' ?></p>
                    <div class="btn-group w-100 shadow-sm">
                        <button class="btn btn-warning btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#editMitra<?= $m['id'] ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-outline-danger btn-sm" onclick="confirmDeleteMitra('<?= $m['id'] ?>', '<?= $m['nama_perusahaan'] ?>')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editMitra<?= $m['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md">
                    <div class="modal-content bg-dark border-secondary shadow-lg">
                        <div class="modal-header bg-warning text-dark border-0">
                            <h5 class="modal-title fw-bold text-uppercase small"><i class="bi bi-pencil-square"></i> Edit Mitra</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="<?= base_url('admin/saveMitra') ?>" method="post" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $m['id'] ?>">
                            <div class="modal-body p-4 text-start">
                                <div class="mb-3">
                                    <label class="small fw-bold text-white-50 mb-1">NAMA PERUSAHAAN</label>
                                    <input type="text" name="nama_perusahaan" class="form-control bg-black text-white border-secondary" value="<?= $m['nama_perusahaan'] ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-white-50 mb-1">KATEGORI</label>
                                    <select name="kategori" class="form-select bg-black text-white border-secondary">
                                        <option value="Utama" <?= $m['kategori'] == 'Utama' ? 'selected' : '' ?>>Utama</option>
                                        <option value="Pendukung" <?= $m['kategori'] == 'Pendukung' ? 'selected' : '' ?>>Pendukung</option>
                                        <option value="Media" <?= $m['kategori'] == 'Media' ? 'selected' : '' ?>>Media</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-white-50 mb-1">LINK WEBSITE</label>
                                    <input type="url" name="link_web" class="form-control bg-black text-white border-secondary" value="<?= $m['link_web'] ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="small fw-bold text-white-50 mb-1">GANTI LOGO (Kosongkan jika tetap)</label>
                                    <input type="file" name="logo_perusahaan" class="form-control bg-black text-white border-secondary">
                                </div>
                            </div>
                            <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal">BATAL</button>
                                <button type="submit" class="btn btn-warning fw-bold text-dark px-4">UPDATE MITRA</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
        <?php endforeach; else: ?>
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-info-circle fs-2 d-block mb-2"></i>
                Belum ada mitra terdaftar.
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // 1. POP-UP SETELAH SIMPAN (TAMBAH / EDIT)
    <?php if (session()->getFlashdata('msg')) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('msg') ?>',
            timer: 2500,
            showConfirmButton: false,
            background: '#1a1a1a',
            color: '#ffffff',
            iconColor: '#28a745'
        });
    <?php endif; ?>

    // 2. POP-UP KONFIRMASI HAPUS
    function confirmDeleteMitra(id, nama) {
        Swal.fire({
            title: 'Hapus Mitra?',
            text: "Sponsor '" + nama + "' akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#1a1a1a',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                // Menggunakan site_url agar tidak 404
                window.location.href = "<?= site_url('admin/deleteMitra/') ?>" + id;
            }
        })
    }
</script>

<style>
    .form-control:focus, .form-select:focus { box-shadow: none; border-color: #0d6efd; }
    .modal-header .btn-close { filter: invert(1); }
</style>
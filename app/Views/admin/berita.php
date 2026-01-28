<div class="container-fluid">
    <h3 class="fw-bold text-uppercase border-start border-primary border-4 ps-3 mb-4 text-white">Manajemen Berita</h3>

    <div class="card bg-dark border-secondary shadow mb-5">
        <div class="card-header bg-primary text-white border-0">
            <h5 class="m-0 text-uppercase fw-bold"><i class="bi bi-pencil-fill me-2"></i> Tulis Berita Baru</h5>
        </div>
        <div class="card-body p-4">
            <form action="<?= site_url('admin/saveBerita') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row text-white-50">
                    <div class="col-md-12 mb-3">
                        <label class="small fw-bold mb-1">JUDUL BERITA</label>
                        <input type="text" name="judul" class="form-control bg-black text-white border-secondary" placeholder="Masukkan judul berita terbaru..." required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="small fw-bold mb-1">ISI BERITA</label>
                        <textarea name="isi_berita" class="form-control bg-black text-white border-secondary" rows="5" placeholder="Tulis konten berita di sini..." required></textarea>
                    </div>
                    <div class="col-md-12 mb-4">
                        <label class="small fw-bold mb-1">GAMBAR UTAMA</label>
                        <input type="file" name="gambar" class="form-control bg-black text-white border-secondary" accept="image/*" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success fw-bold text-uppercase w-100 py-2 shadow-sm">
                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah Berita Sekarang
                </button>
            </form>
        </div>
    </div>

    <div class="card bg-dark border-secondary shadow">
        <div class="card-header bg-black text-white border-0">
            <h6 class="m-0 fw-bold text-uppercase small text-muted">Daftar Berita Terbit</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle m-0 border-secondary">
                <thead class="bg-black text-muted small text-uppercase">
                    <tr>
                        <th width="100" class="ps-3">Gambar</th>
                        <th>Judul Berita</th>
                        <th>Isi Berita</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($berita)): foreach ($berita as $b): ?>
                        <tr>
                            <td class="ps-3">
                                <img src="<?= base_url('uploads/berita/' . $b['gambar']) ?>" width="80" class="rounded shadow-sm" onerror="this.src='<?= base_url('assets/img/default-news.jpg') ?>'">
                            </td>
                            <td class="fw-bold text-white"><?= $b['judul'] ?></td>
                            <td class="small text-white-50">
                                <?= substr(strip_tags($b['isi_berita']), 0, 80) ?>...
                            </td>
                            <td>
                                <span class="badge bg-success text-uppercase" style="font-size: 10px;">Tayang</span>
                            </td>
                            <td class="text-center pe-3">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-warning btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#editBerita<?= $b['id'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDeleteBerita('<?= $b['id'] ?>', '<?= addslashes($b['judul']) ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editBerita<?= $b['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg text-white">
                                <div class="modal-content bg-dark border-secondary shadow-lg">
                                    <div class="modal-header bg-warning text-dark border-0">
                                        <h5 class="modal-title fw-bold text-uppercase small"><i class="bi bi-pencil-square"></i> Edit Berita</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="<?= site_url('admin/saveBerita') ?>" method="post" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                        <div class="modal-body p-4 text-start">
                                            <div class="mb-3">
                                                <label class="small fw-bold text-white-50">JUDUL BERITA</label>
                                                <input type="text" name="judul" class="form-control bg-black text-white border-secondary" value="<?= $b['judul'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small fw-bold text-white-50">ISI BERITA</label>
                                                <textarea name="isi_berita" class="form-control bg-black text-white border-secondary" rows="8" required><?= $b['isi_berita'] ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small fw-bold text-white-50">GANTI GAMBAR (KOSONGKAN JIKA TETAP)</label>
                                                <input type="file" name="gambar" class="form-control bg-black text-white border-secondary" accept="image/*">
                                                <small class="text-muted mt-1 d-block italic">*Gambar saat ini: <?= $b['gambar'] ?></small>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-secondary">
                                            <button type="button" class="btn btn-outline-light btn-sm px-4" data-bs-dismiss="modal">BATAL</button>
                                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4 shadow">SIMPAN PERUBAHAN</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted small">Belum ada berita yang diterbitkan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Notifikasi Flash Message
    <?php if (session()->getFlashdata('msg')) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('msg') ?>',
            timer: 2000,
            showConfirmButton: false,
            background: '#1a1a1a',
            color: '#ffffff',
            iconColor: '#28a745'
        });
    <?php endif; ?>

    // Konfirmasi Hapus Berita
    function confirmDeleteBerita(id, judul) {
        Swal.fire({
            title: 'Hapus Berita?',
            text: "Berita '" + judul + "' akan dihapus permanen dari sistem!",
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
                window.location.href = "<?= site_url('admin/deleteBerita/') ?>" + id;
            }
        })
    }
</script>

<style>
    .form-control:focus { box-shadow: none; border-color: #0d6efd; }
    .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.05); }
    .modal-header .btn-close { filter: invert(1); }
    .badge { letter-spacing: 1px; }
</style>
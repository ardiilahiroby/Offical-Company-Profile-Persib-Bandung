<div class="container-fluid">
    <h3 class="fw-bold text-uppercase border-start border-primary border-4 ps-3 mb-4 text-white">Kelola Sejarah</h3>

    <div class="card bg-dark border-secondary shadow mb-5">
        <div class="card-header bg-primary text-white border-0">
            <h5 class="m-0 text-uppercase fw-bold"><i class="bi bi-clock-history me-2"></i> Tambah Sejarah Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/saveSejarah') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row text-white-50">
                    <div class="col-md-12 mb-3">
                        <label class="small fw-bold mb-1">JUDUL SEJARAH</label>
                        <input type="text" name="judul_sejarah" class="form-control bg-black text-white border-secondary" placeholder="Masukkan judul sejarah..." required>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="small fw-bold mb-1">KONTEN SEJARAH</label>
                        <textarea name="konten_sejarah" class="form-control bg-black text-white border-secondary" rows="5" placeholder="Tulis isi sejarah secara lengkap..." required></textarea>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="small fw-bold mb-1">GAMBAR SEJARAH</label>
                        <input type="file" name="gambar_sejarah" class="form-control bg-black text-white border-secondary" accept="image/*" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success fw-bold w-100 py-2 shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Simpan Sejarah
                </button>
            </form>
        </div>
    </div>

    <div class="card bg-dark border-secondary shadow">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle m-0 border-secondary">
                <thead class="bg-black text-muted small text-uppercase">
                    <tr>
                        <th width="100">Gambar</th>
                        <th>Judul Sejarah</th>
                        <th>Konten Sejarah</th> <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($list)): foreach ($list as $s): ?>
                        <tr>
                            <td>
                                <img src="<?= base_url('uploads/sejarah/' . $s['gambar_sejarah']) ?>" width="80" class="rounded shadow-sm" onerror="this.src='<?= base_url('assets/img/default-history.jpg') ?>'">
                            </td>
                            <td class="fw-bold text-white"><?= $s['judul_sejarah'] ?></td>
                            <td class="small text-white-50">
                                <?= substr(strip_tags($s['konten_sejarah']), 0, 100) ?>...
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editSejarah<?= $s['id'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="confirmDeleteSejarah('<?= $s['id'] ?>', '<?= addslashes($s['judul_sejarah']) ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editSejarah<?= $s['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg text-white">
                                <div class="modal-content bg-dark border-secondary shadow-lg">
                                    <div class="modal-header bg-warning text-dark border-0">
                                        <h5 class="modal-title fw-bold text-uppercase small"><i class="bi bi-pencil-square"></i> Edit Sejarah</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="<?= base_url('admin/saveSejarah') ?>" method="post" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                        <div class="modal-body p-4 text-start">
                                            <div class="mb-3">
                                                <label class="small fw-bold text-white-50">JUDUL SEJARAH</label>
                                                <input type="text" name="judul_sejarah" class="form-control bg-black text-white border-secondary" value="<?= $s['judul_sejarah'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small fw-bold text-white-50">KONTEN SEJARAH</label>
                                                <textarea name="konten_sejarah" class="form-control bg-black text-white border-secondary" rows="10" required><?= $s['konten_sejarah'] ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small fw-bold text-white-50">GANTI GAMBAR (KOSONGKAN JIKA TETAP)</label>
                                                <input type="file" name="gambar_sejarah" class="form-control bg-black text-white border-secondary" accept="image/*">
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
                        <tr><td colspan="4" class="text-center py-5 text-muted small">Belum ada data sejarah.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // POP-UP BERHASIL
    <?php if (session()->getFlashdata('msg')) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('msg') ?>',
            timer: 2000,
            showConfirmButton: false,
            background: '#1a1a1a',
            color: '#ffffff'
        });
    <?php endif; ?>

    // KONFIRMASI HAPUS
    function confirmDeleteSejarah(id, judul) {
        Swal.fire({
            title: 'Hapus Sejarah?',
            text: "Data '" + judul + "' akan dihapus permanen!",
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
                window.location.href = "<?= site_url('admin/deleteSejarah/') ?>" + id;
            }
        })
    }
</script>
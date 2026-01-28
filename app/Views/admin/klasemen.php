<div class="container-fluid">
    <h3 class="fw-bold text-uppercase border-start border-primary border-4 ps-3 mb-4 text-white">Kelola Klasemen Liga</h3>

    <div class="card bg-dark border-secondary shadow mb-5">
        <div class="card-header bg-primary text-white border-0">
            <h5 class="m-0 text-uppercase fw-bold"><i class="bi bi-trophy-fill me-2"></i> Tambah Tim Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/saveKlasemen') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row text-white-50">
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Nama Tim</label>
                        <input type="text" name="nama_klub" class="form-control bg-black text-white border-secondary" placeholder="Contoh: Persib Bandung" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Logo Tim</label>
                        <input type="file" name="logo_klub" class="form-control bg-black text-white border-secondary" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="row text-center">
                            <div class="col-4">
                                <label class="small fw-bold mb-1 text-uppercase">Win (W)</label>
                                <input type="number" name="menang" class="form-control bg-black text-white border-secondary" value="0" min="0">
                            </div>
                            <div class="col-4">
                                <label class="small fw-bold mb-1 text-uppercase">Draw (D)</label>
                                <input type="number" name="seri" class="form-control bg-black text-white border-secondary" value="0" min="0">
                            </div>
                            <div class="col-4">
                                <label class="small fw-bold mb-1 text-uppercase">Lose (L)</label>
                                <input type="number" name="kalah" class="form-control bg-black text-white border-secondary" value="0" min="0">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-success fw-bold text-uppercase w-100 py-2 mt-2 shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Simpan ke Klasemen
                </button>
            </form>
        </div>
    </div>

    <div class="card bg-dark border-secondary shadow">
        <div class="card-header border-secondary bg-black bg-opacity-25">
            <h5 class="m-0 text-uppercase fw-bold text-white">Tabel Peringkat Liga</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle m-0 text-center">
                <thead class="bg-black text-muted small text-uppercase">
                    <tr>
                        <th width="50">Pos</th>
                        <th class="text-start">Tim</th>
                        <th>Main (P)</th>
                        <th>W</th>
                        <th>D</th>
                        <th>L</th>
                        <th class="text-primary fw-bold">PTS</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($list)): $no = 1; foreach ($list as $k): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="text-start">
                                <img src="<?= base_url('uploads/tim/' . ($k['logo_klub'] ?: 'default-logo.png')) ?>" width="35" height="35" class="me-2 rounded-circle bg-white p-1" onerror="this.src='<?= base_url('assets/img/logo-persib.png') ?>'">
                                <span class="fw-bold text-white text-uppercase"><?= $k['nama_klub'] ?></span>
                            </td>
                            <td><?= $k['main'] ?></td>
                            <td><?= $k['menang'] ?></td>
                            <td><?= $k['seri'] ?></td>
                            <td><?= $k['kalah'] ?></td>
                            <td class="fw-bold text-primary fs-5"><?= $k['poin'] ?></td>
                            <td>
                                <div class="btn-group shadow-sm">
                                    <button class="btn btn-warning btn-sm fw-bold px-3" data-bs-toggle="modal" data-bs-target="#editKlasemen<?= $k['id'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm px-3" onclick="confirmDeleteKlasemen('<?= $k['id'] ?>', '<?= $k['nama_klub'] ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editKlasemen<?= $k['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg text-white">
                                <div class="modal-content bg-dark border-secondary shadow-lg">
                                    <div class="modal-header bg-warning text-dark border-0">
                                        <h5 class="modal-title fw-bold text-uppercase"><i class="bi bi-pencil-square"></i> Edit Data Klasemen</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?= base_url('admin/saveKlasemen') ?>" method="post" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                                        <div class="modal-body bg-dark px-4 py-4 text-start">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Nama Tim</label>
                                                    <input type="text" name="nama_klub" class="form-control bg-black text-white border-secondary" value="<?= $k['nama_klub'] ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Ganti Logo (Kosongkan jika tetap)</label>
                                                    <input type="file" name="logo_klub" class="form-control bg-black text-white border-secondary">
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="row text-center">
                                                        <div class="col-4">
                                                            <label class="small fw-bold text-white-50 mb-1 text-uppercase">Win</label>
                                                            <input type="number" name="menang" class="form-control bg-black text-white border-secondary" value="<?= $k['menang'] ?>" min="0">
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="small fw-bold text-white-50 mb-1 text-uppercase">Draw</label>
                                                            <input type="number" name="seri" class="form-control bg-black text-white border-secondary" value="<?= $k['seri'] ?>" min="0">
                                                        </div>
                                                        <div class="col-4">
                                                            <label class="small fw-bold text-white-50 mb-1 text-uppercase">Lose</label>
                                                            <input type="number" name="kalah" class="form-control bg-black text-white border-secondary" value="<?= $k['kalah'] ?>" min="0">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-secondary bg-black bg-opacity-25">
                                            <button type="button" class="btn btn-outline-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning fw-bold px-4 text-dark">UPDATE KLASEMEN</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="8" class="py-5 text-muted">
                                <i class="bi bi-info-circle fs-2 d-block mb-2"></i>
                                Belum ada data peringkat tim di klasemen.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .form-control:focus { box-shadow: none; border-color: #0d6efd; }
    .modal-header .btn-close { filter: invert(1); }
    .table-hover tbody tr:hover { background-color: rgba(255,255,255,0.05); }
    .modal-dialog { display: flex; align-items: center; min-height: calc(100% - 3.5rem); }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // 1. Pop-up Flash Message
    <?php if (session()->getFlashdata('msg')) : ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('msg') ?>',
            timer: 2500,
            showConfirmButton: false,
            background: '#1a1a1a',
            color: '#ffffff'
        });
    <?php endif; ?>

    // 2. Konfirmasi Hapus Klasemen
    function confirmDeleteKlasemen(id, tim) {
        Swal.fire({
            title: 'Hapus Tim?',
            text: "Tim " + tim + " akan dihapus dari klasemen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            background: '#1a1a1a',
            color: '#ffffff'
        }).then((result) => {
            if (result.isConfirmed) {
                // Gunakan site_url agar menangani index.php secara otomatis
                window.location.href = "<?= site_url('admin/deleteKlasemen/') ?>" + id;
            }
        })
    }
</script>
<div class="container-fluid">
    <h3 class="fw-bold text-uppercase border-start border-primary border-4 ps-3 mb-4 text-white">Kelola Jadwal Pertandingan</h3>

    <div class="card bg-dark border-secondary shadow mb-5">
        <div class="card-header bg-primary text-white border-0">
            <h5 class="m-0 text-uppercase fw-bold"><i class="bi bi-calendar-plus me-2"></i> Tambahkan Jadwal Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/saveJadwal') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="row text-white-50">
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Tim Lawan</label>
                        <input type="text" name="lawan" class="form-control bg-black text-white border-secondary" placeholder="Contoh: Persija Jakarta" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Logo Lawan (PNG/JPG)</label>
                        <input type="file" name="logo_lawan" class="form-control bg-black text-white border-secondary" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Skor (Format: 0 - 0)</label>
                        <input type="text" name="skor" class="form-control bg-black text-white border-primary" placeholder="Kosongkan jika belum tanding">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Tanggal & Jam</label>
                        <input type="datetime-local" name="tanggal" class="form-control bg-black text-white border-secondary custom-picker" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Stadion</label>
                        <input type="text" name="stadion" class="form-control bg-black text-white border-secondary" placeholder="GBLA / Si Jalak Harupat">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1 text-uppercase">Status Laga Persib</label>
                        <select name="kandang_tandang" class="form-select bg-black text-white border-secondary">
                            <option value="1">KANDANG (HOME)</option>
                            <option value="0">TANDANG (AWAY)</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success fw-bold text-uppercase w-100 py-2 mt-2 shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Publikasikan Jadwal
                </button>
            </form>
        </div>
    </div>

    <div class="card bg-dark border-secondary shadow">
        <div class="card-header border-secondary bg-black bg-opacity-25">
            <h5 class="m-0 text-uppercase fw-bold text-white">Daftar Pertandingan Terdaftar</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle m-0">
                <thead class="bg-black text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4" width="80">Logo</th>
                        <th>Tim Lawan</th>
                        <th>Skor</th>
                        <th>Waktu & Lokasi</th>
                        <th>Status</th>
                        <th class="text-center" width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jadwal)): foreach ($jadwal as $j): 
                        $isPast = strtotime($j['tanggal']) < time();
                    ?>
                        <tr>
                            <td class="ps-4">
                                <img src="<?= base_url('uploads/tim/' . $j['logo_lawan']) ?>" width="40" height="40" class="rounded-circle border border-secondary p-1 bg-black shadow-sm" onerror="this.src='<?= base_url('assets/img/logo-persib.png') ?>'">
                            </td>
                            <td><div class="fw-bold text-uppercase text-white"><?= $j['lawan'] ?></div></td>
                            <td>
                                <?php if(!empty($j['skor'])): ?>
                                    <span class="badge bg-success fs-6 shadow-sm"><?= $j['skor'] ?></span>
                                <?php else: ?>
                                    <span class="text-muted small italic">Coming Soon</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 fw-bold">
                                        <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($j['tanggal'])) ?>
                                    </span>
                                </div>
                                <div class="small <?= $isPast ? 'text-danger' : 'text-info' ?> fw-bold mb-1">
                                    <i class="bi bi-clock me-1"></i> <?= date('H:i', strtotime($j['tanggal'])) ?> WIB
                                    <?php if($isPast && empty($j['skor'])): ?>
                                        <span class="ms-1 badge bg-danger p-1" style="font-size: 8px;">UPLOAD SKOR!</span>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-muted italic">
                                    <i class="bi bi-geo-alt-fill me-1"></i><?= $j['stadion'] ?: '-' ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $j['kandang_tandang'] == 1 ? 'bg-primary' : 'bg-secondary' ?> px-3">
                                    <?= $j['kandang_tandang'] == 1 ? 'HOME' : 'AWAY' ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <button class="btn btn-warning btn-sm px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#editModal<?= $j['id'] ?>">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm px-3" onclick="confirmDelete('<?= $j['id'] ?>', '<?= $j['lawan'] ?>')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editModal<?= $j['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg text-white">
                                <div class="modal-content bg-dark border-secondary shadow-lg">
                                    <div class="modal-header bg-warning text-dark border-0">
                                        <h5 class="modal-title fw-bold text-uppercase"><i class="bi bi-pencil-square"></i> Edit Jadwal & Skor</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?= base_url('admin/saveJadwal') ?>" method="post" enctype="multipart/form-data">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $j['id'] ?>">
                                        <div class="modal-body bg-dark px-4 py-4 text-start">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Tim Lawan</label>
                                                    <input type="text" name="lawan" class="form-control bg-black text-white border-secondary" value="<?= $j['lawan'] ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Update Skor</label>
                                                    <input type="text" name="skor" class="form-control bg-black text-warning border-warning fw-bold" value="<?= $j['skor'] ?>" placeholder="Contoh: 1 - 0">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Ganti Logo</label>
                                                    <input type="file" name="logo_lawan" class="form-control bg-black text-white border-secondary">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Tanggal & Jam</label>
                                                    <input type="datetime-local" name="tanggal" class="form-control bg-black text-white border-secondary custom-picker" value="<?= date('Y-m-d\TH:i', strtotime($j['tanggal'])) ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Stadion</label>
                                                    <input type="text" name="stadion" class="form-control bg-black text-white border-secondary" value="<?= $j['stadion'] ?>">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="small fw-bold text-white-50 mb-1 text-uppercase">Status Laga Persib</label>
                                                    <select name="kandang_tandang" class="form-select bg-black text-white border-secondary">
                                                        <option value="1" <?= $j['kandang_tandang'] == 1 ? 'selected' : '' ?>>KANDANG (HOME)</option>
                                                        <option value="0" <?= $j['kandang_tandang'] == 0 ? 'selected' : '' ?>>TANDANG (AWAY)</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-secondary bg-black bg-opacity-25">
                                            <button type="button" class="btn btn-outline-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning fw-bold px-4 text-dark">SIMPAN PERUBAHAN</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted italic">Belum ada jadwal pertandingan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .form-control:focus, .form-select:focus { box-shadow: none; border-color: #0d6efd; }
    .modal-header .btn-close { filter: invert(1); }
    .table-hover tbody tr:hover { background-color: rgba(255,255,255,0.02); }
    .modal-dialog { display: flex; align-items: center; min-height: calc(100% - 3.5rem); }
    .bg-opacity-10 { background-color: rgba(13, 110, 253, 0.1) !important; }

    /* CSS Agar Date Picker Tema Dark */
    input[type="datetime-local"] { color-scheme: dark; }
    .custom-picker::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Trigger Date Picker saat input diklik (di mana saja dalam kotak input)
    document.querySelectorAll('.custom-picker').forEach(input => {
        input.addEventListener('click', function() {
            this.showPicker();
        });
    });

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

    function confirmDelete(id, lawan) {
        Swal.fire({
            title: 'Hapus Jadwal?',
            text: "Laga melawan " + lawan + " akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            background: '#1a1a1a',
            color: '#ffffff'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?= site_url('admin/deleteJadwal') ?>/" + id;
            }
        })
    }
</script>
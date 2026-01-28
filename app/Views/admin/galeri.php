<div class="container-fluid">
    <h3 class="fw-bold text-uppercase border-start border-primary border-4 ps-3 mb-4 text-white">
        <?= isset($edit) ? 'Edit Foto Galeri' : 'Kelola Galeri Foto' ?>
    </h3>

    <div class="card bg-dark border-secondary shadow mb-5">
        <div class="card-header <?= isset($edit) ? 'bg-warning' : 'bg-primary' ?> text-dark border-0">
            <h5 class="m-0 text-uppercase fw-bold text-white">
                <i class="bi <?= isset($edit) ? 'bi-pencil-square' : 'bi-plus-circle' ?> me-2"></i>
                <?= isset($edit) ? 'Update Data Foto' : 'Tambah Foto Baru' ?>
            </h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/saveGaleri') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <input type="hidden" name="id" value="<?= isset($edit) ? $edit['id'] : '' ?>">

                <div class="row text-white-50">
                    <div class="col-md-5 mb-3">
                        <label class="small fw-bold mb-1">NAMA / JUDUL GAMBAR</label>
                        <input type="text" name="nama_gambar" class="form-control bg-black text-white border-secondary" 
                               value="<?= isset($edit) ? $edit['nama_gambar'] : '' ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="small fw-bold mb-1">KATEGORI FOTO</label>
                        <select name="kategori" class="form-select bg-black text-white border-secondary">
                            <?php $kat = isset($edit) ? $edit['kategori'] : ''; ?>
                            <option value="Tim" <?= $kat == 'Tim' ? 'selected' : '' ?>>Tim</option>
                            <option value="Berita" <?= $kat == 'Berita' ? 'selected' : '' ?>>Berita</option>
                            <option value="Mitra" <?= $kat == 'Mitra' ? 'selected' : '' ?>>Mitra</option>
                            <option value="Background" <?= $kat == 'Background' ? 'selected' : '' ?>>Background</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="small fw-bold mb-1">FILE GAMBAR <?= isset($edit) ? '<span class="text-warning">(Biarkan kosong jika tidak ganti)</span>' : '' ?></label>
                        <input type="file" name="file_gambar" class="form-control bg-black text-white border-secondary" accept="image/*" <?= isset($edit) ? '' : 'required' ?>>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn <?= isset($edit) ? 'btn-warning' : 'btn-success' ?> fw-bold text-uppercase w-100 py-2">
                        <?= isset($edit) ? 'Simpan Perubahan' : 'Publikasikan Foto' ?>
                    </button>
                    <?php if(isset($edit)): ?>
                        <a href="<?= base_url('admin/galeri') ?>" class="btn btn-secondary fw-bold py-2">BATAL</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($list)): foreach ($list as $g): ?>
            <div class="col-md-3 mb-4">
                <div class="card bg-dark border-secondary h-100 shadow-sm text-center p-3 gallery-card">
                    <span class="badge bg-primary mb-2 mx-auto"><?= $g['kategori'] ?></span>
                    <div class="bg-white rounded p-2 mb-3 d-flex align-items-center justify-content-center" style="height: 150px;">
                        <img src="<?= base_url('assets/img/galeri/' . $g['nama_file']) ?>" class="img-fluid" style="max-height: 100%;">
                    </div>
                    <h6 class="fw-bold text-white mb-3 text-uppercase small text-truncate"><?= $g['nama_gambar'] ?></h6>
                    <div class="btn-group w-100 shadow-sm mt-auto">
                        <a href="<?= base_url('admin/galeri/edit/' . $g['id']) ?>" class="btn btn-warning btn-sm fw-bold">
                            <i class="bi bi-pencil-square text-dark"></i>
                        </a>
                        <button class="btn btn-outline-danger btn-sm" onclick="confirmDeleteGaleri('<?= $g['id'] ?>', '<?= addslashes($g['nama_gambar']) ?>')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div class="col-12 text-center text-muted py-5 card bg-dark border-secondary">Belum ada foto.</div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDeleteGaleri(id, nama) {
    Swal.fire({
        title: 'Hapus Foto?',
        text: "Anda akan menghapus '" + nama + "'. Tindakan ini tidak bisa dibatalkan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        background: '#1a1a1a',
        color: '#ffffff'
    }).then((result) => {
        if (result.isConfirmed) {
            // PERHATIKAN BARIS INI: Pastikan ada slash (/) setelah deleteGaleri
            window.location.href = "<?= base_url('admin/deleteGaleri') ?>/" + id;
        }
    })
}
</script>
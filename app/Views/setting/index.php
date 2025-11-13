<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<div class="container-fluid px-0">
    <h4 class="mb-4 text-gray-800">Pengaturan Toko & Struk</h4>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-check-circle me-2"></i> <?= session()->getFlashdata('pesan'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 fw-bold text-primary"><i class="fa-solid fa-store me-2"></i> Profil Toko</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('setting/update') ?>" method="post">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Toko (Judul Struk)</label>
                            <input type="text" name="nama_toko" class="form-control" value="<?= $toko['nama_toko'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= $toko['alamat'] ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">No. Telepon / Footer</label>
                            <input type="text" name="no_telp" class="form-control" value="<?= $toko['no_telp'] ?>" required>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary fw-bold">
                                <i class="fa-solid fa-save me-2"></i> SIMPAN PERUBAHAN
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow border-0 bg-light">
                <div class="card-header bg-secondary text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fa-solid fa-eye me-2"></i> Preview Struk</h6>
                </div>
                <div class="card-body text-center">
                    <div class="bg-white p-4 shadow-sm d-inline-block text-start" style="width: 300px; font-family: 'Courier New', Courier, monospace; font-size: 12px;">
                        <div class="text-center mb-2">
                            <h5 class="fw-bold m-0 mb-1"><?= $toko['nama_toko'] ?></h5>
                            <small class="d-block"><?= $toko['alamat'] ?></small>
                            <small class="d-block">Telp: <?= $toko['no_telp'] ?></small>
                        </div>
                        <div class="border-bottom border-dark my-2 border-dashed" style="border-style: dashed;"></div>
                        <div>Faktur: INV-CONTOH-01</div>
                        <div>Tanggal: <?= date('d/m/Y H:i') ?></div>
                        <div class="border-bottom border-dark my-2 border-dashed" style="border-style: dashed;"></div>
                        <div class="d-flex justify-content-between">
                            <span>Contoh Barang</span>
                            <span>Rp 50.000</span>
                        </div>
                        <div class="d-flex justify-content-between text-muted">
                            <small>1 x 50.000</small>
                            <small>50.000</small>
                        </div>
                        <div class="border-bottom border-dark my-2 border-dashed" style="border-style: dashed;"></div>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>TOTAL</span>
                            <span>Rp 50.000</span>
                        </div>
                        <div class="text-center mt-3">
                            <small>Terima Kasih</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<div class="container-fluid p-0">

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #6c5ce7, #a29bfe);">
                <div class="card-body p-5">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold">Halo, <?= session()->get('nama') ?>! 👋</h2>
                            <p class="fs-5 opacity-75 mb-4">Selamat bertugas. Sistem siap digunakan untuk melayani transaksi.</p>
                            
                            <a href="<?= base_url('kasir') ?>" class="btn btn-light text-primary fw-bold btn-lg shadow px-5 rounded-pill">
                                <i class="fa-solid fa-cash-register me-2"></i> BUKA MESIN KASIR
                            </a>
                        </div>
                        <div class="col-md-4 text-end d-none d-md-block">
                            <i class="fa-solid fa-store fa-10x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <a href="<?= base_url('kasir') ?>" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 hover-scale">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle p-4 me-3">
                            <i class="fa-solid fa-basket-shopping fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Transaksi Penjualan</h5>
                            <small class="text-muted">Masuk ke mode Kasir/POS untuk melayani pelanggan.</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="<?= base_url('barang') ?>" class="text-decoration-none">
                <div class="card shadow-sm border-0 h-100 hover-scale">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-4 me-3">
                            <i class="fa-solid fa-box-open fa-2x"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Cek Stok Barang</h5>
                            <small class="text-muted">Lihat ketersediaan stok barang di gudang.</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

</div>

<style>
    .hover-scale { transition: transform 0.3s; }
    .hover-scale:hover { transform: translateY(-5px); }
</style>

<?= $this->endSection() ?>
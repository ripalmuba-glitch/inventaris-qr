<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* ANIMASI DAN STYLING KARTU (Sama seperti sebelumnya) */
    @keyframes fadeInUp { from { opacity: 0; transform: translate3d(0, 40px, 0); } to { opacity: 1; transform: translate3d(0, 0, 0); } }
    .animate-fade { animation: fadeInUp 0.8s ease-out; }
    .delay-1 { animation-delay: 0.1s; } .delay-2 { animation-delay: 0.2s; } .delay-3 { animation-delay: 0.3s; }

    .card-modern { border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); transition: all 0.3s ease; background: #fff; overflow: hidden; position: relative; }
    .card-modern:hover { transform: translateY(-5px) scale(1.01); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }

    .bg-gradient-blue { background: linear-gradient(135deg, #0984e3 0%, #74b9ff 100%); color: white; }
    .bg-gradient-red { background: linear-gradient(135deg, #d63031 0%, #ff7675 100%); color: white; }
    .bg-gradient-green { background: linear-gradient(135deg, #00b894 0%, #55efc4 100%); color: white; }
    .bg-gradient-orange { background: linear-gradient(135deg, #e17055 0%, #fab1a0 100%); color: white; }

    .card-icon-bg { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.15; transform: rotate(-15deg); }
    
    .welcome-banner { background: linear-gradient(to right, #6c5ce7, #a29bfe); color: white; border-radius: 15px; padding: 30px; position: relative; overflow: hidden; }
    .welcome-decoration { position: absolute; right: 20px; bottom: -20px; opacity: 0.3; font-size: 8rem; }
</style>

<div class="container-fluid p-0">

    <div class="row mb-4 animate-fade">
        <div class="col-12">
            <div class="welcome-banner shadow-sm">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-1">Halo, <?= session()->get('nama') ?>! 👋</h2>
                        <p class="mb-3 opacity-75">Selamat datang di Panel Kontrol. Berikut adalah ringkasan data real-time gudang Anda.</p>
                        <a href="<?= base_url('kasir') ?>" class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm">
                            <i class="fa-solid fa-cash-register me-2"></i> Buka Kasir
                        </a>
                    </div>
                    <div class="col-md-4 d-none d-md-block text-end">
                        <div class="h1 fw-bold opacity-50 mb-0"><?= date('H:i') ?></div>
                        <div class="h6 opacity-75"><?= date('l, d F Y') ?></div>
                    </div>
                </div>
                <i class="fa-solid fa-warehouse welcome-decoration"></i>
            </div>
        </div>
    </div>

    <?php if($stokKritis > 0): ?>
    <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center animate-fade delay-1 mb-4" role="alert">
        <div class="bg-white text-danger rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
            <i class="fa-solid fa-bell fa-lg"></i>
        </div>
        <div>
            <strong class="d-block">Perhatian!</strong>
            <small>Ada <strong><?= $stokKritis ?></strong> barang dengan stok menipis (< 10). Segera lakukan restock.</small>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3 animate-fade delay-1">
            <div class="card card-modern bg-gradient-blue h-100">
                <div class="card-body">
                    <h6 class="text-uppercase mb-2 opacity-75 fw-bold" style="font-size: 12px;">Total Barang</h6>
                    <div class="d-flex align-items-center">
                        <h2 class="mb-0 fw-bold display-5"><?= $totalBarang ?></h2>
                    </div>
                    <small class="opacity-75 mt-2 d-block">Item terdaftar di database</small>
                    <i class="fa-solid fa-box-open card-icon-bg"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 animate-fade delay-2">
            <div class="card card-modern bg-gradient-red h-100">
                <div class="card-body">
                    <h6 class="text-uppercase mb-2 opacity-75 fw-bold" style="font-size: 12px;">Stok Kritis</h6>
                    <div class="d-flex align-items-center">
                        <h2 class="mb-0 fw-bold display-5"><?= $stokKritis ?></h2>
                    </div>
                    <small class="opacity-75 mt-2 d-block">Perlu tindakan segera</small>
                    <i class="fa-solid fa-triangle-exclamation card-icon-bg"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 animate-fade delay-3">
            <div class="card card-modern bg-gradient-green h-100">
                <div class="card-body">
                    <h6 class="text-uppercase mb-2 opacity-75 fw-bold" style="font-size: 12px;">Barang Masuk</h6>
                    <div class="d-flex align-items-center">
                        <h2 class="mb-0 fw-bold display-5"><?= $masukHariIni ?></h2>
                        <span class="badge bg-white text-success ms-3 shadow-sm">Hari Ini</span>
                    </div>
                    <small class="opacity-75 mt-2 d-block">Unit barang restock</small>
                    <i class="fa-solid fa-dolly card-icon-bg"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3 animate-fade delay-3">
            <div class="card card-modern bg-gradient-orange h-100">
                <div class="card-body">
                    <h6 class="text-uppercase mb-2 opacity-75 fw-bold" style="font-size: 12px;">Barang Keluar</h6>
                    <div class="d-flex align-items-center">
                        <h2 class="mb-0 fw-bold display-5"><?= $keluarHariIni ?></h2>
                        <span class="badge bg-white text-warning ms-3 shadow-sm">Hari Ini</span>
                    </div>
                    <small class="opacity-75 mt-2 d-block">Unit terjual ke pelanggan</small>
                    <i class="fa-solid fa-truck-ramp-box card-icon-bg"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-8 mb-4 mb-lg-0 animate-fade delay-2">
            <div class="card card-modern h-100">
                <div class="card-header bg-white border-0 pt-4 ps-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Statistik 7 Hari Terakhir</h5>
                </div>
                <div class="card-body">
                    <canvas id="chartTransaksi" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 animate-fade delay-3">
            <div class="card card-modern h-100">
                <div class="card-header bg-white border-0 pt-4 ps-4 pb-0">
                    <h5 class="fw-bold mb-0">Komposisi Kategori</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="width: 85%;">
                        <canvas id="chartKategori"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row animate-fade delay-3">
        <div class="col-12">
            <div class="card card-modern">
                <div class="card-header bg-white border-0 pt-4 ps-4 d-flex justify-content-between">
                    <h5 class="fw-bold"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i>Aktivitas Terbaru</h5>
                    <a href="<?= base_url('laporan') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary small">
                                <tr>
                                    <th class="ps-4">Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th>Status</th>
                                    <th>Jumlah</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($recentActivity)): ?>
                                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada aktivitas transaksi.</td></tr>
                                <?php else: ?>
                                    <?php foreach($recentActivity as $act): ?>
                                    <tr>
                                        <td class="ps-4"><small class="text-muted"><?= date('d M Y, H:i', strtotime($act['tanggal'])) ?></small></td>
                                        <td class="fw-bold"><?= $act['nama_barang'] ?></td>
                                        <td>
                                            <?php if($act['jenis_transaksi'] == 'masuk'): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 rounded-pill">Masuk</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 rounded-pill">Keluar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="fw-bold"><?= $act['jumlah'] ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="https://ui-avatars.com/api/?name=<?= $act['nama_lengkap'] ?>&size=25&background=random" class="rounded-circle me-2">
                                                <small><?= $act['nama_lengkap'] ?></small>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // Ambil Data dari PHP Controller
        const labels = <?= json_encode($chartLabels) ?>;
        const dataMasuk = <?= json_encode($chartMasuk) ?>;
        const dataKeluar = <?= json_encode($chartKeluar) ?>;
        
        const pieLabels = <?= json_encode($pieLabels) ?>;
        const pieData = <?= json_encode($pieData) ?>;

        // 1. Grafik Transaksi (Line Chart)
        const ctx = document.getElementById('chartTransaksi').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Barang Masuk',
                    data: dataMasuk,
                    borderColor: '#00b894',
                    backgroundColor: 'rgba(0, 184, 148, 0.1)',
                    tension: 0.4, 
                    fill: true
                }, {
                    label: 'Barang Keluar',
                    data: dataKeluar,
                    borderColor: '#e17055',
                    backgroundColor: 'rgba(225, 112, 85, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                }
            }
        });

        // 2. Grafik Kategori (Doughnut Chart)
        const ctxPie = document.getElementById('chartKategori').getContext('2d');
        
        // Warna-warni Pie Chart
        const pieColors = ['#0984e3', '#00b894', '#fdcb6e', '#636e72', '#e17055', '#a29bfe'];

        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: pieLabels,
                datasets: [{
                    data: pieData,
                    backgroundColor: pieColors,
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                cutout: '75%',
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 10 } } }
            }
        });
    });
</script>

<?= $this->endSection() ?>
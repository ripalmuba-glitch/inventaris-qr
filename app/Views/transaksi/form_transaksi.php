<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div class="container-fluid px-0">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-gray-800">Transaksi Barang <?= $jenis ?></h4>
        <a href="<?= base_url('barang') ?>" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Kembali ke Stok</a>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-check-circle me-2"></i> <?= session()->getFlashdata('pesan'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <?= session()->getFlashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-5 mb-4">
            <div class="card shadow border-0">
                <div class="card-header py-3 bg-<?= $jenis == 'Masuk' ? 'success' : 'warning' ?> text-white">
                    <h6 class="m-0 fw-bold"><i class="fa-solid fa-camera"></i> Scan QR Code</h6>
                </div>
                <div class="card-body text-center">
                    <div id="reader" style="width: 100%; border-radius: 10px; overflow: hidden;"></div>
                    <small class="text-muted mt-2 d-block">Arahkan kamera ke QR Code Barang</small>
                    
                    <hr>

                    <form action="<?= base_url('transaksi/simpan') ?>" method="post">
                        <input type="hidden" name="jenis_transaksi" value="<?= $jenis ?>">
                        <input type="hidden" name="barang_id" id="barang_id"> <div class="mb-3 text-start">
                            <label class="form-label fw-bold">Kode Barang (Scan/Ketik)</label>
                            <div class="input-group">
                                <input type="text" name="kode_barang" id="kode_barang" class="form-control" placeholder="Scan QR atau ketik kode..." required>
                                <button type="button" class="btn btn-primary" id="btn-cari"><i class="fa-solid fa-magnifying-glass"></i></button>
                            </div>
                        </div>

                        <div class="alert alert-info d-none" id="info-barang">
                            <strong>Barang Ditemukan:</strong><br>
                            <span id="nama_barang_display" class="fw-bold fs-5"></span><br>
                            Stok Saat Ini: <span id="stok_display" class="badge bg-secondary">0</span>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label fw-bold">Jumlah <?= $jenis ?></label>
                            <input type="number" name="jumlah" class="form-control form-control-lg" min="1" value="1" required>
                        </div>

                        <div class="mb-3 text-start">
                            <label class="form-label">Keterangan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Contoh: Supplier PT ABC..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-<?= $jenis == 'Masuk' ? 'success' : 'warning' ?> w-100 py-2 fw-bold">
                            <i class="fa-solid fa-save"></i> SIMPAN TRANSAKSI
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow border-0">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 fw-bold text-primary">Riwayat <?= $jenis ?> Terakhir</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped datatable text-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode</th>
                                    <th>Barang</th>
                                    <th>Jml</th>
                                    <th>Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($riwayat as $r): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= $r['kode_barang'] ?></span></td>
                                    <td><?= $r['nama_barang'] ?></td>
                                    <td class="fw-bold text-<?= $jenis == 'Masuk' ? 'success' : 'danger' ?>">
                                        <?= $jenis == 'Masuk' ? '+' : '-' ?><?= $r['jumlah'] ?>
                                    </td>
                                    <td><?= $r['nama_lengkap'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    // ==============================
    // 1. LOGIKA SCANNER QR CODE
    // ==============================
    function onScanSuccess(decodedText, decodedResult) {
        // 1. Masukkan hasil scan ke kolom input
        $('#kode_barang').val(decodedText);
        
        // 2. Mainkan Audio Beep (Opsional)
        let audio = new Audio('https://media.geeksforgeeks.org/wp-content/uploads/20190531135120/beep.mp3');
        audio.play();

        // 3. Panggil fungsi pencarian barang otomatis
        cariBarang(decodedText);
    }

    // Inisialisasi Scanner
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", 
        { fps: 10, qrbox: {width: 250, height: 250} },
        /* verbose= */ false
    );
    html5QrcodeScanner.render(onScanSuccess);


    // ==============================
    // 2. LOGIKA PENCARIAN BARANG (AJAX)
    // ==============================
    
    // Jika tombol cari diklik
    $('#btn-cari').click(function(){
        let kode = $('#kode_barang').val();
        cariBarang(kode);
    });

    // Jika enter ditekan di kolom kode
    $('#kode_barang').keypress(function(e){
        if(e.which == 13) { // Enter key
            e.preventDefault();
            cariBarang($(this).val());
        }
    });

    function cariBarang(kode) {
        if(kode == '') return;

        $.ajax({
            url: "<?= base_url('transaksi/getBarangByKode') ?>",
            type: "POST",
            data: { kode_barang: kode },
            dataType: "JSON",
            success: function(response) {
                if(response.success) {
                    // Barang Ditemukan
                    let barang = response.data;
                    
                    $('#barang_id').val(barang.id); // Isi Hidden ID
                    $('#nama_barang_display').text(barang.nama_barang);
                    $('#stok_display').text(barang.stok);
                    
                    // Tampilkan Info Box
                    $('#info-barang').removeClass('d-none').addClass('d-block');
                    
                    // Reset scanner agar tidak scan berulang-ulang
                    // html5QrcodeScanner.clear(); (Opsional: Matikan kamera setelah scan)
                } else {
                    // Barang Tidak Ada
                    alert('Barang tidak ditemukan di sistem!');
                    $('#kode_barang').val('');
                    $('#info-barang').addClass('d-none');
                }
            },
            error: function() {
                alert('Terjadi kesalahan koneksi!');
            }
        });
    }
</script>
<?= $this->endSection() ?>
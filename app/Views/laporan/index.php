<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<div class="container-fluid px-0">
    <h4 class="mb-4 text-gray-800">Laporan & Rekap Transaksi</h4>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fa-solid fa-filter"></i> Filter Laporan</h6>
                </div>
                <div class="card-body">
                    <form id="form-laporan" action="<?= base_url('laporan/cetak') ?>" method="post" target="_blank">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" value="<?= date('Y-m-01') ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-info text-white fw-bold" onclick="tampilPreview()">
                                <i class="fa-solid fa-eye me-2"></i> TAMPILKAN PREVIEW
                            </button>
                            
                            <button type="submit" class="btn btn-danger fw-bold">
                                <i class="fa-solid fa-file-pdf me-2"></i> CETAK PDF
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark"><i class="fa-solid fa-table me-2"></i> Preview Data</h6>
                    <span class="badge bg-secondary" id="label-periode">Menunggu Filter...</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Tanggal</th>
                                    <th>Barang</th>
                                    <th class="text-center">Jenis</th>
                                    <th class="text-center">Jml</th>
                                    <th>Admin</th>
                                </tr>
                            </thead>
                            <tbody id="tabel-body">
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-magnifying-glass fa-3x mb-3 opacity-25"></i>
                                        <p>Silakan pilih tanggal dan klik "Tampilkan Preview"</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-muted small">
                    * Data yang ditampilkan adalah data real-time dari database.
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    function tampilPreview() {
        // 1. Ambil Nilai Tanggal
        let tglAwal = $('#tgl_awal').val();
        let tglAkhir = $('#tgl_akhir').val();

        // Validasi sederhana
        if(tglAwal == '' || tglAkhir == '') {
            alert('Harap isi kedua tanggal!');
            return;
        }

        // 2. Ubah Label Status
        $('#label-periode').text('Memuat Data...');
        $('#tabel-body').html('<tr><td colspan="5" class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Mengambil data...</p></td></tr>');

        // 3. Request AJAX ke Controller
        $.ajax({
            url: "<?= base_url('laporan/tampil_data') ?>",
            type: "POST",
            data: {
                tgl_awal: tglAwal,
                tgl_akhir: tglAkhir
            },
            dataType: "JSON",
            success: function(response) {
                if(response.success) {
                    let html = '';
                    let data = response.data;

                    if(data.length > 0) {
                        // Looping Data
                        $.each(data, function(i, val) {
                            // Format Tanggal Indonesia
                            let date = new Date(val.tanggal);
                            let tglIndo = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

                            // Badge Warna Jenis
                            let badge = val.jenis_transaksi == 'masuk' 
                                ? '<span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Masuk</span>' 
                                : '<span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Keluar</span>';

                            let icon = val.jenis_transaksi == 'masuk' ? '+' : '-';
                            let color = val.jenis_transaksi == 'masuk' ? 'text-success' : 'text-danger';

                            html += `<tr>
                                <td class="ps-4 fw-bold">${tglIndo}</td>
                                <td>
                                    <div class="fw-bold text-dark">${val.nama_barang}</div>
                                    <small class="text-muted" style="font-size: 11px;">${val.kode_barang}</small>
                                </td>
                                <td class="text-center">${badge}</td>
                                <td class="text-center fw-bold ${color}">${icon}${val.jumlah}</td>
                                <td><small>${val.nama_lengkap}</small></td>
                            </tr>`;
                        });
                        
                        $('#label-periode').removeClass('bg-secondary').addClass('bg-success').text('Data Ditemukan: ' + data.length + ' Baris');
                    
                    } else {
                        // Data Kosong
                        html = `<tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fa-regular fa-folder-open fa-3x mb-3 opacity-25"></i>
                                <p>Tidak ada transaksi pada periode ini.</p>
                            </td>
                        </tr>`;
                        $('#label-periode').removeClass('bg-success').addClass('bg-secondary').text('0 Data');
                    }

                    // Tempel ke Tabel
                    $('#tabel-body').html(html);
                }
            },
            error: function() {
                alert('Gagal mengambil data!');
                $('#label-periode').text('Error');
            }
        });
    }
</script>
<?= $this->endSection() ?>
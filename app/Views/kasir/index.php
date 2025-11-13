<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .pos-container { height: calc(100vh - 80px); overflow: hidden; }
    .left-panel { height: 100%; overflow-y: auto; background: #fff; border-right: 1px solid #e3e6f0; padding: 20px; }
    .right-panel { height: 100%; background: #f8f9fc; display: flex; flex-direction: column; }
    #reader { width: 100%; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: 2px solid #3b82f6; background: #000; }
    .cart-scroll { flex-grow: 1; overflow-y: auto; padding: 20px; }
    .total-section { background: #fff; padding: 25px; box-shadow: 0 -5px 20px rgba(0,0,0,0.05); z-index: 10; }
</style>

<div class="container-fluid px-0">
    <div class="row g-0 pos-container">
        
        <div class="col-lg-5 left-panel">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-dark m-0"><i class="fa-solid fa-cash-register text-primary"></i> POS System</h4>
                <div class="btn-group btn-group-sm" role="group">
                    <input type="radio" class="btn-check" name="jenis_trx" id="mode_keluar" value="keluar" checked onclick="setMode('keluar')">
                    <label class="btn btn-outline-danger fw-bold" for="mode_keluar">PENJUALAN</label>
                    <input type="radio" class="btn-check" name="jenis_trx" id="mode_masuk" value="masuk" onclick="setMode('masuk')">
                    <label class="btn btn-outline-success fw-bold" for="mode_masuk">RESTOCK</label>
                </div>
            </div>

            <div class="mb-4 position-relative">
                <div id="reader"></div>
                <div id="camera-placeholder" class="text-center p-5 bg-light rounded border dashed border-2">
                    <i class="fa-solid fa-camera fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">Kamera Non-Aktif</p>
                    <button class="btn btn-primary mt-3" onclick="startCamera()">
                        <i class="fa-solid fa-power-off me-2"></i> Aktifkan Kamera
                    </button>
                </div>
                <button id="stop-camera-btn" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-3 d-none shadow" onclick="stopCamera()">Stop</button>
            </div>

            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <label class="fw-bold small text-secondary mb-2">INPUT MANUAL</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-keyboard text-muted"></i></span>
                        <input type="text" id="kode_input" class="form-control border-start-0" placeholder="Ketik kode barang..." autofocus>
                        <button class="btn btn-dark" onclick="cariBarangManual()">ENTER</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 right-panel">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 bg-white border-bottom">
                <div>
                    <h5 class="fw-bold m-0">Keranjang Belanja</h5>
                    <small class="text-muted">Faktur: <span class="fw-bold text-dark"><?= $no_faktur ?></span></small>
                </div>
                <button class="btn btn-outline-danger btn-sm" onclick="resetCart()">Reset</button>
            </div>

            <div class="cart-scroll">
                <table class="table table-hover align-middle">
                    <thead class="table-light sticky-top">
                        <tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr>
                    </thead>
                    <tbody id="cart-body"></tbody>
                </table>
            </div>

            <div class="total-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="h5 fw-bold m-0">GRAND TOTAL</span>
                    <span class="h3 fw-bold text-primary m-0" id="grand-total">Rp 0</span>
                </div>
                <button class="btn btn-success w-100 py-3 fw-bold fs-5 shadow-sm" onclick="bukaModalBayar()">
                    <i class="fa-regular fa-credit-card me-2"></i> BAYAR SEKARANG
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-wallet me-2"></i> Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <small class="text-muted text-uppercase fw-bold">Total Yang Harus Dibayar</small>
                    <h1 class="fw-bold text-success" id="modal-total-display">Rp 0</h1>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Uang Diterima (Tunai)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text">Rp</span>
                        <input type="number" id="input-bayar" class="form-control fw-bold" placeholder="0" oninput="hitungKembalian()">
                    </div>
                </div>

                <div class="alert alert-secondary text-center mb-0">
                    <small class="fw-bold">KEMBALIAN</small>
                    <h3 class="fw-bold m-0" id="text-kembalian">Rp 0</h3>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary fw-bold px-4" id="btn-simpan-transaksi" onclick="prosesSimpan()" disabled>
                    <i class="fa-solid fa-print me-2"></i> SIMPAN & CETAK
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    let keranjang = [];
    let noFaktur = "<?= $no_faktur ?>";
    let html5QrcodeScanner = null;
    let totalBelanja = 0;
    const beepSound = new Audio("https://www.soundjay.com/buttons/sounds/button-3.mp3");

    // 1. LOGIKA HITUNG KEMBALIAN (REALTIME)
    function bukaModalBayar() {
        if(keranjang.length === 0) {
            Swal.fire('Keranjang Kosong', 'Scan barang dulu!', 'warning');
            return;
        }
        
        // Tampilkan Modal
        $('#modal-total-display').text('Rp ' + totalBelanja.toLocaleString('id-ID'));
        $('#input-bayar').val(''); // Reset input
        $('#text-kembalian').text('Rp 0');
        $('#btn-simpan-transaksi').prop('disabled', true);
        
        $('#modalBayar').modal('show');
        
        // Otomatis fokus ke input uang setelah modal muncul
        setTimeout(() => { $('#input-bayar').focus(); }, 500);
    }

    function hitungKembalian() {
        let bayar = parseInt($('#input-bayar').val()) || 0;
        let kembali = bayar - totalBelanja;

        // Format Rupiah
        $('#text-kembalian').text('Rp ' + kembali.toLocaleString('id-ID'));

        if(kembali >= 0) {
            $('#text-kembalian').removeClass('text-danger').addClass('text-success');
            $('#btn-simpan-transaksi').prop('disabled', false); // Aktifkan tombol
        } else {
            $('#text-kembalian').removeClass('text-success').addClass('text-danger');
            $('#btn-simpan-transaksi').prop('disabled', true); // Matikan tombol jika kurang
        }
    }

    // 2. PROSES SIMPAN KE DATABASE
    function prosesSimpan() {
        let jenis = $('input[name="jenis_trx"]:checked').val();
        let uangBayar = $('#input-bayar').val(); // Ambil nilai uang konsumen

        // Matikan tombol biar gak double click
        $('#btn-simpan-transaksi').text('Menyimpan...').prop('disabled', true);

        $.ajax({
            url: "<?= base_url('kasir/proses_bayar') ?>",
            type: "POST",
            contentType: 'application/json',
            data: JSON.stringify({
                no_faktur: noFaktur,
                jenis_transaksi: jenis,
                items: keranjang
            }),
            success: function(res) {
                if(res.success) {
                    // Tutup Modal
                    $('#modalBayar').modal('hide');
                    
                    // Pesan Sukses
                    Swal.fire({
                        title: 'Transaksi Sukses!',
                        text: 'Kembalian: ' + $('#text-kembalian').text(),
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Buka Struk di Tab Baru (Kirim parameter bayar di URL)
                        window.open("<?= base_url('kasir/cetak_struk/') ?>" + res.no_faktur + "?bayar=" + uangBayar, "_blank");
                        location.reload();
                    });
                } else {
                    Swal.fire('Gagal', res.message, 'error');
                    $('#btn-simpan-transaksi').text('SIMPAN & CETAK').prop('disabled', false);
                }
            }
        });
    }

    // --- LOGIKA KERANJANG & KAMERA (SAMA SEPERTI SEBELUMNYA) ---
    function handleInputBarang(kode) {
        let index = keranjang.findIndex(item => item.kode === kode);
        if (index !== -1) {
            keranjang[index].qty += 1;
            renderCart();
        } else {
            $.ajax({
                url: "<?= base_url('kasir/cari_barang') ?>",
                type: "POST",
                data: { kode: kode },
                dataType: "JSON",
                success: function(res) {
                    if(res.success) {
                        keranjang.push({
                            id: res.data.id,
                            kode: res.data.kode_barang,
                            nama: res.data.nama_barang,
                            harga: parseInt(res.data.harga),
                            qty: 1
                        });
                        renderCart();
                    } else {
                        Swal.fire({toast:true, position:'top-end', icon:'error', title:'Barang tidak ditemukan', timer:1500});
                    }
                }
            });
        }
    }

    function renderCart() {
        let html = '';
        totalBelanja = 0; // Reset Total Global

        if(keranjang.length === 0) {
             $('#cart-body').html(`<tr><td colspan="4" class="text-center py-5 text-muted"><p>Keranjang kosong.</p></td></tr>`);
             $('#grand-total').text('Rp 0');
             return;
        }

        let displayCart = [...keranjang].reverse();
        displayCart.forEach((item) => {
            let realIndex = keranjang.findIndex(i => i.id === item.id);
            let subtotal = item.harga * item.qty;
            totalBelanja += subtotal; // Hitung Total

            html += `
            <tr>
                <td>
                    <div class="fw-bold">${item.nama}</div>
                    <small class="text-muted">${item.kode}</small>
                </td>
                <td class="text-center">
                    <div class="input-group input-group-sm justify-content-center">
                        <button class="btn btn-outline-secondary" onclick="ubahQty(${realIndex}, -1)">-</button>
                        <input type="text" class="form-control text-center p-0" style="max-width:40px" value="${item.qty}" readonly>
                        <button class="btn btn-outline-secondary" onclick="ubahQty(${realIndex}, 1)">+</button>
                    </div>
                </td>
                <td class="text-end">Rp ${subtotal.toLocaleString('id-ID')}</td>
                <td class="text-end"><button class="btn btn-link text-danger p-0" onclick="hapusItem(${realIndex})">x</button></td>
            </tr>`;
        });

        $('#cart-body').html(html);
        $('#grand-total').text('Rp ' + totalBelanja.toLocaleString('id-ID'));
    }

    function ubahQty(idx, delta) { keranjang[idx].qty += delta; if(keranjang[idx].qty < 1) keranjang[idx].qty = 1; renderCart(); }
    function hapusItem(idx) { keranjang.splice(idx, 1); renderCart(); }
    function resetCart() { if(confirm('Hapus semua?')) { keranjang=[]; renderCart(); } }
    
    function startCamera() { 
        $('#camera-placeholder').addClass('d-none'); $('#stop-camera-btn').removeClass('d-none');
        html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 }, false);
        html5QrcodeScanner.render((txt)=>{ 
            beepSound.play(); handleInputBarang(txt); 
        });
    }
    function stopCamera() { if(html5QrcodeScanner) html5QrcodeScanner.clear().then(()=>{ $('#reader').empty(); $('#camera-placeholder').removeClass('d-none'); $('#stop-camera-btn').addClass('d-none'); }); }
    function cariBarangManual() { let k = $('#kode_input').val(); if(k){ handleInputBarang(k); $('#kode_input').val('').focus(); } }
    $('#kode_input').keypress(function(e){ if(e.which == 13) cariBarangManual(); });
    function setMode(m) { /* Logic switch mode */ }
</script>
<?= $this->endSection() ?>
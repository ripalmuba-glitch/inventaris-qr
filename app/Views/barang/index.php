<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<div class="container-fluid px-0">
    <h4 class="mb-4 text-gray-800 fw-bold">Data Master Barang</h4>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-check-circle me-2"></i> <?= session()->getFlashdata('pesan'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow mb-4 border-0">
        <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fa-solid fa-boxes-stacked me-2"></i> Stok Gudang</h6>
            <button type="button" class="btn btn-primary btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fa-solid fa-plus me-1"></i> Barang Baru
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered datatable table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">QR</th>
                            <th>Kode & Nama</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end text-danger">Modal (Beli)</th>
                            <th class="text-end text-success">Harga (Jual)</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barang as $b) : ?>
                        <tr>
                            <td class="text-center">
                                <img src="<?= base_url('uploads/qr/' . $b['gambar_qr']) ?>" width="50" class="rounded border" alt="QR">
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border mb-1"><?= $b['kode_barang']; ?></span><br>
                                <span class="fw-bold text-dark"><?= $b['nama_barang']; ?></span>
                            </td>
                            <td>
                                <span class="d-block"><?= $b['nama_kategori']; ?></span>
                                <small class="text-muted"><?= $b['nama_satuan']; ?></small>
                            </td>
                            <td class="text-center">
                                <?php if($b['stok'] <= 5): ?>
                                    <span class="badge bg-danger"><?= $b['stok']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?= $b['stok']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-danger small">Rp <?= number_format($b['harga_beli'], 0, ',', '.'); ?></td>
                            <td class="text-end text-success fw-bold">Rp <?= number_format($b['harga'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('barang/label/' . $b['id']) ?>" target="_blank" class="btn btn-info btn-sm text-white" title="Cetak QR">
                                    <i class="fa-solid fa-print"></i>
                                </a>

                                <button type="button" class="btn btn-warning btn-sm btn-edit text-white" 
                                    data-id="<?= $b['id']; ?>"
                                    data-nama="<?= $b['nama_barang']; ?>"
                                    data-kategori="<?= $b['kategori_id']; ?>"
                                    data-satuan="<?= $b['satuan_id']; ?>"
                                    data-beli="<?= $b['harga_beli']; ?>" 
                                    data-harga="<?= $b['harga']; ?>"
                                    data-stok="<?= $b['stok']; ?>">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                                <a href="<?= base_url('barang/delete/' . $b['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus barang ini beserta QR Code-nya?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">Input Barang Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('barang/store') ?>" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Laptop Asus ROG" required>
                        <small class="text-muted">* Kode Barang & QR Code dibuat otomatis.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <?php foreach($kategori as $k): ?>
                                    <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Satuan</label>
                            <select name="satuan_id" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <?php foreach($satuan as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['nama_satuan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-danger">Harga Beli (Modal)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_beli" class="form-control" placeholder="0" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-success">Harga Jual</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" class="form-control" placeholder="0" required>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" value="0" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Generate QR & Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold">Edit Data Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('barang/update') ?>" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" id="edit_nama" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori_id" id="edit_kategori" class="form-select" required>
                                <?php foreach($kategori as $k): ?>
                                    <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Satuan</label>
                            <select name="satuan_id" id="edit_satuan" class="form-select" required>
                                <?php foreach($satuan as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['nama_satuan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-danger">Harga Beli (Modal)</label>
                            <input type="number" name="harga_beli" id="edit_beli" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-success">Harga Jual</label>
                            <input type="number" name="harga" id="edit_harga" class="form-control" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Stok Saat Ini</label>
                            <input type="number" name="stok" id="edit_stok" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
    $(document).ready(function() {
        $('.btn-edit').on('click', function() {
            // Ambil data dari atribut button
            $('#edit_id').val($(this).data('id'));
            $('#edit_nama').val($(this).data('nama'));
            $('#edit_kategori').val($(this).data('kategori'));
            $('#edit_satuan').val($(this).data('satuan'));
            $('#edit_beli').val($(this).data('beli')); // Load Harga Beli
            $('#edit_harga').val($(this).data('harga'));
            $('#edit_stok').val($(this).data('stok'));
            
            // Tampilkan Modal
            $('#modalEdit').modal('show');
        });
    });
</script>
<?= $this->endSection() ?>
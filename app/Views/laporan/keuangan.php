<?= $this->extend('layout/template') ?>

<?= $this->section('konten') ?>

<div class="container-fluid px-0">
    <h4 class="mb-4 text-gray-800 fw-bold">💵 Laporan Keuangan & Profit</h4>

    <div class="card shadow mb-4 border-0">
        <div class="card-body bg-light">
            <form action="" method="get" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="fw-bold">Tanggal Awal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $tglAwal ?>">
                </div>
                <div class="col-md-4">
                    <label class="fw-bold">Tanggal Akhir</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $tglAkhir ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="fa-solid fa-filter"></i> FILTER DATA</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-left-primary shadow h-100 py-2 border-0 bg-primary text-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-uppercase mb-1 opacity-75">Total Omset (Pendapatan Kotor)</div>
                            <div class="h2 mb-0 fw-bold">Rp <?= number_format($totalOmset, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-left-success shadow h-100 py-2 border-0 bg-success text-white">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-uppercase mb-1 opacity-75">Total Profit (Keuntungan Bersih)</div>
                            <div class="h2 mb-0 fw-bold">Rp <?= number_format($totalProfit, 0, ',', '.') ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4 border-0">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 fw-bold text-dark">Rincian Penjualan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover datatable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-end">Modal</th>
                            <th class="text-end">Margin/Pcs</th>
                            <th class="text-end bg-success text-white">Profit Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($laporan as $r) : ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                            <td>
                                <strong><?= $r['nama_barang'] ?></strong><br>
                                <small class="text-muted"><?= $r['no_faktur'] ?></small>
                            </td>
                            <td class="text-center"><?= $r['terjual'] ?></td>
                            <td class="text-end"><?= number_format($r['harga_jual'], 0, ',', '.') ?></td>
                            <td class="text-end text-danger"><?= number_format($r['harga_beli'], 0, ',', '.') ?></td>
                            <td class="text-end text-primary"><?= number_format($r['margin_satuan'], 0, ',', '.') ?></td>
                            <td class="text-end fw-bold text-success bg-success bg-opacity-10">
                                + <?= number_format($r['total_profit'], 0, ',', '.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
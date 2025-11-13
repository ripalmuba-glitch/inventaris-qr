<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .header p { margin: 2px 0; color: #555; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; text-align: center; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        .badge-masuk { color: green; font-weight: bold; }
        .badge-keluar { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN TRANSAKSI GUDANG</h2>
        <p>Periode: <?= date('d F Y', strtotime($tglAwal)) ?> s/d <?= date('d F Y', strtotime($tglAkhir)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($laporan as $row): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                <td><?= $row['kode_barang'] ?></td>
                <td><?= $row['nama_barang'] ?></td>
                <td class="text-center">
                    <?php if($row['jenis_transaksi'] == 'masuk'): ?>
                        <span class="badge-masuk">MASUK</span>
                    <?php else: ?>
                        <span class="badge-keluar">KELUAR</span>
                    <?php endif; ?>
                </td>
                <td class="text-center"><?= $row['jumlah'] ?></td>
                <td><?= $row['nama_lengkap'] ?></td>
            </tr>
            <?php endforeach; ?>

            <?php if(empty($laporan)): ?>
            <tr>
                <td colspan="7" class="text-center">Tidak ada data transaksi pada periode ini.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak pada: <?= date('d-m-Y H:i') ?></p>
        <br><br><br>
        <p><strong>Admin Gudang</strong></p>
    </div>

</body>
</html>
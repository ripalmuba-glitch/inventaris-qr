<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Label QR - <?= $barang['kode_barang'] ?></title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            margin: 0;
            padding: 20px;
        }
        .label-container {
            border: 2px dashed #333;
            display: inline-block;
            padding: 15px;
            border-radius: 10px;
            width: 300px;
        }
        h2 { margin: 10px 0 5px 0; font-size: 18px; }
        p { margin: 0; font-size: 14px; color: #555; }
        img { max-width: 100%; height: auto; }
        
        @media print {
            .no-print { display: none; }
            .label-container { border: none; } /* Hilangkan garis putus2 saat print */
        }
    </style>
</head>
<body>

    <button class="no-print" onclick="window.print()" style="padding: 10px 20px; font-size: 16px; margin-bottom: 20px; cursor: pointer;">🖨️ Cetak Sekarang</button>

    <br>

    <div class="label-container">
        <img src="<?= base_url('uploads/qr/' . $barang['gambar_qr']) ?>" alt="QR Code">
        <h2><?= $barang['nama_barang'] ?></h2>
        <p><?= $barang['kode_barang'] ?></p>
        <p style="font-size: 12px; margin-top: 5px;">Property of Inventaris Gudang</p>
    </div>

</body>
</html>
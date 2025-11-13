<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - <?= $faktur ?></title>
    <style>
        /* RESET & PAGE SETUP */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { size: 58mm auto; margin: 0mm; }
        
        /* BODY */
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 10px;
            width: 58mm;
            padding: 5px 2px;
            color: #000;
            background: #fff;
        }

        /* UTILITY CLASSES */
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .d-block { display: block; }
        .dashed-line { border-bottom: 1px dashed #000; margin: 5px 0; width: 100%; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 2px 0; }

        /* HEADER TOKO */
        .shop-name { font-size: 12px; font-weight: bold; text-transform: uppercase; margin-bottom: 2px; }
        .address { font-size: 9px; margin-bottom: 2px; }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center" style="margin-bottom: 8px;">
        <div class="shop-name"><?= isset($toko['nama_toko']) ? $toko['nama_toko'] : 'INVENTARIS' ?></div>
        <div class="address"><?= isset($toko['alamat']) ? $toko['alamat'] : '-' ?></div>
        <div class="address">Telp: <?= isset($toko['no_telp']) ? $toko['no_telp'] : '-' ?></div>
    </div>

    <div class="dashed-line"></div>

    <table>
        <tr>
            <td>Faktur</td>
            <td class="text-right"><?= $faktur ?></td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="text-right"><?= date('d/m/y H:i') ?></td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="text-right"><?= substr($kasir, 0, 15) ?></td>
        </tr>
    </table>

    <div class="dashed-line"></div>

    <table>
        <?php foreach($transaksi as $t): 
            $subtotal = $t['harga'] * $t['jumlah'];
        ?>
        <tr>
            <td colspan="2" class="fw-bold"><?= $t['nama_barang'] ?></td>
        </tr>
        <tr>
            <td><?= $t['jumlah'] ?> x <?= number_format($t['harga'], 0, ',', '.') ?></td>
            <td class="text-right"><?= number_format($subtotal, 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="dashed-line"></div>

    <table>
        <tr>
            <td class="fw-bold" style="font-size: 11px;">TOTAL</td>
            <td class="text-right fw-bold" style="font-size: 11px;">Rp <?= number_format($total, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>TUNAI</td>
            <td class="text-right">Rp <?= number_format($bayar, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>KEMBALI</td>
            <td class="text-right">Rp <?= number_format($kembali, 0, ',', '.') ?></td>
        </tr>
    </table>

    <div class="dashed-line"></div>

    <div class="text-center" style="margin-top: 10px;">
        <span class="d-block fw-bold">TERIMA KASIH</span>
        <span class="d-block" style="font-size: 9px; margin-top: 3px;">Barang yang sudah dibeli</span>
        <span class="d-block" style="font-size: 9px;">tidak dapat ditukar/dikembalikan</span>
    </div>
    
    <br><br> </body>
</html>
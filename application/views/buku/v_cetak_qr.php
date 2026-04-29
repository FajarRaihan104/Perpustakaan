<!DOCTYPE html>
<html>
<head>
    <title>Cetak QR Code</title>
    <style>
        /* Mengatur agar QR Code berjajar ke samping */
        .container-qr {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }
        .qr-item {
            width: 150px; /* Ukuran lebar tiap kotak QR */
            text-align: center;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 5px;
        }
        .qr-item img {
            width: 100%;
            height: auto;
        }

        /* Tombol tidak muncul saat di-print */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px; padding: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">
            Print / Cetak QR
        </button>
        <a href="<?= base_url('buku'); ?>" style="margin-left: 10px;">Kembali</a>
    </div>

    <h3>Daftar QR Code Buku</h3>

    <div class="container-qr">
        <?php foreach ($detail as $row) { ?>
            <div class="qr-item">
                <img src="<?= base_url('assets/img/qr/'.$row->no_seri.'.png'); ?>">
                <p style="font-size: 12px; margin-top: 5px;"><?= $row->no_seri; ?></p>
            </div>
        <?php } ?>
    </div>

</body>
</html>
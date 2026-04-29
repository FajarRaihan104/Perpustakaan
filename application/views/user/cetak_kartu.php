<!DOCTYPE html>
<html>
<head>
    <title>Cetak Kartu Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .kartu { 
            width: 500px; 
            height: 300px; 
            border: 2px solid #000; 
            padding: 15px; 
            margin: 20px auto; 
            display: flex; 
            flex-direction: column;
        }
        .header { 
            display: flex; 
            align-items: center; 
            border-bottom: 2px solid #000; 
            padding-bottom: 10px; 
            margin-bottom: 10px; 
        }
        .logo { width: 50px; margin-right: 15px; }
        .header-text { flex-grow: 1; text-align: center; }

        .content { display: flex; align-items: center; gap: 20px; }
        .foto { width: 80px; height: 100px; border: 1px solid #ccc; object-fit: cover; }
        .info { flex-grow: 1; }
        .qr { width: 80px; }

        /* Bagian tanda tangan diubah ke text-align: center */
        .signature {
            margin-top: auto; 
            text-align: center; 
            font-size: 12px;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="kartu">
        <div class="header">
            <img src="<?= base_url('assets/img/mts.png'); ?>" class="logo">
            <div class="header-text">
                <h3 style="margin:0;">PERPUSTAKAAN MTS JAKARTA PUSAT</h3>
                <small>Kartu Anggota Resmi</small>
            </div>
        </div>

        <div class="content">
            <img src="<?= base_url('assets/img/profile/') . $user['image']; ?>" class="foto">
            
            <div class="info">
                <p>ID Anggota: <?= str_pad($user['id'], 6, '0', STR_PAD_LEFT); ?></p>
                <p style="margin: 5px 0;">Nama: <b><?= $user['nama']; ?></b></p>
                <p style="margin: 5px 0;">NISN: <?= $user['nisn']; ?></p>
            </div>

            <img src="<?= base_url('assets/qrcode/' . $user['nisn'] . '.png'); ?>" class="qr">
        </div>

        <div class="signature">
            <p style="margin:0;">Jakarta, <?= date('d F Y'); ?></p>
            <p style="margin:0;">Kepala Perpustakaan</p>
            <br><br>
            <p style="margin:0;"><b>( .......................... )</b></p>
        </div>
    </div>

</body>
</html>
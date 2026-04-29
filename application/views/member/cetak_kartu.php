<!DOCTYPE html>
<html>
<head>
    <title>Cetak Kartu Anggota</title>
    <style>
        .kartu { width: 350px; border: 2px solid #000; padding: 20px; margin: auto; text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <div class="kartu">
        <h3>KARTU ANGGOTA PERPUSTAKAAN</h3>
        <hr>
        <p>Nama: <b><?= $user['nama']; ?></b></p>
        <p>NISN: <?= $user['nisn']; ?></p>
                
        <img src="<?= base_url('assets/qrcode/' . $user['nisn'] . '.png'); ?>" width="150">
        
        <p><small>Scan untuk Peminjaman</small></p>
    </div>
</body>
</html>
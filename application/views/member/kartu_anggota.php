<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <tr>
        <td bgcolor=#ffffff width="20%" align="center">
    <?php 
    // Definisikan path
    $path_file = FCPATH . 'assets/img/mts.png';
    
    // PENTING: Ubah semua backslash menjadi forward slash
    $path_file = str_replace('\\', '/', $path_file);

    // Cek apakah file ada DAN bisa dibaca oleh script
    if (file_exists($path_file) && is_readable($path_file)) {
        echo '<img src="'.$path_file.'" width="40">';
    } else {
        echo '<div style="font-size:8px; color:white;">File tidak terbaca:<br>'. $path_file .'</div>';
    }
    ?>
</td><td bgcolor="#0066cc" width="80%" align="center" style="color: #ffffff; font-weight: bold; font-size: 16px;">
            PERPUSTAKAAN MTS JAKARTA PUSAT
        </td>
    </tr>
    <tr>
        <td width="70%" style="padding: 10px; vertical-align: top;">
            Nama &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo $user['nama']; ?><br>
            NISN &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo $user['nisn']; ?><br>
            Email &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <?php echo $user['email']; ?><br>
            Member Sejak : <?php echo date('d F Y', $user['tanggal_input']); ?>
        </td>
        <td width="30%" align="center" style="padding: 10px;">
            <?php 
            $user_img = FCPATH . 'assets/img/profile/' . $user['image'];
            // Cek apakah foto profil ada
            if (file_exists($user_img) && !empty($user['image'])) {
                echo '<img src="'.$user_img.'" width="80">';
            } else {
                echo '<span style="font-size:10px;">No Image</span>';
            }
            ?>
        </td>
    </tr>

    <tr>
        <td colspan="2" align="center" style="padding: 10px;">
            Silakan scan barcode di bawah ini untuk peminjaman
        </td>
    </tr>

    <tr>
        <td colspan="2" height="60"></td>
    </tr>
</table>
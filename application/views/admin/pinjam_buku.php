<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Admin Input Peminjaman</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Scan Kartu Anggota & Buku</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-6">
                    <div id="reader" style="width:100%"></div>
                </div>
                
                <div class="col-lg-6">
                    <form action="<?= base_url('pinjam/proses_admin_pinjam'); ?>" method="post">
                        <div class="form-group">
                            <label>Scan Kartu Anggota (NISN):</label>
                            <input type="text" name="nisn" id="result-nisn" class="form-control" placeholder="NISN akan muncul otomatis..." required>
                        </div>
                        <div class="form-group">
                            <label>Scan Barcode Buku:</label>
                            <input type="text" name="id_buku" id="result-buku" class="form-control" placeholder="ID Buku akan muncul otomatis..." required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Proses Peminjaman</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let lastResult = "";
    
    function onScanSuccess(decodedText) {
        if (decodedText === lastResult) return;
        lastResult = decodedText;

        // Cek jika kolom NISN masih kosong
        if ($('#result-nisn').val() == "") {
            // KIRIM DATA KE CONTROLLER (AJAX)
            $.ajax({
                url: '<?= base_url("pinjam/cek_anggota"); ?>',
                method: 'post',
                data: { nisn: decodedText },
                dataType: 'json',
                success: function(response) {
                    if (response.status == 'success') {
                        $('#result-nisn').val(decodedText);
                        alert("Berhasil! Anggota: " + response.nama);
                    } else {
                        alert("Error: " + response.message);
                    }
                }
            });
        } 
        // Jika NISN sudah ada, baru isi ID Buku
        else if ($('#result-buku').val() == "") {
            $('#result-buku').val(decodedText);
            alert("ID Buku Terdeteksi: " + decodedText);
        }
    }
// Tambahkan konfigurasi formats agar scanner mau membaca barcode 1D
const config = { 
    fps: 10, 
    qrbox: 250,
    formatsToSupport: [ 
        Html5QrcodeSupportedFormats.CODE_128, 
        Html5QrcodeSupportedFormats.QR_CODE,
        Html5QrcodeSupportedFormats.EAN_13 
    ] 
};

let html5QrcodeScanner = new Html5QrcodeScanner("reader", config);
html5QrcodeScanner.render(onScanSuccess);
    let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
    html5QrcodeScanner.render(onScanSuccess);
</script>
<div class="card shadow mb-4">
    <div class="card-body">
        <h4>Data Anggota: <?= $anggota['nama']; ?> (<?= $anggota['nisn']; ?>)</h4>
        <hr>
        <form action="<?= base_url('pinjam/proses_pinjam'); ?>" method="post">
            <input type="hidden" name="id_user" value="<?= $anggota['id']; ?>">
            <div class="form-group">
                <label>No Seri Buku:</label>
                <input type="text" name="no_seri" id="result-buku" class="form-control" placeholder="Scan barcode..." required>
            </div>
            <button type="submit" class="btn btn-success">Pinjam</button>
        </form>
    </div>
</div>
<div id="reader-buku" style="width: 500px"></div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    // Scanner akan mengisi kolom input 'result-buku' secara otomatis
    function onScanSuccessBuku(decodedText) {
        document.getElementById('result-buku').value = decodedText;
        alert("Buku " + decodedText + " terdeteksi!");
    }

    let scannerBuku = new Html5QrcodeScanner("reader-buku", { fps: 10, qrbox: 150 });
    scannerBuku.render(onScanSuccessBuku);
</script>
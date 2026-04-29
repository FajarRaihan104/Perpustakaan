<script src="https://unpkg.com/html5-qrcode"></script>

<div class="container-fluid">
    <h3 class="h3 text-gray-800">Scan QR Code Buku</h3>
    <p>Arahkan kamera ke QR Code buku untuk memulai peminjaman.</p>
    
    <div id="reader" style="width: 100%; max-width: 500px; margin: auto;"></div>
</div>



<script>
    function onScanSuccess(decodedText, decodedResult) {
        // Hentikan kamera setelah scan sukses
        html5QrcodeScanner.clear();
        
        // Arahkan ke controller peminjaman dengan membawa nomor seri buku
        // Contoh: BK-015-01
        window.location.href = "<?= base_url('pinjam/proses_scan/'); ?>" + decodedText;
    }

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", { fps: 10, qrbox: 250 });
    html5QrcodeScanner.render(onScanSuccess);
</script>
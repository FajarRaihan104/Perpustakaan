<div id="reader" style="width: 100%;"></div>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800"><?= $judul; ?></h1>
    
    <div class="card shadow mb-4">
        <div class="card-body">
            </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
function onScanSuccess(decodedText, decodedResult) {
    // 1. Bunyi notifikasi
    // Pastikan file beep.mp3 ada di folder assets/
    var audio = new Audio('<?= base_url("assets/beep.mp3"); ?>');
    audio.play().catch(e => console.log("Audio diblokir browser, klik halaman terlebih dahulu"));
    
    // 2. Tampilkan alert agar admin tahu scan berhasil
    alert("NISN Terdeteksi: " + decodedText);
    
    // 3. REDIRECT OTOMATIS ke form_pinjam dengan membawa NISN
    window.location.href = "<?= base_url('pinjam/form_pinjam/'); ?>" + decodedText;
}

// Inisialisasi Scanner
let html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", 
    { 
        fps: 10, 
        qrbox: 250 
    }
);

// Jalankan Scanner
html5QrcodeScanner.render(onScanSuccess);
</script>
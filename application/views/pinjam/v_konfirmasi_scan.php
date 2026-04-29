<div class="container-fluid">
    <div class="card shadow p-4">
        <h5>Apakah Anda yakin ingin meminjam buku ini?</h5>
        <p>No Seri: <b><?= $buku->no_seri; ?></b></p>
        
        <a href="<?= base_url('pinjam/proses_booking/' . $buku->no_seri); ?>" class="btn btn-success">Ya, Pinjam</a>
        <a href="<?= base_url('pinjam/scan'); ?>" class="btn btn-danger">Batal</a>
    </div>
</div>
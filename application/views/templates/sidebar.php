<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('admin'); ?>">
        <div class="sidebar-brand-icon">
            <img src="<?= base_url('assets/img/mts.png'); ?>" style="width: 40px; height: auto;">
        </div>
        <div class="sidebar-brand-text mx-2" style="font-size: 12px;">Perpustakaan MTS Jakarta Pusat</div>
    </a>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Home</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('admin'); ?>">
            <i class="fas fa-fw fa-book"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <?php if($this->session->userdata('role_id') == 2): ?>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('pinjam/scan'); ?>">
                <i class="fas fa-fw fa-camera"></i>
                <span>Scan & Pinjam Buku</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider mt-3">

    <?php if ($this->session->userdata('role_id') == 1) { ?>
        <div class="sidebar-heading">
            Master Data
        </div>
        
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('buku/kategori'); ?>">
                <i class="fas fa-fw fa-bookmark"></i>
                <span>Kategori Buku</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('buku'); ?>">
                <i class="fas fa-fw fa-book"></i>
                <span>Data Buku</span>
            </a>
        </li>
    <?php } ?>
    
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('user/anggota'); ?>">
            <i class="fa fa-fw fa-book"></i>
            <span>Data Anggota</span>
        </a>
    </li>

    <hr class="sidebar-divider mt-3">

    <div class="sidebar-heading">Transaksi</div>
<li class="nav-item">
    <a class="nav-link" href="<?= base_url('pinjam/scan_anggota'); ?>">
        <i class="fas fa-fw fa-qrcode"></i>
        <span>Scan Anggota</span>
    </a>
</li>
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('pinjam'); ?>">
            <i class="fa fa-fw fa-shopping-cart"></i>
            <span>Data Peminjaman</span>
        </a>
    </li>

    <hr class="sidebar-divider mt-3">

    <div class="sidebar-heading">Laporan</div>

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url("laporan/laporan_buku"); ?>">
            <i class="fa fa-fw fa-address-book"></i>
            <span>Laporan Data Buku</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('laporan/laporan_anggota'); ?>"> 
            <i class="fa fa-fw fa-address-book"></i>
            <span>Laporan Data Anggota</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('laporan/laporan_pinjam'); ?>"> 
            <i class="fa fa-fw fa-address-book"></i>
            <span>Laporan Pinjaman</span>
        </a>
    </li>

    <hr class="sidebar-divider mt-3">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
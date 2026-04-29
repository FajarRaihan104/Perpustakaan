<?php
defined('BASEPATH') or exit('No Direct script access allowed');

class Laporan extends CI_Controller // Perbaikan: CI_Controller (huruf besar)
{
    function __construct()
    {
        parent::__construct();
        // Load model yang diperlukan agar bisa diakses di semua fungsi
        $this->load->model(['ModelBuku', 'ModelPinjam', 'ModelUser']);
    }

    // --- BAGIAN BUKU ---
    public function laporan_buku()
    {
        $data['judul'] = 'Laporan Data Buku';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['buku'] = $this->ModelBuku->getBuku()->result_array();
        $data['kategori'] = $this->ModelBuku->getKategori()->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('buku/laporan_buku', $data);
        $this->load->view('templates/footer');
    }

    public function cetak_laporan_buku()
    {
        $data['buku'] = $this->ModelBuku->getBuku()->result_array();
        $data['kategori'] = $this->ModelBuku->getKategori()->result_array();
        $this->load->view('buku/laporan_print_buku', $data);
    }

    public function laporan_buku_pdf()
    {
        $data['buku'] = $this->ModelBuku->getBuku()->result_array();
        include APPPATH . "third_party/dompdf/autoload.inc.php";
        $dompdf = new Dompdf\Dompdf();
        $this->load->view('buku/laporan_pdf_buku', $data);
        $html = $this->output->get_output();
        $dompdf->set_paper('A4', 'landscape');
        $dompdf->load_html($html);
        $dompdf->render();
        $dompdf->stream("laporan_data_buku.pdf", array('Attachment' => 0));
    }

    public function export_excel()
    {
        $data = array('title' => 'Laporan Buku', 'buku' => $this->ModelBuku->getBuku()->result_array());
        $this->load->view('buku/export_excel_buku', $data);
    }

    // --- BAGIAN PINJAM (DIPERBAIKI) ---
    public function laporan_pinjam()
    {
        $data['judul'] = 'Laporan Data Peminjaman';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        
        // Cukup panggil fungsi dari ModelPinjam
        $data['laporan'] = $this->ModelPinjam->laporanData();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('pinjam/laporan-pinjam', $data); // Pastikan nama view ini benar
        $this->load->view('templates/footer');
    }

    public function cetak_laporan_pinjam()
    {
        $data['laporan'] = $this->ModelPinjam->laporanData();
        $this->load->view('pinjam/laporan-print-pinjam', $data);
    }

    public function laporan_pinjam_pdf()
    {
        $data['laporan'] = $this->ModelPinjam->laporanData();
        include APPPATH . "third_party/dompdf/autoload.inc.php";
        $dompdf = new Dompdf\Dompdf();
        $this->load->view('pinjam/laporan_pdf_pinjam', $data);
        $html = $this->output->get_output();
        $dompdf->set_paper('A4', 'landscape');
        $dompdf->load_html($html);
        $dompdf->render();
        $dompdf->stream("laporan_data_peminjaman.pdf", array('Attachment' => 0));
    }

    public function export_excel_pinjam()
    {
        $data = array('title' => 'Laporan Data Peminjaman Buku', 'laporan' => $this->ModelPinjam->laporanData());
        $this->load->view('pinjam/export-excel-pinjam', $data);
    }

    // --- BAGIAN ANGGOTA ---
    public function laporan_anggota()
    {
        $data['judul'] = 'Laporan Data Anggota';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['anggota'] = $this->db->get_where('user', ['role_id' => 2])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('user/anggota', $data);
        $this->load->view('templates/footer');
    }
}
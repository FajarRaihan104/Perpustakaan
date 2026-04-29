<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('role_id') != 1) {
            $this->session->set_flashdata('pesan', 'Akses ditolak!');
            redirect('autentifikasi'); 
        }
        $this->load->model('ModelUser');
        $this->load->model('ModelBuku');
        $this->load->model('ModelPinjam');
    }

    public function index()
    {
        $data['judul'] = 'Dashboard';
        $data['user'] = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
        $data['anggota'] = $this->ModelUser->getUserLimit()->result_array();
        $data['buku'] = $this->ModelBuku->getLimitBuku()->result_array();
        
        // Data untuk Widget Dashboard
        $data['total_stok'] = $this->ModelBuku->getTotalStok();
        $data['total_buku'] = $this->ModelBuku->getTotalBuku();

        // Logika update otomatis stok
        $detail = $this->db->query("SELECT * FROM booking, booking_detail WHERE DAY(curdate()) < DAY(batas_ambil) AND booking.id_booking=booking_detail.id_booking")->result_array(); 
        foreach ($detail as $key) { 
            $id_buku = $key['id_buku']; 
            $batas = $key['tgl_booking']; 
            $tglawal = date_create($batas); 
            $tglskrg = date_create(); 
            $beda = date_diff($tglawal, $tglskrg); 
            if ($beda->days > 2) { 
                $this->db->query("UPDATE buku SET stok=stok+1, dibooking=dibooking-1 WHERE id='$id_buku'"); 
            } 
        } 

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/index', $data);
        $this->load->view('templates/footer');
    }
}
<?php if (!defined('BASEPATH')) exit('No Direct Script Access Allowed');

class Pinjam extends CI_Controller 
{ 
    public function __construct() 
    { 
        parent::__construct(); 
        cek_login(); 
        cek_user(); 
        $this->load->model(['ModelBuku', 'ModelPinjam', 'ModelUser']);
    }

    // Tambahkan di dalam class Pinjam
private function get_data_user() {
    // Sesuaikan dengan model yang mengambil data user Anda
    return $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
}

public function buat_no_pinjam() {
    return date('YmdHis');
}
    // --- PINJAM & SCAN ---
    public function index() 
    { 
        $this->data_pinjam();
    }

    public function data_pinjam() {
    $data['judul'] = "Data Peminjaman";
    $data['user'] = $this->get_data_user();
    
    // Pastikan model sudah dipanggil dan data masuk ke array
    $data['pinjam'] = $this->ModelPinjam->joinData(); 
    
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('pinjam/data-pinjam', $data); // $pinjam sekarang akan terbaca di sini
    $this->load->view('templates/footer', $data);
}
    public function scan_anggota() {
        $data['judul'] = "Scan Anggota";
        $data['user'] = $this->get_data_user();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/scan_anggota', $data);
        $this->load->view('templates/footer', $data);
    }

    public function form_pinjam($nisn) {
        $data['user'] = $this->get_data_user();
        $data['anggota'] = $this->db->get_where('user', ['nisn' => $nisn])->row_array();
        
        if (!$data['anggota']) {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Anggota tidak ditemukan!</div>');
            redirect('pinjam/scan_anggota');
        }
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/form_pinjam', $data);
        $this->load->view('templates/footer', $data);
    }

    public function proses_pinjam() {
    // 1. Ambil data dari form
    $no_seri = $this->input->post('no_seri');
    
    // 2. Generate nomor pinjam
    $no_pinjam = $this->buat_no_pinjam(); 
    
    // 3. Cari ID Buku dari nomor seri tersebut
    $buku = $this->db->get_where('buku_detail', ['no_seri' => $no_seri])->row();
    
    if($buku) {
        // Data untuk tabel 'pinjam'
        $data = [
            'no_pinjam'   => $no_pinjam,
            'id_booking'  => $no_pinjam,
            'id_buku'     => $buku->id_buku,
            'id_user'     => $this->input->post('id_user'),
            'tgl_pinjam'  => date('Y-m-d'),
            'status'      => 'Pinjam'
        ];
        
            $this->db->set('stok', 'stok-1', FALSE);
            $this->db->set('dipinjam', 'dipinjam+1', FALSE);
            $this->db->where('id', $buku->id_buku);
            $this->db->update('buku');

        // Simpan ke tabel 'pinjam'
        $this->db->insert('pinjam', $data);
        
        // --- TAMBAHKAN INI: Simpan ke tabel 'detail_pinjam' ---
        $data_detail = [
            'no_pinjam' => $no_pinjam,
            'id_buku'   => $buku->id_buku,
            'no_seri'   => $no_seri 
        ];
        $this->db->insert('detail_pinjam', $data_detail);
        // -----------------------------------------------------
        
        $this->session->set_flashdata('pesan', 'Berhasil meminjam');
    } else {
        $this->session->set_flashdata('pesan', 'Buku tidak ditemukan');
    }
    
    redirect('pinjam/data_pinjam');
}

    public function selesaikan_peminjaman() {
        $no_seri = $this->input->post('no_seri');
        $id_user = $this->input->post('id_user');

        if (empty($no_seri) || empty($id_user)) {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Data tidak lengkap!</div>');
            redirect('pinjam/scan');
        }

        $this->db->trans_start();
        $no_pinjam = $this->buat_no_pinjam();

        $data_pinjam = [
            'no_pinjam'  => $no_pinjam,
            'id_user'    => $id_user,
            'tgl_pinjam' => date('Y-m-d H:i:s'),
            'status'     => 'Pinjam'
        ];
        $this->db->insert('pinjam', $data_pinjam);

        $data_detail = [
            'no_pinjam' => $no_pinjam,
            'no_seri'   => $no_seri
        ];
        $this->db->insert('detail_pinjam', $data_detail);

        $this->db->where('no_seri', $no_seri);
        $this->db->update('buku_detail', ['status' => 'dipinjam']);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Gagal menyimpan peminjaman!</div>');
        } else {
            $this->session->set_flashdata('pesan', '<div class="alert alert-success">Peminjaman berhasil tersimpan!</div>');
        }

        redirect('pinjam/data_pinjam'); 
    }

    public function ubahStatus() 
    { 
        $id_buku = $this->uri->segment(3); 
        $no_pinjam = $this->uri->segment(4); 
        $tgl = date('Y-m-d'); 
        
        $this->db->where('no_pinjam', $no_pinjam);
        $this->db->update('pinjam', [
            'status' => 'Kembali', 
            'tgl_pengembalian' => $tgl
        ]);

        $this->db->set('stok', 'stok+1', FALSE);
        $this->db->set('dipinjam', 'dipinjam-1', FALSE);
        $this->db->where('id', $id_buku);
        $this->db->update('buku');

        $this->session->set_flashdata('pesan', '<div class="alert alert-success">Data Peminjaman Berhasil Diubah</div>'); 
        redirect('pinjam'); 
    }

    // --- SCAN BUKU USER ---
    public function scan()
    {
        $data['judul'] = "Scan & Pinjam Buku";
        $data['user'] = $this->get_data_user();
        $this->load->view('templates/templates-user/header', $data);
        $this->load->view('pinjam/v_scan_pinjam'); 
        $this->load->view('templates/templates-user/footer');
    }

    public function proses_scan($no_seri)
    {
        $no_seri = trim($no_seri); 
        $buku = $this->db->get_where('buku_detail', ['no_seri' => $no_seri])->row();

        if ($buku) {
            redirect('pinjam/konfirmasi/' . $no_seri);
        } else {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Buku tidak ditemukan!</div>');
            redirect('pinjam/scan');
        }
    }

    public function konfirmasi($no_seri)
    {
        $data['judul'] = "Konfirmasi Peminjaman";
        $data['user'] = $this->get_data_user();
        $data['buku'] = $this->db->get_where('buku_detail', ['no_seri' => $no_seri])->row();
        
        $this->load->view('templates/templates-user/header', $data);
        $this->load->view('pinjam/v_konfirmasi_scan', $data);
        $this->load->view('templates/templates-user/footer');
    }

    public function proses_booking($no_seri)
    {
        // 1. Ambil data user
        $user = $this->get_data_user();
        
        // 2. Cari data buku
        $buku = $this->db->get_where('buku_detail', ['no_seri' => $no_seri])->row();
        
        if ($buku) {
            // 3. Generate nomor pinjam (atau pakai fungsi buatan Anda)
            $no_pinjam = $this->buat_no_pinjam(); 
            
            // 4. Data untuk insert
            $data = [
                'no_pinjam'   => $no_pinjam,
                'id_booking'  => $no_pinjam,
                'id_buku'     => $buku->id_buku,
                'id_user'     => $user['id'], // Mengambil ID dari session
                'tgl_pinjam'  => date('Y-m-d'),
                'status'      => 'Pinjam'
            ];
            
            // 5. Simpan ke tabel 'pinjam'
            $this->db->insert('pinjam', $data);
            
            // 6. Simpan ke 'detail_pinjam'
            $this->db->insert('detail_pinjam', [
                'no_pinjam' => $no_pinjam,
                'id_buku'   => $buku->id_buku,
                'no_seri'   => $no_seri
            ]);
            
            // 7. Update status buku
            $this->db->where('no_seri', $no_seri);
            $this->db->update('buku_detail', ['status' => 'dipinjam']);
            
            $this->session->set_flashdata('pesan', '<div class="alert alert-success">Berhasil meminjam!</div>');
        } else {
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Buku tidak ditemukan!</div>');
        }
        
        redirect('home');
    }

    // --- AJAX METHODS ---
    public function ambil_data_user() {
        $nisn = trim($this->input->post('nisn'));
        $user = $this->db->get_where('user', ['nisn' => $nisn])->row();
        
        if($user) {
            echo "<div class='alert alert-info'>Anggota: " . $user->nama . "</div>";
        } else {
            echo "<div class='alert alert-danger'>Anggota tidak ditemukan!</div>";
        }
    }

    public function ambil_data_buku() {
        $no_seri = trim($this->input->post('no_seri'));
        $buku = $this->db->get_where('buku_detail', ['no_seri' => $no_seri])->row();
        
        if($buku) {
            echo "<div class='alert alert-success'>Buku: " . $buku->no_seri . "</div>";
        } else {
            echo "<div class='alert alert-danger'>Buku tidak ditemukan!</div>";
        }
    }
}
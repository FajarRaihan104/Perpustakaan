<?php 
class Home extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
        // TAMBAHKAN LOGIKA INI:
        // Jika sudah login, cek apakah dia admin (role_id 1)
        if ($this->session->userdata('role_id') == 1) {
            redirect('admin');
        }

		$data = [
			'judul' => "Katalog Buku",
			'buku' => $this->ModelBuku->getBuku()->result(),
		];

		// Jika sudah login dan jika belum login
		if ($this->session->userdata('email')) {
			$user = $this->ModelUser->cekData(['email' => $this->session->userdata('email')])->row_array();
			$data['user'] = $user['nama'];

			$this->load->view('templates/templates-user/header', $data);
			$this->load->view('buku/daftarbuku', $data);
			$this->load->view('templates/templates-user/modal');
			$this->load->view('templates/templates-user/footer', $data);
		} else {
			$data['user'] = 'pengunjung';
			$this->load->view('templates/templates-user/header', $data);
			$this->load->view('buku/daftarbuku', $data);
			$this->load->view('templates/templates-user/modal');
			$this->load->view('templates/templates-user/footer', $data);
		}
	}

	public function detailBuku()
	{
        // TAMBAHKAN LOGIKA INI JUGA:
        // Supaya admin tidak bisa mengakses detail buku dari sisi user
        if ($this->session->userdata('role_id') == 1) {
            redirect('admin');
        }

		$id = $this->uri->segment(3);
		$buku = $this->ModelBuku->joinKategoriBuku(['buku.id' => $id])->result();

		$data['user'] = "Pengunjung";
		$data['title'] = "Detail Buku";

		foreach ($buku as $fields) {
			$data['judul'] = $fields->judul_buku;
			$data['pengarang'] = $fields->pengarang;
			$data['penerbit'] = $fields->penerbit;
			$data['kategori'] = $fields->kategori;
			$data['tahun'] = $fields->tahun_terbit;
			$data['isbn'] = $fields->isbn;
			$data['gambar'] = $fields->image;
			$data['dipinjam'] = $fields->dipinjam;
			$data['dibooking'] = $fields->dibooking;
			$data['stok'] = $fields->stok; 
            $data['id'] = $id;
		}
		$this->load->view('templates/templates-user/header', $data);
		$this->load->view('buku/detail-buku', $data);
		$this->load->view('templates/templates-user/modal');
		$this->load->view('templates/templates-user/footer');
	}
}
?>
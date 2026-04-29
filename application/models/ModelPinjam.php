<?php if (!defined('BASEPATH')) exit('No Direct Script Access Allowed');

class ModelPinjam extends CI_Model 
{
    // Manipulasi tabel pinjam
    public function simpanPinjam($data) 
    { 
        $this->db->insert('pinjam', $data); 
    } 

    public function selectData($table, $where) 
    { 
        return $this->db->get_where($table, $where); 
    } 

    public function updateData($data, $where) 
    { 
        $this->db->update('pinjam', $data, $where); 
    } 

    public function deleteData($tabel, $where) 
    { 
        $this->db->delete($tabel, $where); 
    }

    public function cekData($where = null)
    {
        return $this->db->get_where('pinjam', $where);
    }   

    public function joinData()
{
    // Menambahkan detail_pinjam.no_seri ke dalam select agar bisa diakses di view
    $this->db->select('pinjam.*, user.nama, detail_pinjam.id_buku, buku.judul_buku, detail_pinjam.no_seri');
    $this->db->from('pinjam');
    $this->db->join('user', 'pinjam.id_user = user.id');
    $this->db->join('detail_pinjam', 'detail_pinjam.no_pinjam = pinjam.no_pinjam');
    $this->db->join('buku', 'buku.id = detail_pinjam.id_buku');
    
    return $this->db->get()->result_array();
}

    public function laporanData()
{
    $this->db->select('user.nama, buku.judul_buku, pinjam.tgl_pinjam, pinjam.tgl_kembali, 
                       pinjam.tgl_pengembalian, pinjam.total_denda, pinjam.status, detail_pinjam.no_seri'); // Tambahkan no_seri
    $this->db->from('pinjam');
    $this->db->join('detail_pinjam', 'detail_pinjam.no_pinjam = pinjam.no_pinjam');
    $this->db->join('buku', 'buku.id = detail_pinjam.id_buku');
    $this->db->join('user', 'user.id = pinjam.id_user');
    return $this->db->get()->result_array();
}
    public function simpanDetail($idbooking, $nopinjam) 
{
    // Menggunakan teknik string concatenation yang benar
    $sql = "INSERT INTO detail_pinjam (no_pinjam, id_buku) 
            SELECT '$nopinjam', id_buku 
            FROM booking_detail 
            WHERE id_booking = '$idbooking'";
            
    $this->db->query($sql);
}
}
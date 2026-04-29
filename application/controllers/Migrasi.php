<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrasi extends CI_Controller {

    public function index() {
        // 1. Ambil semua data buku
        $buku = $this->db->get('buku')->result();

        $count = 0;
        foreach ($buku as $b) {
            // 2. Loop sebanyak stok buku tersebut
            for ($i = 1; $i <= $b->stok; $i++) {
                // Buat nomor seri unik, contoh: BK001-01
                $no_seri = 'BK-' . str_pad($b->id, 3, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
                
                $data = [
                    'id_buku' => $b->id,
                    'no_seri' => $no_seri,
                    'status'  => 'tersedia'
                ];
                
                // 3. Masukkan ke tabel buku_detail
                $this->db->insert('buku_detail', $data);
                $count++;
            }
        }
        echo "Migrasi Selesai! Berhasil memindahkan " . $count . " data ke buku_detail.";
    }
}
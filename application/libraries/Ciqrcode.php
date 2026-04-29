<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

// Mengarahkan ke file utama library phpqrcode yang ada di folder Anda
require_once dirname(__FILE__) . '/phpqrcode/qrlib.php';

class Ciqrcode {
    public function generate($params) {
        $data = isset($params['data']) ? $params['data'] : 'data';
        $level = isset($params['level']) ? $params['level'] : 'L';
        $size = isset($params['size']) ? $params['size'] : 4;
        $savename = isset($params['savename']) ? $params['savename'] : FCPATH . 'assets/img/qr/test.png';

        // Memanggil fungsi dari library phpqrcode
        QRcode::png($data, $savename, $level, $size, 2);
    }
}
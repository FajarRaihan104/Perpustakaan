<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminAuth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index()
    {
        // Jika sudah login, langsung lempar ke admin
        if ($this->session->userdata('email')) {
            redirect('admin');
        }

        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == false) {
            $data['judul'] = 'Login Admin';
            $this->load->view('templates/aute_header', $data);
            $this->load->view('autentifikasi/login'); // Anda bisa pakai view yang sama
            $this->load->view('templates/aute_footer');
        } else {
            $this->_login();
        }
    }

    private function _login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $user = $this->db->get_where('user', ['email' => $email])->row_array();

        if ($user) {
            if ($user['role_id'] == 1) { // HANYA UNTUK ADMIN
                if (password_verify($password, $user['password'])) {
                    $data = ['email' => $user['email'], 'role_id' => $user['role_id']];
                    $this->session->set_userdata($data);
                    redirect('admin');
                } else {
                    $this->session->set_flashdata('pesan', 'Password salah!');
                    redirect('adminauth');
                }
            } else {
                $this->session->set_flashdata('pesan', 'Halaman ini khusus Admin!');
                redirect('adminauth');
            }
        } else {
            $this->session->set_flashdata('pesan', 'Email tidak terdaftar!');
            redirect('adminauth');
        }
    }
}
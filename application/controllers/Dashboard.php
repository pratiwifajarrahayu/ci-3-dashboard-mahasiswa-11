<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Cek apakah sudah login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title']       = 'Dashboard';
        $data['active_menu'] = 'dashboard';
        $data['page']        = 'dashboard/index';   // WAJIB: mengarah ke view yang benar

        // Data statistik (contoh)
        $data['total_mahasiswa'] = 128;
        $data['aktif']           = 97;
        $data['cuti']            = 18;
        $data['lulus']           = 13;

        // Data user yang sedang login
        $data['user'] = [
            'nama'    => $this->session->userdata('nama'),
            'nim'     => $this->session->userdata('nim'),
            'jurusan' => $this->session->userdata('jurusan'),
            'email'   => $this->session->userdata('email'),
            'no_hp'   => $this->session->userdata('no_hp'),
        ];

        $this->load->view('main', $data);
    }
}
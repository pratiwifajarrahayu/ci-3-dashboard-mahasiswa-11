<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['active_menu'] = 'dashboard';
        $data['page'] = 'dashboard/index';
        $data['nama'] = $this->session->userdata('nama');
        $data['email'] = $this->session->userdata('email');
        $data['nim'] = $this->session->userdata('nim');
        $data['jurusan'] = $this->session->userdata('jurusan');

        $this->load->view('main', $data);
    }
}

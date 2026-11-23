<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    private $mahasiswa_list = [
        ['id' => 1, 'nim' => '24111100034', 'nama' => 'Pratiwi Fajar Rahaayu', 'jurusan' => 'Informatika', 'status' => 'Aktif'],
        ['id' => 2, 'nim' => '24111100001', 'nama' => 'Kim Mingyu', 'jurusan' => 'Informatika', 'status' => 'Cuti'],
        ['id' => 3, 'nim' => '2411100003', 'nama' => 'Lee Chan', 'jurusan' => 'Teknik Industri', 'status' => 'Aktif'],
        ['id' => 4, 'nim' => '2411100004', 'nama' => 'Lee Dokyeom', 'jurusan' => 'Informatika', 'status' => 'Lulus'],
        ['id' => 5, 'nim' => '2411111005', 'nama' => '', 'jurusan' => 'Sistem Informasi', 'status' => 'Aktif'],
        ['id' => 6, 'nim' => '2411100006', 'nama' => 'Fitri Handayani', 'jurusan' => 'Teknik Industri', 'status' => 'Cuti'],
    ];

    public function __construct()
    {
        parent::__construct();

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Data Mahasiswa';
        $data['active_menu'] = 'mahasiswa';
        $data['page'] = 'mahasiswa/index';
        $data['mahasiswa'] = $this->mahasiswa_list;

        $this->load->view('main', $data);
    }

    public function form($id = null)
    {
        $data['title'] = $id ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
        $data['active_menu'] = 'mahasiswa';
        $data['page'] = 'mahasiswa/form';
        $data['mahasiswa'] = null;

        if ($id) {
            foreach ($this->mahasiswa_list as $m) {
                if ($m['id'] == $id) {
                    $data['mahasiswa'] = $m;
                    break;
                }
            }
        }

        $this->load->view('main', $data);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('nim', 'NIM', 'required|min_length[5]|max_length[15]');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|min_length[3]');
        $this->form_validation->set_rules('jurusan', 'Jurusan', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = $this->input->post('id') ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
            $data['active_menu'] = 'mahasiswa';
            $data['page'] = 'mahasiswa/form';
            $data['mahasiswa'] = $this->input->post();
            $this->load->view('main', $data);
        } else {
            $this->session->set_flashdata('success', 'Data mahasiswa berhasil disimpan!');
            redirect('mahasiswa');
        }
    }

    public function hapus($id)
    {
        $this->session->set_flashdata('success', 'Data mahasiswa berhasil dihapus!');
        redirect('mahasiswa');
    }
}
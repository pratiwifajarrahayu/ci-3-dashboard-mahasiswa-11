<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Profil_model');
    }

    public function index()
    {
        // Simpan data mahasiswa dari form profil
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('nama', 'Nama Mahasiswa', 'trim|required|min_length[3]|max_length[100]', array(
                'required'   => 'Nama mahasiswa wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ));
            $this->form_validation->set_rules('npm', 'NPM', 'trim|required|numeric|min_length[5]|max_length[15]', array(
                'required'   => 'NPM wajib diisi.',
                'numeric'    => 'NPM hanya boleh angka.',
                'min_length' => 'NPM minimal 5 digit.',
            ));
            $this->form_validation->set_rules('prodi', 'Program Studi', 'trim|required', array(
                'required' => 'Program studi wajib dipilih.',
            ));
            $this->form_validation->set_rules('semester', 'Semester', 'trim|required|integer|greater_than[0]|less_than_equal_to[14]', array(
                'required'           => 'Semester wajib diisi.',
                'integer'            => 'Semester harus angka.',
                'greater_than'       => 'Semester minimal 1.',
                'less_than_equal_to' => 'Semester maksimal 14.',
            ));

            if ($this->form_validation->run()) {
                $user_id = $this->session->userdata('username'); // pakai username sebagai identitas

                $data_save = array(
                    'nama'     => $this->input->post('nama', TRUE),
                    'npm'      => $this->input->post('npm', TRUE),
                    'prodi'    => $this->input->post('prodi', TRUE),
                    'semester' => $this->input->post('semester', TRUE),
                );

                // Coba simpan ke database (tabel profil); jika gagal, tetap simpan ke session
                try {
                    $this->Profil_model->save($user_id, $data_save);
                } catch (Exception $e) {
                    // abaikan error DB, tetap pakai session
                }

                // Update session agar langsung terlihat
                $this->session->set_userdata(array(
                    'nama'     => $data_save['nama'],
                    'nim'      => $data_save['npm'],
                    'jurusan'  => $data_save['prodi'],
                    'semester' => $data_save['semester'],
                ));

                $this->session->set_flashdata('success', 'Data mahasiswa berhasil disimpan.');
                redirect('profil');
            }
        }

        // Ambil data profil tersimpan (dari session dulu, supaya tetap jalan tanpa DB)
        $profil = (object) array(
            'nama'     => $this->session->userdata('nama'),
            'npm'      => $this->session->userdata('nim'),
            'prodi'    => $this->session->userdata('jurusan'),
            'semester' => $this->session->userdata('semester'),
        );

        // Coba ambil dari DB jika ada
        try {
            $from_db = $this->Profil_model->get_by_user($this->session->userdata('username'));
            if ($from_db) {
                $profil = $from_db;
            }
        } catch (Exception $e) {
            // tetap pakai session
        }

        $data = array(
            'title'       => 'Profil Saya',
            'active_menu' => 'profil',
            'page'        => 'profil/index',
            'profil'      => $profil,
            'prodi_list'  => array('Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Manajemen', 'Akuntansi', 'Teknik Industri'),
        );

        $this->load->view('main', $data);
    }
}

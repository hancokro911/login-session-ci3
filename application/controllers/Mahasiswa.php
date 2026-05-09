<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->helper('url');
        $this->load->library('session');

        // Cek session: jika belum login, redirect ke halaman login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();
        $this->load->view('mahasiswa_view', $data);
    }

    public function tambah()
    {
        $this->load->view('form_tambah');
    }

    public function simpan()
    {
        $data = [
            'nama'    => $this->input->post('nama'),
            'nim'     => $this->input->post('nim'),
            'jurusan' => $this->input->post('jurusan'),
            'email'   => $this->input->post('email'),
        ];
        $this->Mahasiswa_model->insert($data);
        redirect('mahasiswa');
    }

    public function edit($id)
    {
        $data['mhs'] = $this->Mahasiswa_model->get_by_id($id);
        $this->load->view('form_edit', $data);
    }

    public function update($id)
    {
        $data = [
            'nama'    => $this->input->post('nama'),
            'nim'     => $this->input->post('nim'),
            'jurusan' => $this->input->post('jurusan'),
            'email'   => $this->input->post('email'),
        ];
        $this->Mahasiswa_model->update($id, $data);
        redirect('mahasiswa');
    }

    public function hapus($id)
    {
        $this->Mahasiswa_model->delete($id);
        redirect('mahasiswa');
    }
}

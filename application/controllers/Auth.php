<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    /**
     * index() → menampilkan form login
     */
    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('mahasiswa');
        }
        $this->load->view('login');
    }

    /**
     * login() → proses validasi login
     */
    public function login()
    {
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('auth');
        }

        $username = trim($this->input->post('username'));
        $password = $this->input->post('password');

        // Validasi manual (tidak pakai form_helper)
        $errors = [];
        if (empty($username)) {
            $errors['val_username'] = 'Username tidak boleh kosong';
        }
        if (empty($password)) {
            $errors['val_password'] = 'Password tidak boleh kosong';
        }

        if (!empty($errors)) {
            // Simpan pesan error & nilai lama via flashdata
            $this->session->set_flashdata('val_username', $errors['val_username'] ?? '');
            $this->session->set_flashdata('val_password', $errors['val_password'] ?? '');
            $this->session->set_flashdata('old_username', $username);
            redirect('auth');
            return;
        }

        // Cek ke database
        $user = $this->User_model->cek_login($username, $password);

        if ($user) {
            // Login berhasil → simpan session
            $this->session->set_userdata([
                'username'  => $user->username,
                'nama'      => $user->nama,
                'logged_in' => TRUE,
            ]);
            redirect('mahasiswa');
        } else {
            // Login gagal
            $this->session->set_flashdata('error', 'Username atau Password salah');
            $this->session->set_flashdata('old_username', $username);
            redirect('auth');
        }
    }

    /**
     * logout() → hapus session dan redirect ke login
     */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}

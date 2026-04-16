<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Auth_model', 'am');
    }

    public function index(){
        if($this->session->userdata('login') == TRUE){
            redirect('dashboard');
        }

        $this->load->view('auth/login');
    }

    public function login_action(){
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->am->cek_login($username, $password);

        if($user){
            $data_session = array(
                'login'         => TRUE,
                'id_user'       => $user['id'],
                'id_karyawan'   => $user['id_karyawan'],
                'username'      => $user['username'],
                'nik'           => $user['nik'],
                'nama_karyawan' => $user['nama_karyawan'],
                'id_jabatan'    => $user['id_jabatan'],
                'id_dept'       => $user['id_dept'],
                'is_it'         => $user['is_it'],
                'id_section'    => $user['id_section'],
                'is_request'    => $user['is_request'],
                'is_active'     => $user['is_active']
            );

            $this->session->set_userdata($data_session);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username / Password salah atau akun tidak aktif!');
            redirect('login');
        }
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect('login');
    }
}
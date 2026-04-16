<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    protected $db_mentor;

    public function __construct(){
        parent::__construct();
        $this->db_mentor = $this->load->database('mentor', TRUE);
    }

    public function cek_login($username, $password){
        $this->db_mentor->select('
            ms_user.id,
            ms_user.username,
            ms_user.id_karyawan,
            ms_user.password,
            ms_user.is_it,
            ms_user.is_request,
            ms_user.is_active,
            ms_karyawan.id_section, 
            ms_karyawan.nik,
            ms_karyawan.nama_karyawan,
            ms_karyawan.id_jabatan,
            ms_karyawan.id_dept,
            ms_karyawan.is_active as karyawan_active
        ');
        $this->db_mentor->from('ms_user');
        $this->db_mentor->join('ms_karyawan', 'ms_karyawan.id = ms_user.id_karyawan', 'left');
        $this->db_mentor->where('ms_user.username', $username);
        $this->db_mentor->where('ms_user.password', md5($password));
        $this->db_mentor->where('ms_user.is_active', 1);
        $this->db_mentor->where('ms_karyawan.is_active', 1);

        return $this->db_mentor->get()->row_array();
    }
}
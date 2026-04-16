<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_model extends CI_Model {

    private $db_mentor;

    public function __construct(){
        parent::__construct();
        $this->db_mentor = $this->load->database('mentor', TRUE);
    }

    public function get_kategori(){
        return $this->db->get('kategori')->result_array();
    }

    public function get_it_team(){
        $idKaryawan= $this->session->userdata('id_karyawan');
        $this->db_mentor->select('*');
        $this->db_mentor->from('ms_karyawan');
        $this->db_mentor->where('id_section',2);
        $this->db_mentor->where('id <>',$idKaryawan);
        return $this->db_mentor->get()->result_array();
    }

    public function get_datakaryawan($id_karyawan)
    {
        $query = $this->db_mentor->query("
            SELECT 
                MK.nama_karyawan,
                MD.desc_user_dept AS departemen
            FROM MS_KARYAWAN MK
            JOIN MS_USER_DEPARTEMEN MD ON MD.id = MK.id_dept
            WHERE MK.id = '$id_karyawan'
            LIMIT 1
        ");

        return $query->row_array();
    }

    public function get_history_it(){
        $this->db->select('
            request_service.*,
            kategori.kategori,
            detail_request.nama_karyawan,
            detail_request.departemen,
            detail_request.keterangan_request,
            detail_request.keterangan,
            status.nama_status
        ');

        $this->db->from('request_service');
        $this->db->join('detail_request', 'detail_request.id_request = request_service.id_request', 'left');
        $this->db->join('kategori', 'kategori.id_request = request_service.id_request', 'left');
        $this->db->join('status', 'status.id_status = request_service.id_status', 'left');

        $this->db->where_in('request_service.id_status', [3,5]); // hanya selesai & ditolak
        $this->db->order_by('request_service.id_request', 'DESC');

        return $this->db->get()->result_array();
    }

    public function get_request_approval()
    {
        $idKaryawan = $this->session->userdata('id_karyawan');

        $this->db->select('
            request_service.id_request,
            request_service.no_request,
            request_service.id_status,
            request_service.start_date,
            request_service.end_date,
            request_service.finished_date,
            request_service.worked_by,

            kategori.kategori,

            detail_request.nama_karyawan,
            detail_request.departemen,
            detail_request.tanggal_request,
            detail_request.keterangan_request,
            detail_request.keterangan,

            status.nama_status
        ');

        $this->db->from('request_service');

        $this->db->join(
            'detail_request',
            'detail_request.id_request = request_service.id_request',
            'left'
        );

        $this->db->join(
            'kategori',
            'kategori.id_request = request_service.id_request',
            'left'
        );

        $this->db->join(
            'status',
            'status.id_status = request_service.id_status',
            'left'
        );

        $this->db->where_in('request_service.id_status', [1,2,4]);
        $this->db->where_in('worked_by', [0,$idKaryawan]);

        $this->db->order_by('request_service.id_request', 'DESC');

        return $this->db->get()->result_array();
    }

    public function update_alasan($id, $alasan){
        $this->db->where('id_request', $id);
        return $this->db->update('detail_request', [
            'keterangan' => $alasan
        ]);
    }

    public function get_kategori_nama($id_kategori){
        return $this->db->get_where('kategori', ['id_kategori' => $id_kategori])->row_array();
    }

    public function get_user_login($id_user){
        $this->db_mentor->select('*');
        $this->db_mentor->from('ms_karyawan');
        $this->db_mentor->limit(1);
        return $this->db_mentor->get()->row_array();
    }

    public function generate_no_request(){
        date_default_timezone_set('Asia/Jakarta');

        $tanggal = date('Ymd');

        $this->db->like('no_request', 'REQ-'.$tanggal, 'after');
        $this->db->from('request_service');
        $jumlah = $this->db->count_all_results() + 1;

        return 'REQ-'.$tanggal.'-'.str_pad($jumlah, 3, '0', STR_PAD_LEFT);
    }

    public function insert_request($header, $detail, $kategori){
        // insert ke request_service
        $this->db->insert('request_service', $header);
        $id_request = $this->db->insert_id();

        // insert ke detail_request
        $detail['id_request'] = $id_request;
        $this->db->insert('detail_request', $detail);

        // insert ke kategori
        $kategori['id_request'] = $id_request;
        $this->db->insert('kategori', $kategori);
    }

    public function get_request_by_karyawan($id_user){
        $this->db->select('
            request_service.id_request,
            request_service.no_request,
            request_service.id_status,
            request_service.created_date,

            kategori.kategori,

            detail_request.keterangan_request,
            detail_request.nama_karyawan,
            detail_request.departemen,
            detail_request.keterangan,

            status.nama_status
        ');

        $this->db->from('request_service');

        $this->db->join('detail_request', 'detail_request.id_request = request_service.id_request', 'left');
        $this->db->join('kategori', 'kategori.id_request = request_service.id_request', 'left');
        $this->db->join('status', 'status.id_status = request_service.id_status', 'left');

        $this->db->where('request_service.id_user', $id_user);

        $this->db->group_by('request_service.id_request');

        $this->db->order_by('request_service.id_request', 'DESC');

        return $this->db->get()->result_array();
    }

    public function get_detail_request($id){
        $this->db->select('
            request_service.id_request,
            request_service.no_request,
            request_service.id_user,
            request_service.id_status,
            request_service.created_date,
            request_service.updated_date,

            kategori.kategori,

            detail_request.nama_karyawan,
            detail_request.departemen,
            detail_request.tanggal_request,
            detail_request.keterangan_request,
            detail_request.keterangan,

            status.nama_status
        ');
        $this->db->from('request_service');
        $this->db->join('kategori', 'kategori.id_request = request_service.id_request', 'left');
        $this->db->join('detail_request', 'detail_request.id_request = request_service.id_request', 'left');
        $this->db->join('status', 'status.id_status = request_service.id_status', 'left');
        $this->db->where('request_service.id_request', $id);

        return $this->db->get()->row_array();
    }

    public function get_all(){
        $this->db->select('
            request_service.id_request,
            request_service.no_request,
            request_service.id_user,
            request_service.id_status,
            request_service.created_date,

            kategori.kategori,
            status.nama_status,

            detail_request.nama_karyawan,
            detail_request.departemen,
            detail_request.tanggal_request,
            detail_request.keterangan_request,
            detail_request.keterangan
        ');
        $this->db->from('request_service');
        $this->db->join('kategori', 'kategori.id_request = request_service.id_request', 'left');
        $this->db->join('status', 'status.id_status = request_service.id_status', 'left');
        $this->db->join('detail_request', 'detail_request.id_request = request_service.id_request', 'left');
        $this->db->order_by('request_service.id_request', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_by_user($id_user){
        $this->db->select('
            request_service.id_request,
            request_service.no_request,
            request_service.id_user,
            request_service.id_status,
            request_service.created_date,
            request_service.start_date,
            request_service.end_date,
            request_service.finished_date,
            request_service.worked_by,

            kategori.kategori,

            status.nama_status,

            detail_request.nama_karyawan,
            detail_request.departemen,
            detail_request.tanggal_request,
            detail_request.keterangan_request,
            detail_request.keterangan
        ');
        $this->db->from('request_service');
        $this->db->join('kategori', 'kategori.id_request = request_service.id_request', 'left');
        $this->db->join('status', 'status.id_status = request_service.id_status', 'left');
        $this->db->join('detail_request', 'detail_request.id_request = request_service.id_request', 'left');
        
        $this->db->join('tiket.ms_karyawan as mk', 'mk.id = request_service.worked_by', 'left');

        $this->db->where('request_service.id_user', $id_user);
        $this->db->order_by('request_service.id_request', 'ASC');

        return $this->db->get()->result_array();
    }

    public function get_by_id($id){
        $this->db->select('
            request_service.id_request,
            request_service.no_request,
            request_service.id_user,
            request_service.id_status,
            request_service.created_date,
            request_service.updated_date,

            kategori.kategori,
            status.nama_status,

            detail_request.nama_karyawan,
            detail_request.departemen,
            detail_request.tanggal_request,
            detail_request.keterangan_request,
            detail_request.keterangan
        ');
        $this->db->from('request_service');
        $this->db->join('kategori', 'kategori.id_request = request_service.id_request', 'left');
        $this->db->join('status', 'status.id_status = request_service.id_status', 'left');
        $this->db->join('detail_request', 'detail_request.id_request = request_service.id_request', 'left');
        $this->db->where('request_service.id_request', $id);

        return $this->db->get()->row_array();
    }

    public function get_nama_it($id){
        $this->db_mentor->select('nama_karyawan');
        $this->db_mentor->from('ms_karyawan');
        $this->db_mentor->where('id', $id);
        return $this->db_mentor->get()->row_array();
    }

    public function update_status($id, $data){
        $this->db->where('id_request', $id);
        return $this->db->update('request_service', $data);
    }

     public function update_status_detail($id, $data){
        $this->db->where('id_request', $id);
        return $this->db->update('detail_request', $data);
    }

    public function count_all(){
        return $this->db->count_all('request_service');
    }

    public function count_by_status($id_status){
        return $this->db->where('id_status', $id_status)->count_all_results('request_service');
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_service extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Request_model', 'rm');

        if(!$this->session->userdata('login')){
            redirect('login');
        }
    }

    public function index(){
        $data['title'] = 'Request Service';
        $data['kategori'] = $this->rm->get_kategori(); // ambil kategori untuk halaman pilihan

        $this->load->view('templates/header', $data);
        $this->load->view('request/index', $data);
        $this->load->view('templates/footer');
    }

    public function create($id_kategori = null){
        if(!$id_kategori){
            redirect('request_service');
        }

        $data['title'] = 'Request Service';
        $data['id_kategori'] = $id_kategori;

        // mapping manual kategori
        $kategori_list = [
            1 => 'Hardware',
            2 => 'Software',
            3 => 'Jaringan',
            4 => 'Lain-lain'
        ];

        $data['kategori_nama'] = isset($kategori_list[$id_kategori]) ? $kategori_list[$id_kategori] : '';

        $this->load->view('templates/header', $data);
        $this->load->view('request/create', $data);
        $this->load->view('templates/footer');
    }

    public function store(){
        date_default_timezone_set('Asia/Jakarta');

        $header = [
            'no_request'   => $this->rm->generate_no_request(),
            'id_user'      => $this->session->userdata('id_user'),
            'id_status'    => 1, // Pending
            'created_date' => date('Y-m-d H:i:s')
        ];

        $karyawan = $this->rm->get_datakaryawan($this->session->userdata('id_karyawan'));

        $detail = [
            'nama_karyawan'      => $karyawan['nama_karyawan'],
            'departemen'         => $karyawan['departemen'], // 🔥 ini udah nama
            'tanggal_request'    => date('Y-m-d H:i:s'),
            'keterangan_request' => $this->input->post('keterangan_request'),
            'keterangan' => $this->input->post('keterangan'),
        ];

        $kategori = [
            'kategori'        => $this->input->post('kategori'),
        ];

        $this->rm->insert_request($header, $detail, $kategori);

        $this->session->set_flashdata('success', 'Request berhasil diajukan');
        redirect('request_service/history');
    }

    public function konfirmasi($id){
        date_default_timezone_set('Asia/Jakarta');

        $data = [
            'id_status' => 5,
            'finished_date' => date('Y-m-d H:i:s') 
        ];

        $this->db->where('id_request', $id);
        $this->db->update('request_service', $data);

        redirect('request_service/history');
    }

    public function history(){
        $data['title'] = 'History Request Saya';
        $data['request'] = $this->rm->get_by_user($this->session->userdata('id_user'));

        $this->load->view('templates/header', $data);
        $this->load->view('request/history', $data);
        $this->load->view('templates/footer');
    }

    public function detail($id){
        $data['title'] = 'Detail Request';
        $data['request'] = $this->rm->get_detail_request($id);

        if(!$data['request']){
            show_404();
        }

        if($this->session->userdata('is_it') != 1){
            if($data['request']['id_user'] != $this->session->userdata('id_user')){
                show_404();
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('request/detail', $data);
        $this->load->view('templates/footer');
    }

    public function edit_status($id){
        if($this->session->userdata('is_it') != 1){
            show_404();
        }

        $data['title'] = 'Update Status Request';
        $data['request'] = $this->rm->get_detail_request($id);

        if(!$data['request']){
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('request/edit_status', $data);
        $this->load->view('templates/footer');
    }

    public function update_status($id){
        if($this->session->userdata('is_it') != 1){
            show_404();
        }

        date_default_timezone_set('Asia/Jakarta');

        $update = [
            'id_status'    => $this->input->post('id_status'),
            'updated_by'   => $this->session->userdata('username'),
            'updated_date' => date('Y-m-d H:i:s')
        ];

        $this->rm->update_status($id, $update);

        $this->session->set_flashdata('success', 'Status request berhasil diupdate');
        redirect('request_service/history');
    }

    public function approve($id_request){
        $data = [
            'id_status' => 5, // misal DONE
            'finished_date' => date('Y-m-d H:i:s')
        ];

        $this->db->where('id_request', $id_request);
        $this->db->update('request_service', $data);

        redirect('request_service');
    }

}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct(){
        parent::__construct();

        if($this->session->userdata('login') != TRUE){
            redirect('login');
        }

        if($this->session->userdata('is_it') != 1){
            redirect('dashboard');
        }

        $this->load->model('Kategori_model', 'km');
    }

    public function index(){
        $data['kategori'] = $this->km->get_all();

        $this->load->view('templates/header');
        $this->load->view('kategori/index', $data);
        $this->load->view('templates/footer');
    }

    public function create(){
        $this->load->view('templates/header');
        $this->load->view('kategori/create');
        $this->load->view('templates/footer');
    }

    public function store(){
        $data = array(
            'kategori' => $this->input->post('kategori'),
            'kategori_detail' => $this->input->post('kategori_detail')
        );

        $this->km->insert($data);
        $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
        redirect('kategori');
    }

    public function edit($id){
        $data['kategori'] = $this->km->get_by_id($id);

        $this->load->view('templates/header');
        $this->load->view('kategori/edit', $data);
        $this->load->view('templates/footer');
    }

    public function update($id){
        $data = array(
            'kategori' => $this->input->post('kategori'),
            'kategori_detail' => $this->input->post('kategori_detail')
        );

        $this->km->update($id, $data);
        $this->session->set_flashdata('success', 'Kategori berhasil diupdate!');
        redirect('kategori');
    }

    public function delete($id){
        $this->km->delete($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
        redirect('kategori');
    }
}
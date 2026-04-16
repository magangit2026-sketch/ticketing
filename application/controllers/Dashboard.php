<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct(){
        parent::__construct();

        if($this->session->userdata('login') != TRUE){
            redirect('login');
        }

        $this->load->model('Request_model', 'rm');
    }

    public function index(){
        $data['total']     = $this->rm->count_all();
        $data['diajukan']  = $this->rm->count_by_status(1);
        $data['diproses']  = $this->rm->count_by_status(2);
        $data['ditolak']   = $this->rm->count_by_status(3);
        $data['selesai']   = $this->rm->count_by_status(4);

        $this->load->view('templates/header');
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
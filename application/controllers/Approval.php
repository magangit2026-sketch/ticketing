<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval extends CI_Controller {

    public function __construct(){
        parent::__construct();

        if($this->session->userdata('login') != TRUE){
            redirect('login');
        }

        $this->load->model('Request_model', 'rm');
    }

    public function index(){
        $data['title'] = 'Approval Request Service';
        $data['approval'] = $this->rm->get_request_approval();
        $data['teams'] = $this->rm->get_it_team();
        

        $this->load->view('templates/header', $data);
        $this->load->view('approval', $data);
        $this->load->view('templates/footer');
    }

    public function history(){
        $data['title'] = 'History IT';
        $data['approval_history'] = $this->rm->get_history_it();
     
        $this->load->view('templates/header', $data);
        $this->load->view('approval_history', $data);
        $this->load->view('templates/footer');
    }

    public function proses($id){
    date_default_timezone_set('Asia/Jakarta');

    $this->db->where('id_request', $id);
    $this->db->update('request_service', [
        'id_status' => 2, // Diproses
        'worked_by' => $this->session->userdata('id_karyawan'),
        'start_date' => date('Y-m-d H:i:s') 
    ]);

    redirect('approval');
}

    public function selesai(){
        date_default_timezone_set('Asia/Jakarta');
        $id = $this->input->post('idRequest');
        $alasan = $this->input->post('alasan');

        $this->rm->update_status($id, [
            'updated_date'=> date('Y-m-d'),
            'id_status' => 4,
            'end_date' => date('Y-m-d H:i:s')
        ]);

        $this->rm->update_status_detail($id, [
            'keterangan' => $alasan
        ]);


        redirect('approval');
    }

     public function asign(){
        date_default_timezone_set('Asia/ Jakarta');
        $id = $this->input->post('idRequestAsign');
        $alasan = $this->input->post('alasan');
        $asign = $this->input->post('asign');

        $this->rm->update_status($id, [
            'updated_date'=> date('Y-m-d'),
            'worked_by' => $asign,
            'is_asigned' => 1
        ]);

        $this->rm->update_status_detail($id, [
            'keterangan_asign' => $alasan
        ]);


        redirect('approval');
    }

    public function tolak(){
        $id = $this->input->post('id_request');
        $alasan = $this->input->post('alasan');

        if(empty($id)){
            redirect('approval');
        }

        $data = $this->rm->get_by_id($id);

        if(!$data || $data['id_status'] != 1){
            redirect('approval');
        }

        // update status
        $this->rm->update_status($id, [
            'updated_date'=> date('Y-m-d'),
            'id_status' => 3
        ]);

        // simpan alasan
         $this->rm->update_status_detail($id, [
            'keterangan' => $alasan
        ]);

        redirect('approval');
    }

    public function export_excel(){

    $data = $this->rm->get_history_it();

    // HEADER FILE EXCEL
    header("Content-Type: application/vnd.ms-excel");

    $filename = "Total Service Aset Tanggal ".date('Y-m-d H_i_s').".xls";
    header("Content-Disposition: attachment; filename=\"$filename\"");

    echo "
    <table border='1'>
        <tr>
            <th colspan='12' style='background:#0d6efd; color:white; text-align:center; font-size:16px;'>
                HISTORY IT - ".date('Y-m-d H:i:s')."
            </th>
        </tr>

        <tr style='background:#0d6efd; color:white; text-align:center;'>
            <th>No</th>
            <th>No Request</th>
            <th>Nama Karyawan</th>
            <th>Departemen</th>
            <th>Kategori</th>
            <th>Tanggal Request</th>
            <th>Durasi</th>
            <th>Tanggal Selesai</th>
            <th>Ket Request</th>
            <th>Ket Pengerjaan</th>
            <th>IT Support</th>
            <th>Status</th>
        </tr>
    ";

    $no = 1;

    foreach($data as $ah){

        // IT Support
        $nama_it = '-';
        if(!empty($ah['worked_by'])){
            $it = $this->rm->get_nama_it($ah['worked_by']);
            $nama_it = !empty($it['nama_karyawan']) ? $it['nama_karyawan'] : '-';
        }

        // Status
        if($ah['id_status'] == 1){
            $status = 'Pending';
        } elseif($ah['id_status'] == 2){
            $status = 'Diproses';
        } elseif($ah['id_status'] == 3){
            $status = 'Ditolak';
        } else {
            $status = 'Selesai';
        }

        // Durasi
        if(!empty($ah['start_date']) && !empty($ah['end_date'])){
            $durasi = date('d-m-Y H:i', strtotime($ah['start_date'])) .
                      " s/d " .
                      date('d-m-Y H:i', strtotime($ah['end_date']));
        } else {
            $durasi = '-';
        }

        echo "<tr>
                <td>".$no++."</td>
                <td>".$ah['no_request']."</td>
                <td>".$ah['nama_karyawan']."</td>
                <td>".$ah['departemen']."</td>
                <td>".$ah['kategori']."</td>
                <td>".date('d-m-Y H:i', strtotime($ah['created_date']))."</td>
                <td>".$durasi."</td>
                <td>".(!empty($ah['finished_date']) ? date('d-m-Y H:i', strtotime($ah['finished_date'])) : '-')."</td>
                <td>".$ah['keterangan_request']."</td>
                <td>".$ah['keterangan']."</td>
                <td>".$nama_it."</td>
                <td>".$status."</td>
              </tr>";
    }

    echo "</table>";
    exit;
}
}
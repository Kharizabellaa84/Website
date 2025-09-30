<?php
class Murid extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Murid_model');
        $this->load->helper('form');
    }

    public function index()
    {
        $data['murid'] = $this->Murid_model->get_murid_data();
        $data ['title']='Data Murid';
        $this->load->view('template/header', $data);
        $this->load->view('murid/index');
        $this->load->view('template/footer');
    }

    public function edit_murid($murid_id)
    {
        $data['murid'] = $this->Murid_model->get_murid_by_id($murid_id);
        $data ['title']='Edit Data Murid';
        $this->load->view('template/header', $data);
        $this->load->view('murid/update', $data);
        $this->load->view('template/footer');
    }

    public function update_murid()
    {
        $murid_id = $this->input->post('murid_id');
        $data = array(
            'nama' => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'kelamin' => $this->input->post('kelamin')
        );
        $this->Murid_model->update_murid($murid_id, $data);
        redirect('murid');
    }
    public function delete_murid($murid_id)
    {
        $this->Murid_model->delete_murid($murid_id);
        redirect('murid'); // Redirect kembali ke halaman "murid" setelah penghapusan
    }
    public function tambah_murid()
    {
        $data ['title']='Tambah Data Murid';
        $this->load->view('template/header', $data);
        $this->load->view('murid/tambah',);
        $this->load->view('template/footer');
    }

    public function proses_tambah_murid()
    {
        $data = array(
            'nama' => $this->input->post('nama'),
            'alamat' => $this->input->post('alamat'),
            'kelamin' => implode(", ", $this->input->post('kelamin'))
        );
        $murid_id = $this->Murid_model->tambah_murid($data);
        redirect('murid');
    }
}

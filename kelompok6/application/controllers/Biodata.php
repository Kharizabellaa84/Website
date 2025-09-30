<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Biodata extends CI_Controller
{

    public function index()
    {
        $data['title'] = "Biodata";
        $this->load->view('template/header', $data);
        $this->load->view('pages/biodata');
        $this->load->view('template/footer');
    }

    public function hasil()
    {
        // Ambil data dari form
        $absen = $this->input->post('absen');
        $tugas = $this->input->post('tugas');
        $uts = $this->input->post('uts');
        $uas = $this->input->post('uas');

        // Hitung nilai biodata sesuai rumus
        $nilai = (0.10 * $absen) + (0.20 * $tugas) + (0.30 * $uts) + (0.40 * $uas);

        // Data biodata
        $data['nim'] = $this->input->post('nim');
        $data['nama'] = $this->input->post('nama');
        $data['alamat'] = $this->input->post('alamat');
        $data['kelompok'] = $this->input->post('kelompok');
        $data['absen'] = $absen;
        $data['tugas'] = $tugas;
        $data['uts'] = $uts;
        $data['uas'] = $uas;
        $data['total'] = $nilai;

        // Tampilkan nilai biodata
        $data['title'] = " Hasil Biodata";
        $this->load->view('template/header', $data);
        $this->load->view('pages/hasil');
        $this->load->view('template/footer');
    }
}

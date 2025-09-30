<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    function kel6()
    {
        $data['title'] ="Anggota kelompok";
        $this->load->view('template/header', $data);
        $this->load->view('pages/anggota');
        $this->load->view('template/footer');
    }
}

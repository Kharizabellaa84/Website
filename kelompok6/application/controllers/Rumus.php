<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rumus extends CI_Controller
{

    function index()
    {
        $data ['title']='Rumus Lingkaran';
        $this->load->view('template/header', $data);
        $this->load->view('pages/rumus');
        $this->load->view('template/footer');
    }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function index()
	{
		$data ['title']='SMAN 8 Depok';
		$this->load->view('template/header', $data);
		$this->load->view('pages/index');
		$this->load->view('template/footer');
	}
}

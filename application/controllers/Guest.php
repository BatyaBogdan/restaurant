<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guest extends CI_Controller {
	public function index()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_role') == 1){
			$this->load->view('temp/navbar_client.php');
		}
		else if($this->session->userdata('id_role') == 2){
			$this->load->view('temp/navbar_officiant.php');
		}
		else if($this->session->userdata('id_role') == 3){
			$this->load->view('temp/navbar_cook.php');
		}
		else if($this->session->userdata('id_role') == 4){
			$this->load->view('temp/navbar_chef.php');
		}
		else if($this->session->userdata('id_role') == 5){
			$this->load->view('temp/navbar_accountant.php');
		}
		else if($this->session->userdata('id_role') == 6){
			$this->load->view('temp/navbar_director.php');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('guest/index.php');
		$this->load->view('temp/footer.php');
	}
}

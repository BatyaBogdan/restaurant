<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Guest extends CI_Controller
{
	public function index()
	{
		$this->load->view('temp/header.php');
		if ($this->session->userdata('id_role') == 1) {
			$this->load->view('temp/navbar_client.php');
			redirect('client/client_main');
		} else if ($this->session->userdata('id_role') == 2) {
			$this->load->view('temp/navbar_officiant.php');
		} else if ($this->session->userdata('id_role') == 3) {
			$this->load->view('temp/navbar_cook.php');
		} else if ($this->session->userdata('id_role') == 4) {
			$this->load->view('temp/navbar_chef.php');
		} else if ($this->session->userdata('id_role') == 5) {
			$this->load->view('temp/navbar_accountant.php');
		} else if ($this->session->userdata('id_role') == 6) {
			$this->load->view('temp/navbar_director.php');
		} else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->model('Dish_model');
		$this->load->model('Category_model');
		$data['menu'] = $this->Dish_model->select_dishes();
		if (!empty($_POST)) {
			$category_name = $_POST['category_name'];
			$data['menu'] = $this->Category_model->dishes_category($category_name);
			if ($category_name == "") {
				$data['menu'] = $this->Dish_model->select_dishes();
			}
		}
		$this->load->model('Table_model');
		$data['tables'] = $this->Table_model->select_tables();
		$this->load->view('guest/index.php', $data);
		$this->load->view('temp/footer.php');
	}
}
?>
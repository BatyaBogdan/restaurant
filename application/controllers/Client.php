<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Client extends CI_Controller
{
	public function client_main()
	{
		$this->load->view('temp/header.php');
		if ($this->session->userdata('id_role') == 1) {
			$this->load->view('temp/navbar_client.php');
		} else if ($this->session->userdata('id_role') == 2) {
			redirect('guest/index');
		} else if ($this->session->userdata('id_role') == 3) {
			redirect('guest/index');
		} else if ($this->session->userdata('id_role') == 4) {
			redirect('guest/index');
		} else if ($this->session->userdata('id_role') == 5) {
			redirect('guest/index');
		} else if ($this->session->userdata('id_role') == 6) {
			redirect('guest/index');
		} else {
			redirect('auth/login');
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
		$this->load->view('client/main.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function cabinet()
	{
		$id_user = $this->session->userdata('id_user');
		$this->load->view('temp/header.php');
		$this->load->view('temp/navbar_client.php');
		$this->load->model('Reservation_model');
		$data['reservation'] = $this->Reservation_model->reservation_client($id_user);
		$this->load->view('client/cabinet.php', $data);
		$this->load->view('temp/footer.php');
		//$reservation_date = $_POST['reservation_date'];
		//$reservation_time = $_POST['reservation_time'];
		//$reservation_create = date('Y-m-d H:i:s');
	}
	public function add_reservation()
	{
		$this->load->model('Reservation_model');
		if (!empty($_POST)) {
			$id_user = $this->session->userdata('id_user');
			$id_table = $_POST['id_table'];
			$reservation_date = $_POST['reservation_date'];
			$reservation_time = $_POST['reservation_time'];
			$check = $this->Reservation_model->reservation_check($reservation_date, $reservation_time, $id_table);
			if ($check) {
				$this->session->set_flashdata('table_error', 'На это время столик уже забронирован');
				redirect('client/client_main');
			} else {
				$guests_count = $_POST['guests_count'];
				$comment = $_POST['comment'];
				$reservation_created = date('Y-m-d H:i:s');
				$res = $this->Reservation_model->reservation_insert($id_user, $id_table, $reservation_date, $reservation_time, $guests_count, $comment, $reservation_created);
				$this->load->model('table_model');
				$this->table_model->update_status('Забронирован', $id_table);
				redirect('client/cabinet');
			}
		}
	}
	public function delete()
	{
		$id_reservation = $this->uri->segment(3, 0);
		$this->load->model('Reservation_model');
		$this->Reservation_model->reservation_delete($id_reservation);
		redirect('client/cabinet');
	}
}
?>
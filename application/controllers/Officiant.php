<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Officiant extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('dish_model');
        $this->load->model('order_model');
        $this->load->model('order_item_model');
        $this->load->model('table_model');
		$this->load->model('reservation_model');
    }
	public function panel()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_role') == 1){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 2){
			$this->load->view('temp/navbar_officiant.php');
		}
		else if($this->session->userdata('id_role') == 3){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 4){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 5){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 6){
			redirect('guest/index');
		}
		else {
			redirect('auth/login');
		}
		$data['dishes'] = $this->dish_model->select_dishes();
		$this->load->view('officiant/panel.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function get_order() {
        $table = $_POST['table'];
        $table_data = $this->table_model->select_table_number($table);
        if(!$table_data) {
            echo json_encode(['error' => 'Столик не найден']);
            return;
        }
        $order = $this->order_model->select_active_order_table($table_data['id_table']);
        if(!$order) {
            echo json_encode(['error' => 'Нет заказа']);
            return;
        }
        $items = $this->order_item_model->select_items_order($order['id_order']);
        echo json_encode([
            'id' => $order['id_order'],
            'table' => $table_data['number'],
            'items' => $items
        ]);
    }
    
    public function save_order() {
        $order_id = $_POST['order_id'];
        $items = json_decode($_POST['items'], true);
        $this->order_item_model->delete_all_items($order_id);
        foreach($items as $row) {
            $this->order_item_model->add_item($order_id, $row['id'], $row['quantity']);
        }
        $this->order_model->update_total($order_id);
        echo json_encode(['ok' => 1]);
    }

	public function hall()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_role') == 1){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 2){
			$this->load->view('temp/navbar_officiant.php');
		}
		else if($this->session->userdata('id_role') == 3){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 4){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 5){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 6){
			redirect('guest/index');
		}
		else {
			redirect('auth/login');
		}
		$data['tables'] = $this->table_model->select_tables();
		$this->load->model('reservation_model');
		foreach($data['tables'] as $key => $table) {
			if($table['status'] == 'Забронирован') {
				$reservation = $this->reservation_model->get_active_reservation($table['id_table']);
				if($reservation) {
					$data['tables'][$key]['id_reservation'] = $reservation['id_reservation'];
					$data['tables'][$key]['id_user'] = $reservation['id_user'];
				}
			}
		}
		
		$this->load->view('officiant/hall.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function order_confirm(){
		if(!empty($_POST)){
			$id_officiant = $this->session->userdata('id_user');
			$id_reservation = $_POST['id_reservation'];
			$id_user = $_POST['id_user'];
			$id_table = $_POST['id_table'];
			$order_created = date('Y-m-d H:i:s');
			$this->reservation_model->confrim_order($id_reservation);
			$this->table_model->update_status('Занят', $id_table);
			$this->order_model->create_order($id_reservation, $id_user, $id_officiant, $id_table, $order_created);
			redirect('officiant/hall');
		}
	}
	public function orders()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_role') == 1){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 2){
			$this->load->view('temp/navbar_officiant.php');
		}
		else if($this->session->userdata('id_role') == 3){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 4){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 5){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 6){
			redirect('guest/index');
		}
		else {
			redirect('auth/login');
		}
		$data['orders'] = $this->order_model->select_orders();
		$this->load->view('officiant/orders.php', $data);
		$this->load->view('temp/footer.php');
	}
	public function order_create()
	{
		$this->load->view('temp/header.php');
		if($this->session->userdata('id_role') == 1){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 2){
			$this->load->view('temp/navbar_officiant.php');
		}
		else if($this->session->userdata('id_role') == 3){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 4){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 5){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 6){
			redirect('guest/index');
		}
		else {
			redirect('auth/login');
		}
		$this->load->view('officiant/order_create.php');
		$this->load->view('temp/footer.php');
	}
	public function order_cancel(){
		if(!empty($_POST)){
			$id_order = $_POST['id_order'];
			$order = $this->order_model->select_order($id_order);
			$this->order_model->cancel_order($id_order);
			if($order) {
				$this->table_model->update_status('Свободен', $order['id_table']);
			}
			redirect('officiant/orders');
		}
	}
	public function order_complete(){
		if(!empty($_POST)){
			$id_order = $_POST['id_order'];
			$order = $this->order_model->select_order($id_order);
			$this->order_model->complete_order($id_order);
			$this->table_model->update_status('Свободен', $order['id_table']);
			if($order['id_reservation'] > 0) {
				$this->reservation_model->update_status('Завершен', $order['id_reservation']);
			}
			redirect('officiant/orders');
		}
	}
	public function order_complete(){
		if(!empty($_POST)){
			$id_order = $_POST['id_order'];
			$order = $this->order_model->select_order($id_order);
			$this->order_model->complete_order($id_order);
			$this->table_model->update_status('Свободен', $order['id_table']);
			if(isset($order['id_reservation']) && $order['id_reservation'] > 0) {
				$this->load->model('reservation_model');
				$this->reservation_model->update_status('Завершен', $order['id_reservation']);
			}
			redirect('officiant/orders');
		}
	}
	public function order_pay(){
    if(!empty($_POST)){
        $this->load->model('payment_model');
        $id_order = $_POST['id_order'];
        $payment_type = $_POST['payment_type'];
        $order = $this->order_model->select_order($id_order);
        $this->payment_model->add_payment($id_order, $order['total'], $payment_type);
        $this->order_model->mark_paid($id_order);
        redirect('officiant/orders');
    }
}
}

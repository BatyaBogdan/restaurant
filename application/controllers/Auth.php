<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
	public function login(){
		$data['title'] = 'Авторизация';
		$this->load->view('temp/header.php', $data);
		if($this->session->userdata('id_role') == 1){
			redirect('client/index');
		}
		else if($this->session->userdata('id_role') == 2){
			redirect('guest/index');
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
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('auth/login.php');
		$this->load->view('temp/footer.php');		
	}
	public function sign_in(){
		if(!empty($_POST)){
			$login = $_POST['login'];
			$password = $_POST['password'];
			$this->load->model('user_model');
			$user = $this->user_model->check_user($login, $password);
			if($user){
				$user = array(
					'id_user' => $user['id_user'],
					'first_name' => $user['first_name'],
					'email' => $user['email'],
					'id_role' => $user['id_role']
				);
				$this->session->set_userdata($user);
				if($this->session->userdata('id_role') == 1){
					redirect('client/client_main');
				}
				else if($this->session->userdata('id_role') == 2){
					redirect('officiant/hall');
				}
				else if($this->session->userdata('id_role') == 3){
					redirect('orders/ord_cook');
				}
				else if($this->session->userdata('id_role') == 4){
					redirect('orders/ord_menu');
				}
				else if($this->session->userdata('id_role') == 5){
					redirect('accountant/report');
				}
				else if($this->session->userdata('id_role') == 6){
					redirect('director/report');
				}
				else {
					redirect('guest/index');
				}
			}
			
		}
	}
	public function register(){
		$data['title'] = 'Регистрация';
		$this->load->view('temp/header.php', $data);
		if($this->session->userdata('id_role') == 1){
			redirect('guest/index');
		}
		else if($this->session->userdata('id_role') == 2){
			redirect('guest/index');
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
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('auth/register.php');
		$this->load->view('temp/footer.php');		
	}
	public function sign_up(){
		if(!empty($_POST)){
			$this->load->model('user_model');
			$first_name = $_POST['first_name'];
			$email = $_POST['email'];
			$login = $_POST['login'];
			$password = $_POST['password'];
			$repass = $_POST['repass'];
			if($password != $repass){
				$this->session->set_flashdata('error', 'Пароли не совпадают');
				redirect('auth/register');
			}
			$check = $this->user_model->check_login($login);
			if($check->num_rows() > 0){
				$this->session->set_flashdata('login', 'Такой логин существует');
				redirect('auth/register');
			}
			else {
				$this->user_model->create_user($first_name, $email, $login, $password);
				$this->session->set_flashdata('reg', 'Вы успешно зарегистрировались!');
				redirect('auth/login');
			}
			
		}
	}
	public function logout(){
		session_destroy();
		redirect('guest/index');
	}
}

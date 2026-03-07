<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        $this->load->model('dish_model');
        $this->load->model('order_model');
        $this->load->model('order_item_model');
        $this->load->model('table_model');
        $this->load->model('reservation_model');
        $this->load->model('payment_model');
        $this->load->model('user_model');
        
        header('Content-Type: application/json');
    }
    
    // ==================== DISHES ====================
    
    public function dishes() {
        $dishes = $this->dish_model->select_dishes();
        echo json_encode($dishes);
    }
    
    public function dish($id) {
        $dish = $this->dish_model->select_dish($id);
        if($dish) {
            echo json_encode($dish);
        } else {
            echo json_encode(['error' => 'Блюдо не найдено']);
        }
    }
    
    // ==================== TABLES ====================
    
    public function tables() {
        $tables = $this->table_model->select_tables();
        echo json_encode($tables);
    }
    
    public function table($id) {
        $table = $this->table_model->select_table($id);
        if($table) {
            echo json_encode($table);
        } else {
            echo json_encode(['error' => 'Столик не найден']);
        }
    }
    
    // ==================== ORDERS ====================
    
    public function orders() {
        $orders = $this->order_model->select_orders();
        echo json_encode($orders);
    }
    
    public function order($id) {
        $order = $this->order_model->select_order($id);
        if($order) {
            $items = $this->order_item_model->select_items_order($id);
            $order['items'] = $items;
            echo json_encode($order);
        } else {
            echo json_encode(['error' => 'Заказ не найден']);
        }
    }
    
    public function order_by_table($number) {
        $table = $this->table_model->select_table_number($number);
        if(!$table) {
            echo json_encode(['error' => 'Столик не найден']);
            return;
        }
        
        $order = $this->order_model->select_active_order_table($table['id_table']);
        if(!$order) {
            echo json_encode(['error' => 'Нет активного заказа']);
            return;
        }
        
        $items = $this->order_item_model->select_items_order($order['id_order']);
        $order['items'] = $items;
        echo json_encode($order);
    }
    
    public function create_order() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $id_reservation = isset($data['id_reservation']) ? $data['id_reservation'] : 0;
        $id_user = $data['id_user'];
        $id_officiant = $data['id_officiant'];
        $id_table = $data['id_table'];
        $order_created = date('Y-m-d H:i:s');
        
        $result = $this->order_model->create_order($id_reservation, $id_user, $id_officiant, $id_table, $order_created);
        
        if($result) {
            $order_id = $this->db->insert_id();
            
            if(isset($data['items'])) {
                foreach($data['items'] as $item) {
                    $this->order_item_model->add_item($order_id, $item['id_dish'], $item['quantity']);
                }
                $this->order_model->update_total($order_id);
            }
            
            echo json_encode(['success' => true, 'id_order' => $order_id]);
        } else {
            echo json_encode(['error' => 'Ошибка создания заказа']);
        }
    }
    
    public function update_order_status($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        $status = $data['status'];
        
        $result = $this->order_model->update_order_status($id, $status);
        
        if($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Ошибка обновления']);
        }
    }
    
    // ==================== RESERVATIONS ====================
    
    public function create_reservation() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $id_user = $data['id_user'];
        $id_table = $data['id_table'];
        $reservation_date = $data['reservation_date'];
        $reservation_time = $data['reservation_time'];
        $guests_count = $data['guests_count'];
        $comment = isset($data['comment']) ? $data['comment'] : '';
        $reservation_created = date('Y-m-d H:i:s');
        
        $check = $this->reservation_model->reservation_check($reservation_date, $reservation_time, $id_table);
        
        if($check) {
            echo json_encode(['error' => 'Время уже занято']);
            return;
        }
        
        $result = $this->reservation_model->reservation_insert($id_user, $id_table, $reservation_date, $reservation_time, $guests_count, $comment, $reservation_created);
        
        if($result) {
            $this->table_model->update_status('Забронирован', $id_table);
            $reservation_id = $this->db->insert_id();
            echo json_encode(['success' => true, 'id_reservation' => $reservation_id]);
        } else {
            echo json_encode(['error' => 'Ошибка создания брони']);
        }
    }
    
    public function confirm_reservation($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $sql = "SELECT * FROM reservations WHERE id_reservation = ?";
        $query = $this->db->query($sql, array($id));
        $reservation = $query->row_array();
        
        if(!$reservation) {
            echo json_encode(['error' => 'Бронь не найдена']);
            return;
        }
        
        $this->reservation_model->confrim_order($id);
        $this->table_model->update_status('Занят', $reservation['id_table']);
        
        $id_officiant = isset($data['id_officiant']) ? $data['id_officiant'] : 0;
        $order_created = date('Y-m-d H:i:s');
        $this->order_model->create_order($id, $reservation['id_user'], $id_officiant, $reservation['id_table'], $order_created);
        
        echo json_encode(['success' => true]);
    }
    
    public function delete_reservation($id) {
        $sql = "SELECT * FROM reservations WHERE id_reservation = ?";
        $query = $this->db->query($sql, array($id));
        $reservation = $query->row_array();
        
        if($reservation) {
            $this->table_model->update_status('Свободен', $reservation['id_table']);
        }
        
        $this->reservation_model->reservation_delete($id);
        echo json_encode(['success' => true]);
    }
    
    // ==================== PAYMENTS ====================
    
    public function pay_order($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $payment_type = $data['payment_type'];
        $order = $this->order_model->select_order($id);
        
        if(!$order) {
            echo json_encode(['error' => 'Заказ не найден']);
            return;
        }
        
        $this->payment_model->add_payment($id, $order['total'], $payment_type);
        $this->order_model->mark_paid($id);
        
        echo json_encode(['success' => true]);
    }
    
    // ==================== AUTH ====================
    
    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $login = $data['login'];
        $password = $data['password'];
        
        $user = $this->user_model->check_user($login, $password);
        
        if($user) {
            unset($user['password']);
            echo json_encode($user);
        } else {
            echo json_encode(['error' => 'Неверный логин или пароль']);
        }
    }
    
    public function register() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $first_name = $data['first_name'];
        $email = $data['email'];
        $login = $data['login'];
        $password = $data['password'];
        
        $check = $this->user_model->check_login($login);
        
        if($check->num_rows() > 0) {
            echo json_encode(['error' => 'Логин уже существует']);
            return;
        }
        
        $result = $this->user_model->create_user($first_name, $email, $login, $password);
        
        if($result) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Ошибка регистрации']);
        }
    }
}
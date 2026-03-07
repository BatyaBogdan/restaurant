<?php
class Order_model extends CI_Model {
    public function select_active_order_table($id_table){
        $sql = "SELECT * FROM orders WHERE id_table = ? AND status = 'Новый заказ' ORDER BY id_order DESC LIMIT 1";
        $query = $this->db->query($sql, array($id_table));
        return $query->row_array();
    }
    public function select_orders() {
        $sql = "SELECT * FROM orders";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function select_order($id_order){
        $sql = "SELECT * FROM orders WHERE id_order = ?";
        $query = $this->db->query($sql, array($id_order));
        return $query->row_array();
    }
    public function update_total($id_order){
        $sql = "SELECT SUM(order_items.quantity * dishes.price) as total FROM order_items, dishes WHERE order_items.id_dish = dishes.id_dish AND order_items.id_order = ?";
        $query = $this->db->query($sql, array($id_order));
        $result = $query->row_array();
        $total = $result['total'];
        $sql = "UPDATE orders SET total = ? WHERE id_order = ?";
        $this->db->query($sql, array($total, $id_order));
    }
    public function cancel_order($id_order){
        $sql = "UPDATE orders SET status = 'Отменен' WHERE id_order = ?";
        $result = $this->db->query($sql, array($id_order));
        return $result;
    }
    public function create_order($id_reservation, $id_user, $id_officiant, $id_table, $order_created){
        $sql = "INSERT INTO orders (id_user, id_officiant, id_reservation, id_table, order_created, status) VALUES (?, ?, ?, ?, ?, 'Новый заказ')";
        $result = $this->db->query($sql, array($id_user, $id_officiant, $id_reservation, $id_table, $order_created));
        return $result;
    }
    public function update_order_status($id_order, $status){
        $sql = "UPDATE orders SET status = ? WHERE id_order = ?";
        return $this->db->query($sql, array($status, $id_order));
    }
    public function complete_order($id_order){
        $order_closed = date('Y-m-d H:i:s');
        $sql = "UPDATE orders SET status = 'Завершен', order_closed = ? WHERE id_order = ?";
        $result = $this->db->query($sql, array($order_closed, $id_order));
        return $result;
    }
    public function mark_paid($id_order){
        $sql = "UPDATE orders SET status = 'Оплачен' WHERE id_order = ?";
        $result = $this->db->query($sql, array($id_order));
        return $result;
    }
    public function order_ofitsiant($start_date, $end_date){
        $sql = "SELECT * FROM orders, users, tables, reservations WHERE orders.id_user = users.id_user AND orders.id_table = tables.id_table AND orders.id_reservation = reservations.id_reservation AND users.id_user and order_closed BETWEEN ? AND ?";
        $result = $this->db->query($sql, array($start_date, $end_date));
        return $result->result_array();
    }
    public function get_cook_orders(){
        $sql = "SELECT * FROM `orders`";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
}
?>
<?php
class Payment_model extends CI_Model {
    public function add_payment($id_order, $sum, $payment_type){
        $payment_created = date('Y-m-d H:i:s');
        $sql = "INSERT INTO payments (id_order, sum, payment_type, payment_created) VALUES (?, ?, ?, ?)";
        return $this->db->query($sql, array($id_order, $sum, $payment_type, $payment_created));
    }
    
    public function get_payments($id_order){
        $sql = "SELECT * FROM payments WHERE id_order = ?";
        $query = $this->db->query($sql, array($id_order));
        return $query->result_array();
    }
}
?>
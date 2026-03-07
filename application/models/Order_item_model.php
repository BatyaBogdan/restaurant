<?php
class Order_item_model extends CI_Model {
    public function select_items_order($id_order) {
        $sql = "SELECT order_items.*, dish_name, dishes.price 
                FROM order_items, dishes 
                WHERE order_items.id_dish = dishes.id_dish AND order_items.id_order = ?";
        $query = $this->db->query($sql, array($id_order));
        return $query->result_array();
    }
    
    public function select_item($id_order, $id_dish) {
        $sql = "SELECT * FROM order_items WHERE id_order = ? AND id_dish = ?";
        $query = $this->db->query($sql, array($id_order, $id_dish));
        return $query->row_array();
    }
    
    public function add_item($id_order, $id_dish, $quantity) {
        $sql = "INSERT INTO order_items (id_order, id_dish, quantity) VALUES (?, ?, ?)";
        $this->db->query($sql, array($id_order, $id_dish, $quantity));
    }
    
    public function update_quantity($id_order, $id_dish, $quantity) {
        $sql = "UPDATE order_items SET quantity = ? WHERE id_order = ? AND id_dish = ?";
        $this->db->query($sql, array($quantity, $id_order, $id_dish));
    }
    
    public function delete_item($id_order, $id_dish) {
        $sql = "DELETE FROM order_items WHERE id_order = ? AND id_dish = ?";
        $this->db->query($sql, array($id_order, $id_dish));
    }
    
    public function delete_all_items($id_order) {
        $sql = "DELETE FROM order_items WHERE id_order = ?";
        $this->db->query($sql, array($id_order));
    }
    public function get_orders_item()
    {
        $sql = "SELECT order_items.id_order_item, order_items.id_order, order_items.id_dish, order_items.quantity, order_items.status as item_status, orders.id_table, orders.order_created, orders.status as order_status, dishes.dish_name, categories.category_name FROM order_items, orders, dishes, categories WHERE orders.id_order = order_items.id_order AND dishes.id_dish = order_items.id_dish AND categories.id_category = dishes.id_category";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function take_order($id_order_item)
    {
        $sql = "UPDATE order_items SET status = 'Готовится' WHERE id_order_item = ?";
        $result = $this->db->query($sql, array($id_order_item));
        return $result;
    }

    public function complete_order($id_order_item)
    {
        $sql = "UPDATE order_items SET status = 'Приготовлено' WHERE id_order_item = ?";
        return $this->db->query($sql, array($id_order_item));
    }
    public function check_order_status($id_order){
        $sql = "SELECT * FROM order_items WHERE id_order = ? AND status != 'Приготовлено'";
        $query = $this->db->query($sql, array($id_order));
        
        if($query->num_rows() == 0) {
            return true;
        }
        return false;
    }
}
?>
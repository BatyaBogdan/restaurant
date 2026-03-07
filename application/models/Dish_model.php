<?php
class Dish_model extends CI_Model {
    public function select_dishes(){
        $sql = "SELECT * from dishes";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    public function select_all_dishes() {
        $sql = "SELECT * FROM dishes ORDER BY dish_name";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    public function select_dish($id_dish) {
        $sql = "SELECT * FROM dishes WHERE id_dish = ?";
        $query = $this->db->query($sql, array($id_dish));
        return $query->row_array();
    }
    public function ord_dish($id_category, $dish_name, $description, $weight, $price, $technology, $dish_image, $dish_created)
    {
        $sql = "INSERT INTO `dishes`(`id_category`, `dish_name`, `description`, `weight`, `price`, `technology`, `dish_image`, `dish_created`) VALUES (?,?,?,?,?,?,?,?)";
        $result = $this->db->query($sql, array($id_category, $dish_name, $description, $weight, $price, $technology, $dish_image, $dish_created));
        return $result;
    }

    public function ord_add()
    {
        $sql = "SELECT * FROM `dishes`";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function select_menu()
    {
        $sql = "SELECT * FROM dishes, categories WHERE categories.id_category = dishes.id_category";
        $result = $this->db->query($sql);
        return $result->result_array();
    }

    public function set_ord($id_category, $dish_name, $description, $weight, $price, $technology,  $dish_created, $id_dish)
    {
        $sql = "UPDATE `dishes` SET `id_category`= ?, `dish_name`= ?, `description`= ?, `weight`= ?, `price`= ?, `technology`= ?,  `dish_created`= ? WHERE id_dish = ?";
        $result = $this->db->query($sql, array($id_category, $dish_name, $description, $weight, $price, $technology, $dish_created, $id_dish));
        return $result;
    }

    public function get_dish($id_dish)
    {
        $sql = "SELECT * FROM dishes WHERE id_dish = ?";
        $query = $this->db->query($sql, array($id_dish));
        return $query->row();
    }

    public function delete_dish($id_dish)
    {
        $sql = "DELETE FROM `dishes` WHERE `id_dish` = ?";
        $result = $this->db->query($sql, array($id_dish));
        return $result;
    }
}
?>
<?php
class Category_model extends CI_Model {
public function ord_cat()
    {
        $sql = "SELECT * FROM `categories`";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function dishes_category($category_name)
    {
        $sql = "SELECT * FROM categories, dishes WHERE 
        dishes.id_category = categories.id_category 
        AND categories.id_category = ?";
        $result = $this->db->query($sql, array($category_name));
        return $result->result_array();
    }
}
?>
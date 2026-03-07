<?php
class Table_model extends CI_Model {
    public function select_tables() {
        $sql = "SELECT * FROM tables";
        $query = $this->db->query($sql);
        return $query->result_array();
    }
    public function select_table_number($number) {
        $sql = "SELECT * FROM tables WHERE number = ?";
        $query = $this->db->query($sql, array($number));
        return $query->row_array();
    }
    
    public function select_table($id_table) {
        $sql = "SELECT * FROM tables WHERE id_table = ?";
        $query = $this->db->query($sql, array($id_table));
        return $query->row_array();
    }
    public function update_status($status, $id_table)
    {
        $sql = "UPDATE tables SET status = ? WHERE id_table = ?";
        $result = $this->db->query($sql, array($status, $id_table));
        return $result;
    }
}
?>
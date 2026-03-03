<?php
class User_model extends CI_Model {
    public function create_user($first_name, $email, $login, $password){
        $sql = "INSERT INTO users (first_name, email, login, password) VALUES (?, ?, ?, ?)";
        $result = $this->db->query($sql, array($first_name, $email, $login, $password));
        return $result;
    }
    public function check_login($login){
        $sql = "SELECT * from users where login = ?";
        $result = $this->db->query($sql, array($login));
        return $result;
    }
    public function check_user($login, $password){
        $sql = "SELECT * from users where login = ? and password = ?";
        $result = $this->db->query($sql, array($login, $password));
        return $result->row_array();
    }
    public function select_users(){
        $sql = "SELECT * from users";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
}
?>
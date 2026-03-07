<?php
class Reservation_model extends CI_Model
{
    public function reservation_client($id_users){
        $sql = "SELECT * FROM reservations, tables, users WHERE reservations.id_user=users.id_user AND reservations.id_table=tables.id_table AND reservations.id_user = ?";
        $result = $this->db->query($sql, array($id_users));
        return $result->result_array();
    }
    public function reservation_insert($id_user, $id_table, $reservation_date, $reservation_time, $guests_count, $comment, $reservation_created){
        $sql = "INSERT INTO reservations(id_user, id_table, reservation_date, reservation_time, guests_count, comment, reservation_created) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $result = $this->db->query($sql, array($id_user, $id_table, $reservation_date, $reservation_time, $guests_count, $comment, $reservation_created));
        return $result;
    }
    public function reservation_delete($id_reservation){
        $sql = "DELETE FROM reservations WHERE id_reservation = $id_reservation";
        $result = $this->db->query($sql);
    }
    public function reservation_check($date, $time, $id_table){
        $sql = "SELECT * FROM `reservations` WHERE  reservation_date = ? AND reservation_time = ? AND id_table = ?";
        $result = $this->db->query($sql, array($date, $time, $id_table));
        return $result->result_array();
    }
    public function confrim_order($id_reservation){
        $sql = "UPDATE reservations SET status_bron = 'Подтверждено' WHERE id_reservation = ?";
        $result = $this->db->query($sql, array($id_reservation));
        return $result;
    }
    public function get_active_reservation($id_table){
        $sql = "SELECT * FROM reservations WHERE id_table = ? AND status_bron = 'Ожидание' ORDER BY id_reservation DESC LIMIT 1";
        $query = $this->db->query($sql, array($id_table));
        return $query->row_array();
    }
    public function update_status($status, $id_reservation){
        $sql = "UPDATE reservations SET status_bron = ? WHERE id_reservation = ?";
        $result = $this->db->query($sql, array($status, $id_reservation));
        return $result;
    }
}
?>
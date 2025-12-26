<?php
class User_model extends CI_Model {
    
    public function create_user($data) {
        return $this->db->insert('users', $data);
    }

    public function get_user_by_email($email) {
        $query = $this->db->get_where('users', array('email' => $email));
        return $query->row_array(); // Tek satır döndürür
    }
}
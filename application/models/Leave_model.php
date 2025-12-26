<?php
class Leave_model extends CI_Model {
    
    // Öğrenci için kendi izinlerini getir
    public function get_leaves_by_user($user_id) {
        return $this->db->get_where('leaves', array('user_id' => $user_id))->result_array();
    }

    // Admin için tüm izinleri (öğrenci adıyla) getir
    public function get_all_leaves() {
        $this->db->select('leaves.*, users.name as student_name');
        $this->db->from('leaves');
        $this->db->join('users', 'users.id = leaves.user_id');
        return $this->db->get()->result_array();
    }

    public function create_leave($data) {
        return $this->db->insert('leaves', $data);
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('leaves', array('status' => $status));
    }
}
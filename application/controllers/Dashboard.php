<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Giriş kontrolü
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        $this->load->model('Leave_model');
    }

    public function index() {
        $role = $this->session->userdata('role');
        $user_id = $this->session->userdata('id');

        if ($role == 'student') {
            $data['leaves'] = $this->Leave_model->get_leaves_by_user($user_id);
            $this->load->view('dashboard/student', $data);
        } else {
            $data['leaves'] = $this->Leave_model->get_all_leaves();
            $this->load->view('dashboard/admin', $data);
        }
    }

    public function request_leave() {
        $data = array(
            'user_id'    => $this->session->userdata('id'),
            'leave_date' => $this->input->post('leave_date'),
            'reason'     => $this->input->post('reason'),
            'status'     => 'bekliyor'
        );
        $this->Leave_model->create_leave($data);
        redirect('dashboard');
    }

    public function update_status($id, $status) {
        // Sadece admin yetkisi
        if ($this->session->userdata('role') == 'admin') {
            // URL'deki status textini temizle (güvenlik)
            $status = urldecode($status);
            $this->Leave_model->update_status($id, $status);
        }
        redirect('dashboard');
    }
}
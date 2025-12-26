<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        $this->load->view('auth/login');
    }

    public function register() {
        $this->load->view('auth/register');
    }

    public function process_register() {
        // 1. Formdan verileri al
        $data = array(
            'name'     => $this->input->post('name'),
            'email'    => $this->input->post('email'),
            'role'     => $this->input->post('role'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
        );

        // 2. Kullanıcıyı kaydet
        $this->User_model->create_user($data);

        // 3. --- OTOMATİK GİRİŞ KISMI ---
        // Kaydettiğimiz kullanıcıyı email adresiyle geri çağırıyoruz (ID'sini öğrenmek için)
        $user = $this->User_model->get_user_by_email($data['email']);

        // Eğer kullanıcı geldiyse oturumu başlatıyoruz
        if ($user) {
            $sess_data = array(
                'id'        => $user['id'],
                'name'      => $user['name'],
                'role'      => $user['role'],
                'logged_in' => TRUE
            );
            $this->session->set_userdata($sess_data);
            
            // 4. Direkt panele gönder
            redirect('dashboard');
        } else {
            // Beklenmedik bir hata olursa girişe at
            redirect('auth/index');
        }
    }
    public function process_login() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->User_model->get_user_by_email($email);

        if ($user && password_verify($password, $user['password'])) {
            $sess_data = array(
                'id' => $user['id'],
                'name' => $user['name'],
                'role' => $user['role'],
                'logged_in' => TRUE
            );
            $this->session->set_userdata($sess_data);
            redirect('dashboard');
        } else {
            // Hata mesajı session ile taşınabilir
            $this->session->set_flashdata('error', 'Hatalı giriş');
            redirect('auth/index');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/index');
    }
}
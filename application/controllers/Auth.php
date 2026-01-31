<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login()
    {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->get_user($username);

            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata([
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'login' => TRUE
                ]);

                redirect('dashboard');
            } else {
                $data['error'] = 'Username atau password salah!';
            }
        }

       $data = [];

if ($this->input->post()) {
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $user = $this->User_model->get_user($username);

    if ($user && password_verify($password, $user->password)) {
        $this->session->set_userdata([
            'user_id' => $user->id,
            'username' => $user->username,
            'login' => TRUE
        ]);
        redirect('dashboard');
    } else {
        $data['error'] = 'Username atau password salah!';
    }
}

$this->load->view('auth/login', $data);

    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
